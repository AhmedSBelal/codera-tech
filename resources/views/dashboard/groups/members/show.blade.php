<!-- resources/views/dashboard/groups/members/show.blade.php -->
@extends('layouts.app')

@section('page-pretitle', $group->code)
@section('page-title', $member->student->name ?? __('dashboard.groups.members.member_details'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    @if ($member->isTransferable())
        {{-- @can(\App\Enums\Permission::TRANSFER_GROUP_MEMBERS->value) --}}
            <a href="{{ route('dashboard.groups.members.transfer.create', [$group, $member]) }}" class="btn btn-outline-primary">
                <x-icon name="arrows-exchange" class="icon me-2" />
                {{ __('dashboard.groups.members.transfer.button') }}
            </a>
        {{-- @endcan --}}
    @endif
    <a href="{{ route('dashboard.groups.members.edit', [$group, $member]) }}" class="btn btn-primary">
        <x-icon name="edit" class="icon me-2" />
        {{ __('dashboard.groups.members.edit.edit') }}
    </a>

    <a href="{{ route('dashboard.groups.members.index', $group) }}" class="btn btn-ghost-secondary">
        <x-icon name="arrow-left" class="icon me-2" />
        {{ __('dashboard.groups.members.back_to_members') }}
    </a>
@endsection

@section('content')
    <div class="row row-deck row-cards">

        @if ($member->transferOut)
            <div class="col-12">
                <div class="alert alert-info mb-0">
                    {{ __('dashboard.groups.members.transfer.transferred_out', [
                        'group' => $member->transferOut->toGroup?->code,
                        'date' => $member->transferOut->transferred_at->format('Y-m-d'),
                        'amount' => number_format($member->transferOut->remaining_transferred, 2),
                    ]) }}
                    <a href="{{ route('dashboard.groups.members.show', [$member->transferOut->to_group_id, $member->transferOut->to_group_member_id]) }}"
                        class="alert-link ms-1">{{ __('dashboard.groups.members.transfer.open_new_membership') }}</a>
                </div>
            </div>
        @endif

        @if ($member->transferIn)
            <div class="col-12">
                <div class="alert alert-info mb-0">
                    {{ __('dashboard.groups.members.transfer.transferred_in', [
                        'group' => $member->transferIn->fromGroup?->code,
                        'credit' => number_format($member->carried_credit, 2),
                        'price' => number_format($member->original_price, 2),
                    ]) }}
                    <a href="{{ route('dashboard.groups.members.show', [$member->transferIn->from_group_id, $member->transferIn->from_group_member_id]) }}"
                        class="alert-link ms-1">{{ __('dashboard.groups.members.transfer.open_old_membership') }}</a>
                </div>
            </div>
        @endif

        <!-- ─────────────────────────────────────────────
                                     Summary strip
                                ───────────────────────────────────────────── -->
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="avatar avatar-xl rounded bg-primary-lt text-primary fs-1">
                                {{ mb_substr($member->student->name ?? '?', 0, 1) }}
                            </span>
                        </div>
                        <div class="col">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <h2 class="mb-0">{{ $member->student->name ?? '-' }}</h2>
                                @php
                                    $statusColors = [
                                        'active' => 'bg-success-lt text-success',
                                        'left' => 'bg-danger-lt text-danger',
                                        'completed' => 'bg-teal-lt text-teal',
                                        'suspended' => 'bg-warning-lt text-warning',
                                        'pending' => 'bg-primary-lt text-primary',
                                        'transferred' => 'bg-purple-lt text-purple',
                                        'inactive' => 'bg-secondary-lt text-secondary',
                                    ];
                                    $statusValue = $member->status->value ?? $member->status;
                                @endphp
                                <span class="badge {{ $statusColors[$statusValue] ?? 'bg-secondary-lt text-secondary' }}">
                                    {{ $member->status_label ?? ucfirst($statusValue) }}
                                </span>
                            </div>
                            <div class="text-muted">
                                <a href="{{ route('dashboard.students.show', $member->student) }}" class="text-muted">
                                    {{ $member->student->email ?? '-' }}
                                </a>
                                &middot; {{ $member->student->phone ?? '-' }}
                                &middot; {{ __('dashboard.groups.members.joined_at') }}:
                                {{ $member->joined_at->format('Y-m-d') }}
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted small">{{ __('dashboard.groups.members.payment_progress') }}</span>
                                <span class="fw-bold">{{ $paidPercentage }}%</span>
                            </div>
                            <div class="progress progress-sm">
                                <div class="progress-bar bg-success" style="width: {{ $paidPercentage }}%"></div>
                            </div>
                            <div class="d-flex justify-content-between mt-1 small text-muted">
                                <span>{{ number_format($paidAmount, 2) }} {{ __('dashboard.groups.members.paid') }}</span>
                                <span>{{ number_format($remainingAmount, 2) }}
                                    {{ __('dashboard.groups.members.remaining') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ─────────────────────────────────────────────
                                     Quick stat cards
                                ───────────────────────────────────────────── -->
        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="text-truncate text-muted small">{{ __('dashboard.groups.members.total_cost') }}
                            </div>
                            <div class="h1 mb-0">{{ number_format($member->effective_cost, 2) }} <small
                                    class="text-muted fs-6">EGP</small></div>
                            @if ((float) $member->transferred_out_amount > 0)
                                <div class="text-purple small mt-1">
                                    {{ __('dashboard.groups.members.transfer.sum.old_remaining') }}:
                                    {{ number_format($member->transferred_out_amount, 2) }}
                                </div>
                            @endif
                            @if ($member->discount_amount > 0)
                                <div class="text-danger small mt-1">
                                    <x-icon name="discount" class="icon icon-sm me-1" />
                                    -{{ number_format($member->discount_amount, 2) }}
                                    {{ __('dashboard.groups.members.discount') }}
                                </div>
                            @endif
                        </div>
                        <div class="ms-3">
                            <div class="avatar avatar-md bg-primary-lt text-primary">
                                <x-icon name="coin" class="icon" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="text-truncate text-muted small">{{ __('dashboard.groups.members.paid') }}</div>
                            <div class="h1 mb-0 text-success">{{ number_format($paidAmount, 2) }} <small
                                    class="text-muted fs-6">EGP</small></div>
                        </div>
                        <div class="ms-3">
                            <div class="avatar avatar-md bg-success-lt text-success">
                                <x-icon name="check" class="icon" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="text-truncate text-muted small">{{ __('dashboard.groups.members.remaining') }}
                            </div>
                            <div class="h1 mb-0 {{ $remainingAmount > 0 ? 'text-danger' : 'text-success' }}">
                                {{ number_format($remainingAmount, 2) }} <small class="text-muted fs-6">EGP</small>
                            </div>
                        </div>
                        <div class="ms-3">
                            <div
                                class="avatar avatar-md {{ $remainingAmount > 0 ? 'bg-danger-lt text-danger' : 'bg-success-lt text-success' }}">
                                <x-icon name="{{ $remainingAmount > 0 ? 'alert-circle' : 'check' }}" class="icon" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="text-truncate text-muted small">
                                {{ __('dashboard.groups.members.attendance_rate') }}</div>
                            <div class="h1 mb-0">
                                {{ $attendanceStats['total'] > 0 ? round((($attendanceStats['present'] + $attendanceStats['late']) / $attendanceStats['total']) * 100) . '%' : '-' }}
                            </div>
                            <div class="text-muted small mt-1">
                                {{ $attendanceStats['present'] + $attendanceStats['late'] }} /
                                {{ $attendanceStats['total'] }} {{ __('dashboard.groups.members.lectures') }}
                            </div>
                        </div>
                        <div class="ms-3">
                            <div class="avatar avatar-md bg-info-lt text-info">
                                <x-icon name="clipboard-check" class="icon" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ─────────────────────────────────────────────
                                     Tabs
                                ───────────────────────────────────────────── -->
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs" data-bs-toggle="tabs">
                        <li class="nav-item">
                            <a href="#tab-overview" class="nav-link active" data-bs-toggle="tab">
                                <x-icon name="user" class="icon me-1" />
                                {{ __('dashboard.groups.members.tab_overview') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#tab-installments" class="nav-link" data-bs-toggle="tab">
                                <x-icon name="calendar" class="icon me-1" />
                                {{ __('dashboard.groups.members.installments') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#tab-payments" class="nav-link" data-bs-toggle="tab">
                                <x-icon name="receipt" class="icon me-1" />
                                {{ __('dashboard.groups.members.payments_history') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#tab-attendance" class="nav-link" data-bs-toggle="tab">
                                <x-icon name="check" class="icon me-1" />
                                {{ __('dashboard.groups.members.tab_attendance') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#tab-discounts" class="nav-link" data-bs-toggle="tab">
                                <x-icon name="discount" class="icon me-1" />
                                {{ __('dashboard.groups.members.tab_discounts') }}
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="card-body">
                    <div class="tab-content">

                        <!-- ── Overview ─────────────────────────────── -->
                        <div class="tab-pane active show" id="tab-overview">
                            <div class="row">
                                <div class="col-lg-6">
                                    <h4>{{ __('dashboard.groups.members.student_info') }}</h4>
                                    <div class="list-group list-group-flush mb-4">
                                        <div class="list-group-item">
                                            <div class="text-muted small">{{ __('dashboard.groups.members.student') }}
                                            </div>
                                            <a href="{{ route('dashboard.students.show', $member->student) }}">
                                                {{ $member->student->name ?? '-' }}
                                            </a>
                                        </div>
                                        <div class="list-group-item">
                                            <div class="text-muted small">{{ __('dashboard.groups.members.email') }}</div>
                                            {{ $member->student->email ?? '-' }}
                                        </div>
                                        <div class="list-group-item">
                                            <div class="text-muted small">{{ __('dashboard.groups.members.phone') }}</div>
                                            {{ $member->student->phone ?? '-' }}
                                        </div>
                                        <div class="list-group-item">
                                            <div class="text-muted small">
                                                {{ __('dashboard.groups.members.payment_method') }}</div>
                                            {{ $member->payment_method === \App\Enums\PaymentMethodType::FULL ? __('dashboard.groups.members.full_payment') : __('dashboard.groups.members.installments') }}
                                        </div>
                                        @if ($member->left_at)
                                            <div class="list-group-item">
                                                <div class="text-muted small">{{ __('dashboard.groups.members.left_at') }}
                                                </div>
                                                {{ $member->left_at->format('Y-m-d') }}
                                            </div>
                                        @endif
                                        @if ($member->notes)
                                            <div class="list-group-item">
                                                <div class="text-muted small">{{ __('dashboard.groups.members.notes') }}
                                                </div>
                                                {{ $member->notes }}
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <h4>{{ __('dashboard.groups.members.group_info') }}</h4>
                                    <div class="list-group list-group-flush">
                                        <div class="list-group-item">
                                            <div class="text-muted small">{{ __('dashboard.groups.members.group_code') }}
                                            </div>
                                            <a
                                                href="{{ route('dashboard.groups.show', $group) }}">{{ $group->code }}</a>
                                        </div>
                                        <div class="list-group-item">
                                            <div class="text-muted small">
                                                {{ __('dashboard.groups.members.delivery_mode') }}</div>
                                            @php
                                                $deliveryMode =
                                                    $group->delivery_mode instanceof \App\Enums\DeliveryMode
                                                        ? $group->delivery_mode
                                                        : \App\Enums\DeliveryMode::tryFrom($group->delivery_mode);
                                            @endphp
                                            @if ($deliveryMode)
                                                <span
                                                    class="badge bg-{{ $deliveryMode->color() }}-lt text-{{ $deliveryMode->color() }}">
                                                    <x-icon name="{{ $deliveryMode->icon() }}"
                                                        class="icon icon-sm me-1" />
                                                    {{ $deliveryMode->label() }}
                                                </span>
                                            @else
                                                {{ $group->delivery_mode }}
                                            @endif
                                        </div>
                                        <div class="list-group-item">
                                            <div class="text-muted small">{{ __('dashboard.groups.members.start_date') }}
                                            </div>
                                            {{ optional($group->start_date)->format('Y-m-d') ?? '-' }}
                                        </div>
                                        @if ($group->assigned_instructor_id)
                                            <div class="list-group-item">
                                                <div class="text-muted small">
                                                    {{ __('dashboard.groups.members.instructor') }}</div>
                                                {{ $group->instructor->name ?? '-' }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ── Installments ─────────────────────────── -->
                        <div class="tab-pane" id="tab-installments">
                            <x-data-table id="installments-table" :show-checkboxes="false" :has-rows="$member->installments->isNotEmpty()" :empty-title="__('dashboard.groups.members.no_installments')"
                                :empty-colspan="5">
                                <x-slot:header>
                                    <th>#</th>
                                    <th>{{ __('dashboard.groups.members.edit.due_date') }}</th>
                                    <th>{{ __('dashboard.groups.members.edit.amount') }}</th>
                                    <th>{{ __('dashboard.groups.members.paid') }}</th>
                                    <th>{{ __('dashboard.groups.members.status') }}</th>
                                </x-slot:header>

                                @foreach ($member->installments as $installment)
                                    @php
                                        $isOverdue =
                                            in_array(
                                                $installment->status->value,
                                                \App\Enums\InstallmentStatus::openValues(),
                                                true,
                                            ) &&
                                            $installment->due_date &&
                                            $installment->due_date->isPast();
                                        $statusColors = [
                                            'paid' => 'bg-success-lt text-success',
                                            'pending' => 'bg-warning-lt text-warning',
                                            'overdue' => 'bg-danger-lt text-danger',
                                            'partially_paid' => 'bg-info-lt text-info',
                                            'transferred' => 'bg-purple-lt text-purple',
                                        ];
                                        $statusIcons = [
                                            'paid' => 'check',
                                            'pending' => 'clock',
                                            'overdue' => 'alert-triangle',
                                            'partially_paid' => 'progress',
                                            'transferred' => 'arrows-exchange',
                                        ];
                                        $instStatus = $installment->status->value;
                                        $displayStatus = $isOverdue ? 'overdue' : $instStatus;
                                    @endphp
                                    <tr>
                                        <td>{{ $installment->installment_number }}</td>
                                        <td>
                                            {{ $installment->due_date?->format('Y-m-d') ?? '-' }}
                                            @if ($isOverdue)
                                                <span class="badge bg-danger-lt text-danger ms-1">
                                                    <x-icon name="alert-triangle" class="icon icon-sm me-1" />
                                                    {{ __('dashboard.groups.members.overdue') }}
                                                </span>
                                            @endif
                                        </td>
                                        <td>{{ number_format($installment->due_amount, 2) }}</td>
                                        <td class="text-success">{{ number_format($installment->paid_amount, 2) }}</td>
                                        <td>
                                            <span
                                                class="badge {{ $statusColors[$displayStatus] ?? 'bg-secondary-lt text-secondary' }}">
                                                <x-icon name="{{ $statusIcons[$displayStatus] ?? 'help-circle' }}"
                                                    class="icon icon-sm me-1" />
                                                {{ __('dashboard.groups.members.installment_status.' . $displayStatus) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </x-data-table>
                        </div>

                        <!-- ── Payments ─────────────────────────────── -->
                        <div class="tab-pane" id="tab-payments">
                            <x-data-table id="payments-table" :show-checkboxes="false" :has-rows="$member->payments->isNotEmpty()" :empty-title="__('dashboard.groups.members.no_payments')"
                                :empty-colspan="6">
                                <x-slot:header>
                                    <th>{{ __('dashboard.groups.members.edit.payment_date') }}</th>
                                    <th>{{ __('dashboard.groups.members.edit.amount') }}</th>
                                    <th>{{ __('dashboard.groups.members.payment_method') }}</th>
                                    <th>{{ __('dashboard.groups.members.transaction_id') }}</th>
                                    <th>{{ __('dashboard.groups.members.received_by') }}</th>
                                    <th>{{ __('dashboard.groups.members.receipt') }}</th>
                                </x-slot:header>

                                <x-slot:emptyAction>
                                    <a href="{{ route('dashboard.payments.create', ['group_member_id' => $member->id]) }}"
                                        class="btn btn-primary">
                                        <x-icon name="plus" class="icon me-2" />
                                        {{ __('dashboard.groups.members.edit.add_first_payment') }}
                                    </a>
                                </x-slot:emptyAction>

                                @foreach ($member->payments as $payment)
                                    <tr @class(['text-muted' => $payment->status === 'reversed'])>
                                        <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('Y-m-d') }}</td>
                                        <td
                                            class="{{ $payment->status === 'reversed' ? 'text-decoration-line-through' : 'text-success fw-bold' }}">
                                            {{ number_format($payment->amount, 2) }}
                                            @if ($payment->status === 'reversed')
                                                <span
                                                    class="badge bg-secondary-lt text-secondary ms-1">{{ __('dashboard.students.timeline.reversed') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $paymentMethodLabels = [
                                                    'cash' => __('dashboard.groups.members.payment_methods.cash'),
                                                    'bank_transfer' => __(
                                                        'dashboard.groups.members.payment_methods.bank_transfer',
                                                    ),
                                                    'instapay' => __(
                                                        'dashboard.groups.members.payment_methods.instapay',
                                                    ),
                                                    'card' => __('dashboard.groups.members.payment_methods.card'),
                                                    'other' => __('dashboard.groups.members.payment_methods.other'),
                                                ];
                                                $paymentMethodIcons = [
                                                    'cash' => 'cash',
                                                    'bank_transfer' => 'credit-card',
                                                    'instapay' => 'phone',
                                                    'card' => 'credit-card',
                                                    'other' => 'circle',
                                                ];
                                                $pmValue =
                                                    $payment->payment_method instanceof \App\Enums\PaymentMethod
                                                        ? $payment->payment_method->value
                                                        : (string) $payment->payment_method;
                                            @endphp
                                            <span class="badge bg-secondary-lt text-secondary">
                                                <x-icon name="{{ $paymentMethodIcons[$pmValue] ?? 'circle' }}"
                                                    class="icon icon-sm me-1" />
                                                {{ $paymentMethodLabels[$pmValue] ?? $pmValue }}
                                            </span>
                                        </td>
                                        <td>{{ $payment->transaction_id ?? '-' }}</td>
                                        <td>{{ $payment->receivedByUser->name ?? __('dashboard.groups.members.system') }}
                                        </td>
                                        <td>
                                            @if ($payment->receipt_image)
                                                <a href="{{ asset('storage/' . $payment->receipt_image) }}"
                                                    target="_blank">
                                                    <x-icon name="photo" class="icon" />
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </x-data-table>
                        </div>

                        <!-- ── Attendance ────────────────────────────── -->
                        <div class="tab-pane" id="tab-attendance">
                            <div class="row mb-3 g-2">
                                <div class="col-auto">
                                    <span class="badge bg-success-lt text-success fs-6">
                                        <x-icon name="check" class="icon icon-sm me-1" />
                                        {{ __('dashboard.groups.members.attendance_status.present') }}:
                                        {{ $attendanceStats['present'] }}
                                    </span>
                                </div>
                                <div class="col-auto">
                                    <span class="badge bg-warning-lt text-warning fs-6">
                                        <x-icon name="clock" class="icon icon-sm me-1" />
                                        {{ __('dashboard.groups.members.attendance_status.late') }}:
                                        {{ $attendanceStats['late'] }}
                                    </span>
                                </div>
                                <div class="col-auto">
                                    <span class="badge bg-danger-lt text-danger fs-6">
                                        <x-icon name="circle-x" class="icon icon-sm me-1" />
                                        {{ __('dashboard.groups.members.attendance_status.absent') }}:
                                        {{ $attendanceStats['absent'] }}
                                    </span>
                                </div>
                                <div class="col-auto">
                                    <span class="badge bg-info-lt text-info fs-6">
                                        <x-icon name="shield-check" class="icon icon-sm me-1" />
                                        {{ __('dashboard.groups.members.attendance_status.excused') }}:
                                        {{ $attendanceStats['excused'] }}
                                    </span>
                                </div>
                            </div>

                            <x-data-table id="attendance-table" :show-checkboxes="false" :has-rows="$lectures->isNotEmpty()" :empty-title="__('dashboard.groups.members.no_lectures')"
                                :empty-colspan="4">
                                <x-slot:header>
                                    <th>#</th>
                                    <th>{{ __('dashboard.groups.members.lecture_date') }}</th>
                                    <th>{{ __('dashboard.groups.members.topics_covered') }}</th>
                                    <th>{{ __('dashboard.groups.members.status') }}</th>
                                </x-slot:header>

                                @foreach ($lectures as $lecture)
                                    @php
                                        $attendance = $attendanceByLecture->get($lecture->id);
                                        $status = $attendance->status->value ?? null;

                                        $attendanceStatusColors = [
                                            'present' => 'bg-success-lt text-success',
                                            'late' => 'bg-warning-lt text-warning',
                                            'absent' => 'bg-danger-lt text-danger',
                                            'excused' => 'bg-info-lt text-info',
                                        ];
                                        $attendanceStatusIcons = [
                                            'present' => 'check',
                                            'late' => 'clock',
                                            'absent' => 'circle-x',
                                            'excused' => 'shield-check',
                                        ];
                                    @endphp
                                    <tr>
                                        <td>{{ $lecture->lecture_number }}</td>
                                        <td>{{ $lecture->date->format('Y-m-d') }}</td>
                                        <td class="text-muted">
                                            {{ \Illuminate\Support\Str::limit($lecture->topics_covered, 60) ?: '-' }}</td>
                                        <td>
                                            @if ($lecture->status->value !== 'delivered')
                                                <span class="badge bg-secondary-lt text-secondary">
                                                    <x-icon name="clock" class="icon icon-sm me-1" />
                                                    {{ __('dashboard.groups.members.not_delivered_yet') }}
                                                </span>
                                            @elseif($status)
                                                <span
                                                    class="badge {{ $attendanceStatusColors[$status] ?? 'bg-secondary-lt text-secondary' }}">
                                                    <x-icon name="{{ $attendanceStatusIcons[$status] ?? 'help-circle' }}"
                                                        class="icon icon-sm me-1" />
                                                    {{ __('dashboard.groups.members.attendance_status.' . $status) }}
                                                </span>
                                            @else
                                                <span class="badge bg-secondary-lt text-secondary">
                                                    <x-icon name="help-circle" class="icon icon-sm me-1" />
                                                    {{ __('dashboard.groups.members.not_recorded') }}
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </x-data-table>
                        </div>

                        <!-- ── Discounts ─────────────────────────────── -->
                        <div class="tab-pane" id="tab-discounts">
                            <h4>{{ __('dashboard.groups.members.group_discounts') }}</h4>
                            @if ($group->discounts->isEmpty())
                                <p class="text-muted">{{ __('dashboard.groups.members.no_group_discounts') }}</p>
                            @else
                                <div class="list-group list-group-flush mb-4">
                                    @foreach ($group->discounts as $discount)
                                        <div class="list-group-item d-flex justify-content-between align-items-center">
                                            <div>
                                                <div class="fw-bold">
                                                    @php
                                                        $discountTypeColors = [
                                                            'percentage' => 'bg-primary-lt text-primary',
                                                            'fixed' => 'bg-indigo-lt text-indigo',
                                                        ];
                                                        $discountTypeIcons = [
                                                            'percentage' => 'percentage',
                                                            'fixed' => 'currency-dollar',
                                                        ];
                                                        $discountTypeValue =
                                                            $discount->type instanceof \App\Enums\DiscountType
                                                                ? $discount->type->value
                                                                : (string) $discount->type;
                                                    @endphp
                                                    <span
                                                        class="badge {{ $discountTypeColors[$discountTypeValue] ?? 'bg-secondary-lt text-secondary' }}">
                                                        <x-icon
                                                            name="{{ $discountTypeIcons[$discountTypeValue] ?? 'help-circle' }}"
                                                            class="icon icon-sm me-1" />
                                                        {{ $discountTypeValue === 'percentage' ? $discount->value . '%' : number_format($discount->value, 2) . ' EGP' }}
                                                    </span>
                                                </div>
                                                <div class="text-muted small">{{ $discount->reason ?? '-' }}</div>
                                            </div>
                                            <div class="text-muted small">
                                                @if ($discount->valid_from || $discount->valid_to)
                                                    {{ optional($discount->valid_from)->format('Y-m-d') ?? '...' }}
                                                    &rarr;
                                                    {{ optional($discount->valid_to)->format('Y-m-d') ?? '...' }}
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <h4>{{ __('dashboard.groups.members.edit.individual_discount') }}</h4>
                            @if (!$member->discount_amount || $member->discount_amount == 0)
                                <p class="text-muted">{{ __('dashboard.groups.members.edit.no_individual_discount') }}
                                </p>
                            @else
                                @php
                                    $deliveryMode = $group->course->deliveryModes->firstWhere(
                                        'mode',
                                        $group->delivery_mode,
                                    );
                                    $basePrice = (float) ($member->base_price ?? ($deliveryMode->price ?? 0));
                                    $discountPercentage =
                                        $basePrice > 0 ? round(($member->discount_amount / $basePrice) * 100, 1) : 0;
                                @endphp
                                <div class="card bg-light-lt">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <div class="fw-bold text-danger">
                                                    <x-icon name="discount" class="icon icon-sm me-1" />
                                                    -{{ number_format($member->discount_amount, 2) }} EGP
                                                    <span class="badge bg-danger-lt text-danger ms-1">
                                                        {{ $discountPercentage }}%
                                                    </span>
                                                </div>
                                                <div class="text-muted small">
                                                    {{ __('dashboard.groups.members.manual_discount') }}
                                                </div>
                                            </div>
                                            <div class="text-end">
                                                <div class="text-muted small">
                                                    {{ __('dashboard.groups.members.edit.final_price') }}</div>
                                                <div class="fw-bold text-primary">
                                                    {{ number_format($member->effective_cost, 2) }} EGP
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
