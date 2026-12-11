<?php

namespace App\Services;

use App\Enums\EnrollmentType;
use App\Enums\GroupMemberStatus;
use App\Enums\GroupStatus;
use App\Enums\InstallmentStatus;
use App\Enums\LectureStatus;
use App\Enums\PaymentMethodType;
use App\Enums\TransactionType;
use App\Enums\TransferPricingMode;
use App\Models\Group;
use App\Models\GroupMember;
use App\Models\GroupMemberTransfer;
use App\Models\Installment;
use App\Models\Lecture;
use App\Models\LectureAttendance;
use App\Models\Payment;
use App\Models\User;
use DomainException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use LogicException;

/**
 * نقل طالب من جروب لجروب على نفس الكورس.
 *
 * القاعدة: مفيش صف بيتنقل ومفيش فلوس بتتحرك.
 *  - العضوية القديمة: status = transferred، وأقساطها المفتوحة بتتقفل
 *    (transferred_amount = المتبقي، remaining = 0). الدفعات والحضور زي ما هم.
 *  - العضوية الجديدة: total_cost = الدين المتبقي (± فرق السعر لو اتعمل reprice)،
 *    و carried_credit = كل اللي اتدفع على الكورس قبل كده.
 *  - المحفظة ما بتتلمسش، إلا لو الطالب دافع أكتر من السعر الجديد: الفرق يرجع لها.
 *
 * المعادلة اللي لازم تتحقق دايمًا:
 *   new_carried_credit + new_total_cost − refund = new_price
 */
class GroupTransferService
{
    private const EPS = 0.01;

    public function __construct(
        protected PaymentService $payments,
        protected EnrollmentPricingService $pricing,
    ) {
    }

    /**
     * حساب النقل من غير أي كتابة (dry run) — للشاشة.
     */
    public function preview(GroupMember $from, Group $to, array $options = []): array
    {
        $installments = Installment::where('group_member_id', $from->id)
            ->orderBy('installment_number')
            ->get();

        return $this->calculate($from, $installments, $to, $options);
    }

    /**
     * تنفيذ النقل في transaction واحدة.
     *
     * @throws DomainException لأي سبب بيزنس (الرسالة جاهزة للمستخدم)
     * @throws LogicException لو المعادلات ما اتطابقتش (bug — الـ transaction بترجع)
     */
    public function execute(
        GroupMember $from,
        Group $to,
        array $options,
        User $by,
        string $idempotencyKey,
        string $reason,
        ?string $notes = null,
    ): GroupMemberTransfer {
        // ضغطة مزدوجة / إعادة إرسال نفس الفورم → نرجع نفس النتيجة
        $existing = GroupMemberTransfer::where('idempotency_key', $idempotencyKey)->first();
        if ($existing) {
            if ((int) $existing->from_group_member_id !== (int) $from->id) {
                throw new DomainException(__('dashboard.groups.members.transfer.errors.idempotency_conflict'));
            }

            return $existing;
        }

        return DB::transaction(function () use ($from, $to, $options, $by, $idempotencyKey, $reason, $notes) {
            // ترتيب القفل ثابت (الجروب الهدف ← العضوية ← الأقساط) عشان نتجنب deadlock.
            // قفل الجروب الهدف بيمنع نقلين في نفس اللحظة يعدّوا السعة.
            $to = Group::whereKey($to->id)->lockForUpdate()->firstOrFail();
            $from = GroupMember::whereKey($from->id)->lockForUpdate()->firstOrFail();
            $installments = Installment::where('group_member_id', $from->id)
                ->orderBy('installment_number')
                ->lockForUpdate()
                ->get();

            // كل الشروط والأرقام بتتحسب تاني هنا على الداتا المقفولة
            $calc = $this->calculate($from, $installments, $to, $options);

            // ── 1) تقفيل الأقساط المفتوحة في العضوية القديمة ──
            foreach ($installments as $installment) {
                $open = round((float) $installment->remaining_amount, 2);
                if ($open <= 0) {
                    continue;
                }

                $installment->forceFill([
                    'transferred_amount' => round((float) $installment->transferred_amount + $open, 2),
                    'remaining_amount' => 0,
                    'status' => InstallmentStatus::TRANSFERRED->value,
                ])->save();
            }

            // ── 2) تقفيل العضوية القديمة ──
            $from->forceFill([
                'status' => GroupMemberStatus::Transferred->value,
                'left_at' => now(),
                'transferred_out_amount' => round((float) $from->transferred_out_amount + $calc['old_remaining'], 2),
            ])->save();

            // ── 3) العضوية الجديدة ──
            $newMember = GroupMember::create([
                'group_id' => $to->id,
                'student_id' => $from->student_id,
                'joined_at' => $options['joined_at'] ?? now(),
                'status' => GroupMemberStatus::Active->value,
                'enrollment_type' => $calc['enrollment_type'],
                'base_price' => $calc['base_price'],
                'discount_amount' => $calc['manual_discount'],
                'total_cost' => $calc['new_total_cost'],
                'carried_credit' => $calc['new_carried_credit'],
                'transferred_out_amount' => 0,
                'total_paid' => 0,
                'payment_method' => count($calc['schedule']) > 1
                    ? PaymentMethodType::INSTALLMENTS->value
                    : PaymentMethodType::FULL->value,
                'notes' => $notes,
            ]);

            // ── 4) الأقساط الجديدة ──
            $this->payments->generateInstallmentsFromSchedule(
                $newMember,
                $calc['new_total_cost'],
                array_map(fn ($r) => [
                    'amount' => $r['amount'],
                    'due_on_lecture_number' => $r['due_on_lecture_number'],
                ], $calc['schedule']),
            );
            $this->linkAndDateNewInstallments($newMember, $to, $calc['schedule']);

            // ── 5) استرداد الفرق للمحفظة (لو فيه) ──
            $refundTransaction = null;
            if ($calc['refund_amount'] > 0) {
                $account = $from->student->account()->firstOrCreate([], ['balance' => 0]);
                $refundTransaction = $account->credit($calc['refund_amount'], [
                    'type' => TransactionType::TransferRefund->value,
                    'notes' => __('dashboard.groups.members.transfer.refund_note', [
                        'from' => $from->group?->code,
                        'to' => $to->code,
                    ]),
                    'created_by' => $by->id,
                    'idempotency_key' => 'transfer-refund:' . $idempotencyKey,
                ]);
            }

            // ── 6) سجل النقل ──
            $transfer = GroupMemberTransfer::create([
                'student_id' => $from->student_id,
                'from_group_member_id' => $from->id,
                'to_group_member_id' => $newMember->id,
                'from_group_id' => $from->group_id,
                'to_group_id' => $to->id,
                'pricing_mode' => $calc['pricing_mode'],
                'original_price' => $calc['original_price'],
                'carried_credit_before' => $calc['carried_credit_before'],
                'paid_before_transfer' => $calc['paid_in_old'],
                'remaining_transferred' => $calc['old_remaining'],
                'new_price' => $calc['new_price'],
                'price_delta' => $calc['price_delta'],
                'new_total_cost' => $calc['new_total_cost'],
                'refund_amount' => $calc['refund_amount'],
                'refund_transaction_id' => $refundTransaction?->id,
                'attended_lectures_from' => $calc['attended_lectures'],
                'from_group_progress' => $calc['from_progress'],
                'to_group_progress' => $calc['to_progress'],
                'schedule_snapshot' => $calc['schedule'],
                'reason' => $reason,
                'notes' => $notes,
                'transferred_by' => $by->id,
                'transferred_at' => now(),
                'idempotency_key' => $idempotencyKey,
            ]);

            // ── 7) فحص نهائي: لو أي رقم ما اتطابقش، كله يرجع ──
            $this->assertBalanced($calc, $from, $newMember, $installments->isNotEmpty());

            return $transfer;
        });
    }

    // ═══════════════════════════════════════════════════════════════
    // الحساب
    // ═══════════════════════════════════════════════════════════════

    private function calculate(GroupMember $from, Collection $installments, Group $to, array $options): array
    {
        $fromGroup = Group::withTrashed()->with('course')->findOrFail($from->group_id);
        $to->loadMissing('course');

        $allowOverCapacity = (bool) ($options['allow_over_capacity'] ?? false);
        $capacity = $this->assertEligible($from, $fromGroup, $to, $allowOverCapacity);

        $mode = TransferPricingMode::tryFrom((string) ($options['pricing_mode'] ?? ''))
            ?? TransferPricingMode::KeepPrice;

        // ── الفلوس في العضوية القديمة ──
        $paid = round((float) Payment::where('group_member_id', $from->id)
            ->where('status', '!=', 'reversed')
            ->sum('amount'), 2);
        $carried = round((float) $from->carried_credit, 2);
        $totalCost = round((float) $from->total_cost, 2);
        $originalPrice = round($totalCost + $carried, 2);
        $oldRemaining = round($totalCost - $paid, 2);

        if ($oldRemaining < -self::EPS) {
            throw new DomainException(__('dashboard.groups.members.transfer.errors.overpaid', [
                'paid' => $this->money($paid),
                'cost' => $this->money($totalCost),
            ]));
        }
        $oldRemaining = max(0.0, $oldRemaining);

        $this->assertConsistent($from, $installments, $totalCost, $paid, $oldRemaining);

        // ── السعر في الجروب الجديد ──
        $enrollmentType = $from->enrollment_type ?? EnrollmentType::Group;
        $basePrice = $from->base_price !== null ? (float) $from->base_price : null;
        $manualDiscount = round((float) $from->discount_amount, 2);
        $newPrice = $originalPrice;

        if ($mode === TransferPricingMode::Reprice) {
            $enrollmentType = EnrollmentType::tryFrom((string) ($options['enrollment_type'] ?? ''))
                ?? $enrollmentType;

            if ($enrollmentType === EnrollmentType::Group && ! $this->hasActiveDeliveryMode($to)) {
                throw new DomainException(__('dashboard.groups.members.transfer.errors.no_delivery_mode'));
            }

            $pricing = $this->pricing->calculate(
                $to,
                $enrollmentType,
                (float) ($options['manual_discount'] ?? 0),
                isset($options['private_price']) ? (float) $options['private_price'] : null,
            );

            $newPrice = round((float) $pricing['total_cost'], 2);
            $basePrice = (float) $pricing['base_price'];
            $manualDiscount = round((float) $pricing['manual_discount'], 2);
        }

        $delta = round($newPrice - $originalPrice, 2);
        $newRemaining = round($oldRemaining + $delta, 2);
        $refund = $newRemaining < 0 ? round(-$newRemaining, 2) : 0.0;
        $newTotal = max(0.0, $newRemaining);
        $newCarried = round($carried + $paid, 2);

        // ── التقدم في الجروبين ──
        $fromProgress = $this->deliveredUpTo($fromGroup->id);
        $toProgress = $this->deliveredUpTo($to->id);
        $maxLecture = $this->maxLectureNumber($to);

        if ($maxLecture && $toProgress >= $maxLecture) {
            throw new DomainException(__('dashboard.groups.members.transfer.errors.target_finished'));
        }

        $toNext = $toProgress + 1;
        $attended = LectureAttendance::where('group_member_id', $from->id)
            ->whereIn('status', ['present', 'late'])
            ->count();

        // ── جدول الأقساط ──
        $suggested = $this->suggestSchedule($installments, $oldRemaining, $delta, $newTotal, $toNext, $maxLecture);
        $custom = ! empty($options['custom_schedule']) && ! empty($options['schedule']);
        $schedule = $custom
            ? $this->normalizeCustomSchedule($options['schedule'], $newTotal, $maxLecture)
            : $suggested;

        return [
            'pricing_mode' => $mode->value,
            'enrollment_type' => $enrollmentType->value,
            'base_price' => $basePrice,
            'manual_discount' => $manualDiscount,

            'original_price' => $originalPrice,
            'carried_credit_before' => $carried,
            'paid_in_old' => $paid,
            'old_remaining' => $oldRemaining,
            'new_price' => $newPrice,
            'price_delta' => $delta,
            'new_total_cost' => $newTotal,
            'new_carried_credit' => $newCarried,
            'refund_amount' => $refund,

            'from_progress' => $fromProgress,
            'to_progress' => $toProgress,
            'to_next_lecture' => $toNext,
            'max_lecture' => $maxLecture,
            'attended_lectures' => $attended,
            'capacity' => $capacity,

            'schedule' => $schedule,
            'suggested_schedule' => $suggested,
            'custom_schedule' => $custom,

            'warnings' => $this->warnings($from, $fromProgress, $toProgress, $toNext, $refund, $schedule, $capacity),
        ];
    }

    /**
     * @return array{capacity:int, active:int, over:bool}
     */
    private function assertEligible(GroupMember $from, Group $fromGroup, Group $to, bool $allowOverCapacity): array
    {
        $t = 'dashboard.groups.members.transfer.errors.';

        if (! $from->isTransferable()) {
            throw new DomainException(__($t . 'not_transferable', ['status' => $from->status?->label()]));
        }

        if ((int) $from->group_id === (int) $to->id) {
            throw new DomainException(__($t . 'same_group'));
        }

        if ($to->trashed()) {
            throw new DomainException(__($t . 'target_unavailable'));
        }

        if (! in_array($to->status, [GroupStatus::Planned, GroupStatus::Active], true)) {
            throw new DomainException(__($t . 'target_not_open'));
        }

        // تغيير الكورس مش نقل: محتاج flow منفصل (تحديد المستهلك والاسترداد)
        if ((int) $to->course_id !== (int) $fromGroup->course_id) {
            throw new DomainException(__($t . 'different_course'));
        }

        $alreadyMember = GroupMember::where('group_id', $to->id)
            ->where('student_id', $from->student_id)
            ->whereIn('status', GroupMemberStatus::occupyingValues())
            ->exists();

        if ($alreadyMember) {
            throw new DomainException(__($t . 'already_member'));
        }

        $active = $to->activeMembers()->count();
        $over = $active >= (int) $to->capacity;

        if ($over && ! $allowOverCapacity) {
            throw new DomainException(__($t . 'target_full', ['capacity' => $to->capacity]));
        }

        return ['capacity' => (int) $to->capacity, 'active' => $active, 'over' => $over];
    }

    /**
     * النقل بيعتمد على إن أرقام العضوية متسقة. لو مش متسقة، نوقف ونطلب
     * تصليحها الأول بدل ما ننقل رقم غلط ويتراكم.
     */
    private function assertConsistent(GroupMember $from, Collection $installments, float $totalCost, float $paid, float $oldRemaining): void
    {
        if ($installments->isEmpty()) {
            return; // عضوية قديمة من غير أقساط: المتبقي محسوب من total_cost − الدفعات
        }

        $due = round((float) $installments->sum(fn ($i) => (float) $i->due_amount), 2);
        $instPaid = round((float) $installments->sum(fn ($i) => (float) $i->paid_amount), 2);
        $remaining = round((float) $installments->sum(fn ($i) => (float) $i->remaining_amount), 2);

        $problems = [];
        if (abs($due - $totalCost) > self::EPS) {
            $problems[] = __('dashboard.groups.members.transfer.errors.inc_due', ['due' => $this->money($due), 'cost' => $this->money($totalCost)]);
        }
        if (abs($instPaid - $paid) > self::EPS) {
            $problems[] = __('dashboard.groups.members.transfer.errors.inc_paid', ['inst' => $this->money($instPaid), 'paid' => $this->money($paid)]);
        }
        if (abs($remaining - $oldRemaining) > self::EPS) {
            $problems[] = __('dashboard.groups.members.transfer.errors.inc_remaining', ['inst' => $this->money($remaining), 'calc' => $this->money($oldRemaining)]);
        }

        if ($problems) {
            throw new DomainException(__('dashboard.groups.members.transfer.errors.inconsistent', [
                'id' => $from->id,
                'details' => implode(' | ', $problems),
            ]));
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // جدول الأقساط
    // ═══════════════════════════════════════════════════════════════

    /**
     * الاقتراح الافتراضي:
     *  1. كل قسط مفتوح بيتنقل بمتبقيه، على نفس رقم المحاضرة
     *     (المحاضرة 6 في جروب 1 هي نفس محتوى المحاضرة 6 في جروب 2).
     *  2. لو المحاضرة دي عدّت في الجروب الجديد → المحاضرة الجاية فيه.
     *  3. فرق السعر الموجب على آخر قسط، والسالب بيتخصم من الآخر ورايح للأول.
     *  4. أقساط وقعت على نفس المحاضرة بتتدمج.
     */
    private function suggestSchedule(
        Collection $installments,
        float $oldRemaining,
        float $delta,
        float $newTotal,
        int $toNext,
        ?int $maxLecture,
    ): array {
        if ($newTotal <= 0) {
            return [];
        }

        $rows = [];
        foreach ($installments->sortBy('installment_number') as $installment) {
            $open = round((float) $installment->remaining_amount, 2);
            if ($open <= 0) {
                continue;
            }

            $rows[] = [
                'amount' => $open,
                'due_on_lecture_number' => (int) ($installment->due_on_lecture_number ?: $toNext),
                'source_installment_id' => $installment->id,
            ];
        }

        // عضوية قديمة من غير أقساط
        if (empty($rows) && $oldRemaining > 0) {
            $rows[] = ['amount' => $oldRemaining, 'due_on_lecture_number' => $toNext, 'source_installment_id' => null];
        }

        if ($delta > 0) {
            if (empty($rows)) {
                $rows[] = ['amount' => 0.0, 'due_on_lecture_number' => $toNext, 'source_installment_id' => null];
            }
            $last = array_key_last($rows);
            $rows[$last]['amount'] = round($rows[$last]['amount'] + $delta, 2);
        } elseif ($delta < 0) {
            $cut = -$delta;
            for ($k = count($rows) - 1; $k >= 0 && $cut > 0; $k--) {
                $take = min($rows[$k]['amount'], $cut);
                $rows[$k]['amount'] = round($rows[$k]['amount'] - $take, 2);
                $cut = round($cut - $take, 2);
            }
            $rows = array_values(array_filter($rows, fn ($r) => $r['amount'] > 0));
        }

        // ربط المحاضرات بالجروب الجديد + دمج المتكرر
        $merged = [];
        foreach ($rows as $row) {
            $lecture = max($row['due_on_lecture_number'], $toNext);
            if ($maxLecture) {
                $lecture = min($lecture, $maxLecture);
            }

            if (isset($merged[$lecture])) {
                $merged[$lecture]['amount'] = round($merged[$lecture]['amount'] + $row['amount'], 2);
            } else {
                $merged[$lecture] = [
                    'amount' => $row['amount'],
                    'due_on_lecture_number' => $lecture,
                    'source_installment_id' => $row['source_installment_id'],
                ];
            }
        }
        ksort($merged);
        $schedule = array_values($merged);

        // فروق التقريب على آخر قسط
        $diff = round($newTotal - array_sum(array_column($schedule, 'amount')), 2);
        if ($diff != 0.0 && $schedule) {
            $schedule[array_key_last($schedule)]['amount'] = round($schedule[array_key_last($schedule)]['amount'] + $diff, 2);
        }

        return $schedule;
    }

    /**
     * جدول عدّله الموظف بإيده — نفس قواعد التسجيل.
     */
    private function normalizeCustomSchedule(array $schedule, float $newTotal, ?int $maxLecture): array
    {
        $t = 'dashboard.groups.members.transfer.errors.';

        if ($newTotal <= 0) {
            return [];
        }

        $rows = [];
        $previous = 0;
        $sum = 0.0;

        foreach (array_values($schedule) as $index => $row) {
            $n = $index + 1;
            $amount = round((float) ($row['amount'] ?? 0), 2);
            $lecture = (int) ($row['due_on_lecture_number'] ?? 0);

            if ($amount < 0.01) {
                throw new DomainException(__($t . 'schedule_amount', ['n' => $n]));
            }
            if ($lecture < 1 || ($maxLecture && $lecture > $maxLecture)) {
                throw new DomainException(__($t . 'schedule_lecture_range', ['n' => $n, 'max' => $maxLecture ?? '—']));
            }
            if ($lecture <= $previous) {
                throw new DomainException(__($t . 'schedule_lecture_order', ['n' => $n]));
            }

            $previous = $lecture;
            $sum += $amount;
            $rows[] = ['amount' => $amount, 'due_on_lecture_number' => $lecture, 'source_installment_id' => null];
        }

        if (empty($rows)) {
            throw new DomainException(__($t . 'schedule_required'));
        }

        if (abs(round($sum, 2) - $newTotal) > self::EPS) {
            throw new DomainException(__($t . 'schedule_sum', [
                'sum' => $this->money($sum),
                'total' => $this->money($newTotal),
            ]));
        }

        return $rows;
    }

    private function linkAndDateNewInstallments(GroupMember $member, Group $to, array $schedule): void
    {
        $dates = Lecture::where('group_id', $to->id)->pluck('date', 'lecture_number');

        $created = Installment::where('group_member_id', $member->id)
            ->orderBy('installment_number')
            ->get();

        foreach ($created as $index => $installment) {
            $lecture = $installment->due_on_lecture_number;

            $installment->forceFill([
                'transferred_from_installment_id' => $schedule[$index]['source_installment_id'] ?? null,
                'due_date' => $lecture && isset($dates[$lecture]) ? $dates[$lecture] : null,
            ])->save();
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // Helpers
    // ═══════════════════════════════════════════════════════════════

    private function warnings(
        GroupMember $from,
        int $fromProgress,
        int $toProgress,
        int $toNext,
        float $refund,
        array $schedule,
        array $capacity,
    ): array {
        $t = 'dashboard.groups.members.transfer.warnings.';
        $warnings = [];

        if ($toProgress > $fromProgress) {
            $warnings[] = __($t . 'missed', ['from' => $fromProgress + 1, 'to' => $toProgress]);
        } elseif ($toProgress < $fromProgress) {
            $warnings[] = __($t . 'repeat', ['from' => $toProgress + 1, 'to' => $fromProgress]);
        }

        if ($refund > 0) {
            $warnings[] = __($t . 'refund', ['amount' => $this->money($refund)]);
        }

        if ($capacity['over']) {
            $warnings[] = __($t . 'over_capacity', ['active' => $capacity['active'], 'capacity' => $capacity['capacity']]);
        }

        if ($schedule && $toProgress > 0 && $schedule[0]['due_on_lecture_number'] <= $toNext) {
            $warnings[] = __($t . 'due_next', ['lecture' => $schedule[0]['due_on_lecture_number']]);
        }

        if ($from->status === GroupMemberStatus::Suspended) {
            $warnings[] = __($t . 'suspended');
        }

        return $warnings;
    }

    private function assertBalanced(array $calc, GroupMember $from, GroupMember $newMember, bool $hadInstallments): void
    {
        $lhs = round($calc['new_carried_credit'] + $calc['new_total_cost'] - $calc['refund_amount'], 2);
        if (abs($lhs - $calc['new_price']) > self::EPS) {
            throw new LogicException("Transfer imbalance: carried+total−refund={$lhs} ≠ new_price={$calc['new_price']}");
        }

        $newDue = round((float) Installment::where('group_member_id', $newMember->id)->sum('due_amount'), 2);
        if (abs($newDue - $calc['new_total_cost']) > self::EPS) {
            throw new LogicException("Transfer imbalance: new installments={$newDue} ≠ new_total_cost={$calc['new_total_cost']}");
        }

        if ($hadInstallments) {
            $moved = round((float) Installment::where('group_member_id', $from->id)->sum('transferred_amount'), 2);
            if (abs($moved - $calc['old_remaining']) > self::EPS) {
                throw new LogicException("Transfer imbalance: moved={$moved} ≠ old_remaining={$calc['old_remaining']}");
            }
        }
    }

    /** آخر رقم محاضرة اتسلّمت في الجروب (0 لو ما بدأش) */
    private function deliveredUpTo(int $groupId): int
    {
        return (int) Lecture::where('group_id', $groupId)
            ->where('status', LectureStatus::Delivered->value)
            ->max('lecture_number');
    }

    private function maxLectureNumber(Group $group): ?int
    {
        $count = (int) ($group->course?->lectures_count ?? 0);
        if ($count > 0) {
            return $count;
        }

        $max = (int) Lecture::where('group_id', $group->id)->max('lecture_number');

        return $max > 0 ? $max : null;
    }

    private function hasActiveDeliveryMode(Group $group): bool
    {
        $mode = $group->delivery_mode instanceof \BackedEnum ? $group->delivery_mode->value : $group->delivery_mode;

        return $group->course->deliveryModes()
            ->where('mode', $mode)
            ->where('is_active', true)
            ->exists();
    }

    private function money(float $value): string
    {
        return number_format($value, 2);
    }
}