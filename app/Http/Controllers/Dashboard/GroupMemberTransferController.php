<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\EnrollmentType;
use App\Enums\GroupStatus;
use App\Enums\LectureStatus;
use App\Enums\Permission;
use App\Enums\TransferPricingMode;
use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\GroupMember;
use App\Services\GroupTransferService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GroupMemberTransferController extends Controller
{
    public function __construct(protected GroupTransferService $transfers)
    {
    }

    // public static function middleware(): array
    // {
    //     return [
    //         new Middleware('can:' . Permission::TRANSFER_GROUP_MEMBERS->value),
    //     ];
    // }

    public function create(Request $request, Group $group, GroupMember $member)
    {
        // $this->guard($request, $group, $member);

        if (! $member->isTransferable()) {
            return redirect()
                ->route('dashboard.groups.members.show', [$group, $member])
                ->with('error', __('dashboard.groups.members.transfer.errors.not_transferable', [
                    'status' => $member->status?->label(),
                ]));
        }

        $member->load([
            'student.account',
            'payments',
            'installments' => fn ($q) => $q->orderBy('installment_number'),
            'transferIn.fromGroup',
        ]);
        $group->load('course');

        $targets = Group::query()
            ->where('course_id', $group->course_id)
            ->whereKeyNot($group->id)
            ->whereIn('status', [GroupStatus::Planned->value, GroupStatus::Active->value])
            ->withCount('activeMembers')
            ->withMax(
                ['lectures as delivered_upto' => fn ($q) => $q->where('status', LectureStatus::Delivered->value)],
                'lecture_number'
            )
            ->orderBy('code')
            ->get();

        $fromProgress = (int) $group->lectures()
            ->where('status', LectureStatus::Delivered->value)
            ->max('lecture_number');

        return view('dashboard.groups.members.transfer', [
            'group' => $group,
            'member' => $member,
            'targets' => $targets,
            'fromProgress' => $fromProgress,
            'canReprice' => true ?? $request->user()->can(Permission::TRANSFER_WITH_REPRICE->value),
            'canOverCapacity' => true ?? $request->user()->can(Permission::TRANSFER_OVER_CAPACITY->value),
            'idempotencyKey' => (string) Str::uuid(),
        ]);
    }

    public function preview(Request $request, Group $group, GroupMember $member): JsonResponse
    {
        // $this->guard($request, $group, $member);

        $data = $request->validate($this->rules(false));
        // $this->authorizeOptions($request, $data);

        $target = Group::findOrFail($data['to_group_id']);

        try {
            $result = $this->transfers->preview($member, $target, $this->options($data));
        } catch (\DomainException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }

        return response()->json(['success' => true, 'data' => $result]);
    }

    public function store(Request $request, Group $group, GroupMember $member)
    {
        // $this->guard($request, $group, $member);

        $data = $request->validate($this->rules(true));
        // $this->authorizeOptions($request, $data);

        $target = Group::findOrFail($data['to_group_id']);

        try {
            $transfer = $this->transfers->execute(
                $member,
                $target,
                $this->options($data),
                $request->user(),
                $data['idempotency_key'],
                $data['reason'],
                $data['notes'] ?? null,
            );
        } catch (\DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->with('error', __('dashboard.groups.members.transfer.failed'));
        }

        return redirect()
            ->route('dashboard.groups.members.show', [$transfer->to_group_id, $transfer->to_group_member_id])
            ->with('success', __('dashboard.groups.members.transfer.success'));
    }

    // ─────────────────────────────────────────────────────────────

    /**
     * فحص صريح للصلاحية هنا كمان، مش في middleware() بس — لحد ما نتأكد
     * إن الـ Controller الأساسي عامل implements HasMiddleware.
     */
    // private function guard(Request $request, Group $group, GroupMember $member): void
    // {
    //     abort_unless((int) $member->group_id === (int) $group->id, 404);
    //     abort_unless($request->user()?->can(Permission::TRANSFER_GROUP_MEMBERS->value), 403);
    // }

    // private function authorizeOptions(Request $request, array $data): void
    // {
    //     if (($data['pricing_mode'] ?? null) === TransferPricingMode::Reprice->value) {
    //         abort_unless($request->user()->can(Permission::TRANSFER_WITH_REPRICE->value), 403);
    //     }

    //     if (! empty($data['allow_over_capacity'])) {
    //         abort_unless($request->user()->can(Permission::TRANSFER_OVER_CAPACITY->value), 403);
    //     }
    // }

    private function rules(bool $final): array
    {
        $rules = [
            'to_group_id' => ['required', 'integer', 'exists:groups,id'],
            'pricing_mode' => ['required', Rule::enum(TransferPricingMode::class)],
            'enrollment_type' => ['nullable', Rule::enum(EnrollmentType::class)],
            'private_price' => ['nullable', 'required_if:enrollment_type,private', 'numeric', 'min:0.01', 'max:9999999'],
            'manual_discount' => ['nullable', 'numeric', 'min:0', 'max:9999999'],
            'joined_at' => ['nullable', 'date'],
            'allow_over_capacity' => ['nullable', 'boolean'],
            'custom_schedule' => ['nullable', 'boolean'],
            'schedule' => ['nullable', 'array', 'max:50'],
            'schedule.*.amount' => ['required', 'numeric', 'min:0.01'],
            'schedule.*.due_on_lecture_number' => ['required', 'integer', 'min:1', 'max:1000'],
        ];

        if ($final) {
            $rules['reason'] = ['required', 'string', 'min:3', 'max:1000'];
            $rules['notes'] = ['nullable', 'string', 'max:2000'];
            $rules['idempotency_key'] = ['required', 'uuid'];
        }

        return $rules;
    }

    private function options(array $data): array
    {
        $reprice = $data['pricing_mode'] === TransferPricingMode::Reprice->value;

        return [
            'pricing_mode' => $data['pricing_mode'],
            'enrollment_type' => $reprice ? ($data['enrollment_type'] ?? null) : null,
            'private_price' => $reprice ? ($data['private_price'] ?? null) : null,
            'manual_discount' => $reprice ? ($data['manual_discount'] ?? 0) : 0,
            'joined_at' => $data['joined_at'] ?? null,
            'allow_over_capacity' => (bool) ($data['allow_over_capacity'] ?? false),
            'custom_schedule' => (bool) ($data['custom_schedule'] ?? false),
            'schedule' => $data['schedule'] ?? [],
        ];
    }
}