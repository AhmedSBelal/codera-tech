<?php

namespace App\Services;

use App\Enums\GroupMemberStatus;
use App\Enums\LectureStatus;
use App\Enums\TransactionType;
use App\Models\GroupMember;
use App\Models\GroupMemberTransfer;
use App\Models\Lecture;
use App\Models\Student;
use App\Models\StudentAccountTransaction;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * تحركات الطالب كلها في خط زمني واحد، مجمّعة من الجداول الموجودة
 * (مفيش جدول timeline منفصل يتلخبط مع الداتا الحقيقية):
 *  عضويات الجروبات، النقل، ملخص الحضور لكل عضوية، وحركات المحفظة.
 */
class StudentTimelineService
{
    private const K = 'dashboard.students.timeline.';

    public function for(Student $student): Collection
    {
        $events = collect();

        $members = GroupMember::where('student_id', $student->id)
            ->with(['group' => fn ($q) => $q->withTrashed(), 'transferIn', 'attendances'])
            ->get();

        foreach ($members as $member) {
            $this->membershipEvents($member, $events);
        }

        $transfers = GroupMemberTransfer::where('student_id', $student->id)
            ->with(['fromGroup', 'toGroup', 'transferredBy'])
            ->get();

        foreach ($transfers as $transfer) {
            $events->push($this->event(
                $transfer->transferred_at,
                'arrows-exchange',
                'purple',
                __(self::K . 'transferred', [
                    'from' => $transfer->fromGroup?->code,
                    'to' => $transfer->toGroup?->code,
                ]),
                __(self::K . 'transferred_desc', [
                    'remaining' => $this->money($transfer->remaining_transferred),
                    'carried' => $this->money((float) $transfer->carried_credit_before + (float) $transfer->paid_before_transfer),
                    'reason' => $transfer->reason,
                    'by' => $transfer->transferredBy?->name ?? '-',
                ]) . ((float) $transfer->refund_amount > 0
                    ? ' ' . __(self::K . 'transfer_refund', ['amount' => $this->money($transfer->refund_amount)])
                    : ''),
                route('dashboard.groups.members.show', [$transfer->to_group_id, $transfer->to_group_member_id]),
            ));
        }

        if ($student->account) {
            $transactions = StudentAccountTransaction::where('student_account_id', $student->account->id)
                ->with(['payments.installment', 'payments.groupMember.group' => fn ($q) => $q->withTrashed()])
                ->get();

            foreach ($transactions as $transaction) {
                $events->push($this->transactionEvent($transaction));
            }
        }

        return $events
            ->sortByDesc(fn ($e) => $e['at']?->getTimestamp() ?? 0)
            ->values();
    }

    private function membershipEvents(GroupMember $member, Collection $events): void
    {
        $code = $member->group?->code ?? ('#' . $member->group_id);
        $url = route('dashboard.groups.members.show', [$member->group_id, $member->id]);

        // الانضمام بالنقل بيظهر في حدث النقل نفسه
        if (! $member->transferIn) {
            $events->push($this->event(
                $member->joined_at,
                'user-plus',
                'success',
                __(self::K . 'joined', ['group' => $code]),
                __(self::K . 'joined_desc', [
                    'price' => $this->money($member->total_cost),
                    'type' => $member->enrollment_type?->label() ?? '-',
                ]),
                $url,
            ));
        }

        if ($member->left_at && $member->status === GroupMemberStatus::Left) {
            $events->push($this->event($member->left_at, 'user-minus', 'secondary', __(self::K . 'left', ['group' => $code]), null, $url));
        }

        if ($member->left_at && $member->status === GroupMemberStatus::Completed) {
            $events->push($this->event($member->left_at, 'award', 'info', __(self::K . 'completed', ['group' => $code]), null, $url));
        }

        // ملخص الحضور: المحاضرات اللي اتسلّمت وهو عضو في الجروب بس
        $delivered = Lecture::where('group_id', $member->group_id)
            ->where('status', LectureStatus::Delivered->value)
            ->whereDate('date', '>=', $member->joined_at)
            ->when($member->left_at, fn ($q) => $q->whereDate('date', '<=', $member->left_at))
            ->count();

        if ($delivered > 0) {
            $attended = $member->attendances
                ->filter(fn ($a) => in_array($this->value($a->status), ['present', 'late'], true))
                ->count();

            $events->push($this->event(
                $member->left_at ?? now(),
                'clipboard-check',
                'info',
                __(self::K . 'attendance', ['group' => $code, 'attended' => $attended, 'total' => $delivered]),
                $member->left_at ? null : __(self::K . 'attendance_ongoing'),
                $url,
            ));
        }
    }

    private function transactionEvent(StudentAccountTransaction $transaction): array
    {
        $type = $transaction->type instanceof TransactionType
            ? $transaction->type
            : TransactionType::tryFrom((string) $transaction->type);

        $isCredit = $this->value($transaction->direction) === 'credit';
        $reversed = $this->value($transaction->status) === 'reversed';

        $title = ($type?->label() ?? (string) $this->value($transaction->type))
            . ' ' . ($isCredit ? '+' : '−') . $this->money($transaction->amount);

        $details = [];
        if ($type === TransactionType::InstallmentPayment) {
            $payment = $transaction->payments->first();
            if ($payment) {
                $details[] = __(self::K . 'paid_installment', [
                    'number' => $payment->installment?->installment_number ?? '-',
                    'group' => $payment->groupMember?->group?->code ?? '-',
                ]);
            }
        }
        if ($reversed) {
            $details[] = __(self::K . 'reversed');
        }
        if ($transaction->notes) {
            $details[] = $transaction->notes;
        }

        return $this->event(
            $transaction->posted_at ?? $transaction->created_at,
            $type?->icon() ?? 'receipt',
            $reversed ? 'secondary' : ($type?->color() ?? 'secondary'),
            $title,
            $details ? implode(' — ', $details) : null,
            null,
        );
    }

    private function event($at, string $icon, string $color, string $title, ?string $description = null, ?string $url = null): array
    {
        return [
            'at' => $at ? Carbon::parse($at) : null,
            'icon' => $icon,
            'color' => $color,
            'title' => $title,
            'description' => $description,
            'url' => $url,
        ];
    }

    private function value(mixed $v): mixed
    {
        return $v instanceof \BackedEnum ? $v->value : $v;
    }

    private function money($v): string
    {
        return number_format((float) $v, 2);
    }
}