
{{-- dashboard.groups.members.show --}}
{{-- @extends('layouts.app')

@section('page-pretitle', $group->code)
@section('page-title', $member->student->name ?? __('dashboard.groups.members.member_details'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.groups.members.edit', ['group' => $group, 'member' => $member]) }}" class="btn btn-primary">
        <i class="ti ti-edit me-2"></i>{{ __('dashboard.groups.members.edit') }}
    </a>
    <a href="{{ route('dashboard.groups.members.index', $group) }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.groups.members.back_to_members') }}
    </a>
@endsection

@section('content')
<div class="row row-deck row-cards">

    <!-- Summary cards -->
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="text-truncate">{{ __('dashboard.groups.members.total_cost') }}</div>
                <div class="h1 mb-0">{{ number_format($member->total_cost, 2) }} EGP</div>
                @if($member->discount_amount > 0)
                    <div class="text-danger small mt-1">
                        <i class="ti ti-discount-2 me-1"></i>-{{ number_format($member->discount_amount, 2) }} {{ __('dashboard.groups.members.discount') }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="text-truncate">{{ __('dashboard.groups.members.paid') }}</div>
                <div class="h1 mb-0 text-success">{{ number_format($paidAmount, 2) }} EGP</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="text-truncate">{{ __('dashboard.groups.members.remaining') }}</div>
                <div class="h1 mb-0 {{ $remainingAmount > 0 ? 'text-danger' : 'text-success' }}">
                    {{ number_format($remainingAmount, 2) }} EGP
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="text-truncate">{{ __('dashboard.groups.members.status') }}</div>
                <div class="mt-1">
                    <span class="badge fs-3
                        @if($member->status == 'active') bg-green
                        @elseif($member->status == 'left') bg-red
                        @elseif($member->status == 'completed') bg-teal
                        @else bg-orange @endif">
                        {{ $member->status_label ?? $member->status }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Student & enrollment info -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.groups.members.student_info') }}</h3>
            </div>
            <div class="list-group list-group-flush">
                <div class="list-group-item">
                    <div class="text-muted small">{{ __('dashboard.groups.members.student') }}</div>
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
                    <div class="text-muted small">{{ __('dashboard.groups.members.joined_at') }}</div>
                    {{ $member->joined_at->format('Y-m-d') }}
                </div>
                <div class="list-group-item">
                    <div class="text-muted small">{{ __('dashboard.groups.members.payment_method') }}</div>
                    {{ $member->payment_method === 'full' ? __('dashboard.groups.members.full_payment') : __('dashboard.groups.members.installments') }}
                </div>
                @if($member->notes)
                    <div class="list-group-item">
                        <div class="text-muted small">{{ __('dashboard.groups.members.notes') }}</div>
                        {{ $member->notes }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Installments -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.groups.members.installments') }}</h3>
            </div>
            <x-data-table
                id="installments-table"
                :show-checkboxes="false"
                :has-rows="$member->installments->isNotEmpty()"
                :empty-title="__('dashboard.groups.members.no_installments')"
                :empty-colspan="5"
            >
                <x-slot:header>
                    <th>#</th>
                    <th>{{ __('dashboard.groups.members.due_date') }}</th>
                    <th>{{ __('dashboard.groups.members.amount') }}</th>
                    <th>{{ __('dashboard.groups.members.paid') }}</th>
                    <th>{{ __('dashboard.groups.members.status') }}</th>
                </x-slot:header>

                @foreach($member->installments as $installment)
                    @php
                        $isOverdue = $installment->status->value !== 'paid' && $installment->due_date && $installment->due_date->isPast();
                    @endphp
                    <tr>
                        <td>{{ $installment->installment_number }}</td>
                        <td>
                            {{ $installment->due_date?->format('Y-m-d') ?? '-' }}
                            @if($isOverdue)
                                <span class="badge bg-danger-lt text-danger ms-1">{{ __('dashboard.groups.members.overdue') }}</span>
                            @endif
                        </td>
                        <td>{{ number_format($installment->due_amount, 2) }}</td>
                        <td class="text-success">{{ number_format($installment->paid_amount, 2) }}</td>
                        <td>
                            <span class="badge
                                @if($installment->status->value == 'paid') bg-green
                                @elseif($isOverdue) bg-red
                                @else bg-orange @endif">
                                {{ __('dashboard.groups.members.installment_status.' . $installment->status->value) }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </x-data-table>
        </div>

        <!-- Payments history -->
        <div class="card mt-3">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.groups.members.payments_history') }}</h3>
            </div>
            <x-data-table
                id="payments-table"
                :show-checkboxes="false"
                :has-rows="$member->payments->isNotEmpty()"
                :empty-title="__('dashboard.groups.members.no_payments')"
                :empty-colspan="5"
            >
                <x-slot:header>
                    <th>{{ __('dashboard.groups.members.payment_date') }}</th>
                    <th>{{ __('dashboard.groups.members.amount') }}</th>
                    <th>{{ __('dashboard.groups.members.payment_method') }}</th>
                    <th>{{ __('dashboard.groups.members.transaction_id') }}</th>
                    <th>{{ __('dashboard.groups.members.receipt') }}</th>
                </x-slot:header>

                <!-- ── Empty-state action ──────────────────────── -->
                <x-slot:emptyAction>
                        <a href="{{ route('dashboard.groups.members.create', $group) }}" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 5l0 14"/><path d="M5 12l14 0"/>
                            </svg>
                            {{ __('dashboard.groups.members.add_first_payment') }}
                        </a>
                </x-slot:emptyAction>

                @foreach($member->payments as $payment)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('Y-m-d') }}</td>
                        <td class="text-success fw-bold">{{ number_format($payment->amount, 2) }}</td>
                        <td>{{ __('dashboard.groups.members.payment_methods.' . $payment->payment_method) }}</td>
                        <td>{{ $payment->transaction_id ?? '-' }}</td>
                        <td>
                            @if($payment->receipt_image)
                                <a href="{{ asset('storage/' . $payment->receipt_image) }}" target="_blank">
                                    <i class="ti ti-photo"></i>
                                </a>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @endforeach
            </x-data-table>
        </div>
    </div>
</div>
@endsection --}}


@extends('layouts.app')

@section('page-pretitle', $group->code)
@section('page-title', $member->student->name ?? __('dashboard.groups.members.member_details'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.groups.members.edit', ['group' => $group, 'member' => $member]) }}" class="btn btn-primary">
        <i class="ti ti-edit me-2"></i>{{ __('dashboard.groups.members.edit') }}
    </a>
    <a href="{{ route('dashboard.groups.members.index', $group) }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.groups.members.back_to_members') }}
    </a>
@endsection

@section('content')
<div class="row row-deck row-cards">

    {{-- ─────────────────────────────────────────────
         Summary strip
    ───────────────────────────────────────────── --}}
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <span class="avatar avatar-xl rounded bg-blue-lt fs-1">
                            {{ mb_substr($member->student->name ?? '?', 0, 1) }}
                        </span>
                    </div>
                    <div class="col">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <h2 class="mb-0">{{ $member->student->name ?? '-' }}</h2>
                            <span class="badge fs-4
                                @if($member->status == 'active') bg-green
                                @elseif($member->status == 'left') bg-red
                                @elseif($member->status == 'completed') bg-teal
                                @else bg-orange @endif">
                                {{ $member->status_label ?? $member->status }}
                            </span>
                        </div>
                        <div class="text-muted">
                            <a href="{{ route('dashboard.students.show', $member->student) }}" class="text-muted">
                                {{ $member->student->email ?? '-' }}
                            </a>
                            &middot; {{ $member->student->phone ?? '-' }}
                            &middot; {{ __('dashboard.groups.members.joined_at') }}: {{ $member->joined_at->format('Y-m-d') }}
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
                            <span>{{ number_format($remainingAmount, 2) }} {{ __('dashboard.groups.members.remaining') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ─────────────────────────────────────────────
         Quick stat cards
    ───────────────────────────────────────────── --}}
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="text-truncate">{{ __('dashboard.groups.members.total_cost') }}</div>
                <div class="h1 mb-0">{{ number_format($member->total_cost, 2) }} EGP</div>
                @if($member->discount_amount > 0)
                    <div class="text-danger small mt-1">
                        <i class="ti ti-discount-2 me-1"></i>-{{ number_format($member->discount_amount, 2) }} {{ __('dashboard.groups.members.discount') }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="text-truncate">{{ __('dashboard.groups.members.paid') }}</div>
                <div class="h1 mb-0 text-success">{{ number_format($paidAmount, 2) }} EGP</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="text-truncate">{{ __('dashboard.groups.members.remaining') }}</div>
                <div class="h1 mb-0 {{ $remainingAmount > 0 ? 'text-danger' : 'text-success' }}">
                    {{ number_format($remainingAmount, 2) }} EGP
                </div>
            </div>
        </div>
    </div>

    {{-- <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="text-truncate">{{ __('dashboard.groups.members.attendance_rate') }}</div>
                <div class="h1 mb-0">
                    {{ $attendanceStats['total'] > 0 ? round((($attendanceStats['present'] + $attendanceStats['late']) / $attendanceStats['total']) * 100) . '%' : '-' }}
                </div>
                <div class="text-muted small mt-1">
                    {{ $attendanceStats['present'] + $attendanceStats['late'] }} / {{ $attendanceStats['total'] }} {{ __('dashboard.groups.members.lectures') }}
                </div>
            </div>
        </div>
    </div> --}}

    {{-- ─────────────────────────────────────────────
         Tabs
    ───────────────────────────────────────────── --}}
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs" data-bs-toggle="tabs">
                    <li class="nav-item">
                        <a href="#tab-overview" class="nav-link active" data-bs-toggle="tab">
                            <i class="ti ti-user me-1"></i>{{ __('dashboard.groups.members.tab_overview') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#tab-installments" class="nav-link" data-bs-toggle="tab">
                            <i class="ti ti-calendar-dollar me-1"></i>{{ __('dashboard.groups.members.installments') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#tab-payments" class="nav-link" data-bs-toggle="tab">
                            <i class="ti ti-receipt me-1"></i>{{ __('dashboard.groups.members.payments_history') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#tab-attendance" class="nav-link" data-bs-toggle="tab">
                            <i class="ti ti-clipboard-check me-1"></i>{{ __('dashboard.groups.members.tab_attendance') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#tab-discounts" class="nav-link" data-bs-toggle="tab">
                            <i class="ti ti-discount-2 me-1"></i>{{ __('dashboard.groups.members.tab_discounts') }}
                        </a>
                    </li>
                </ul>
            </div>

            <div class="card-body">
                <div class="tab-content">

                    {{-- ── Overview ─────────────────────────────── --}}
                    <div class="tab-pane active show" id="tab-overview">
                        <div class="row">
                            <div class="col-lg-6">
                                <h4>{{ __('dashboard.groups.members.student_info') }}</h4>
                                <div class="list-group list-group-flush mb-4">
                                    <div class="list-group-item">
                                        <div class="text-muted small">{{ __('dashboard.groups.members.student') }}</div>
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
                                        <div class="text-muted small">{{ __('dashboard.groups.members.payment_method') }}</div>
                                        {{ $member->payment_method === 'full' ? __('dashboard.groups.members.full_payment') : __('dashboard.groups.members.installments') }}
                                    </div>
                                    @if($member->left_at)
                                        <div class="list-group-item">
                                            <div class="text-muted small">{{ __('dashboard.groups.members.left_at') }}</div>
                                            {{ $member->left_at->format('Y-m-d') }}
                                        </div>
                                    @endif
                                    @if($member->notes)
                                        <div class="list-group-item">
                                            <div class="text-muted small">{{ __('dashboard.groups.members.notes') }}</div>
                                            {{ $member->notes }}
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <h4>{{ __('dashboard.groups.members.group_info') }}</h4>
                                <div class="list-group list-group-flush">
                                    <div class="list-group-item">
                                        <div class="text-muted small">{{ __('dashboard.groups.members.group_code') }}</div>
                                        <a href="{{ route('dashboard.groups.show', $group) }}">{{ $group->code }}</a>
                                    </div>
                                    <div class="list-group-item">
                                        <div class="text-muted small">{{ __('dashboard.groups.members.delivery_mode') }}</div>
                                        {{ $group->delivery_mode }}
                                    </div>
                                    <div class="list-group-item">
                                        <div class="text-muted small">{{ __('dashboard.groups.members.start_date') }}</div>
                                        {{ optional($group->start_date)->format('Y-m-d') ?? '-' }}
                                    </div>
                                    @if($group->assigned_instructor_id)
                                        <div class="list-group-item">
                                            <div class="text-muted small">{{ __('dashboard.groups.members.instructor') }}</div>
                                            {{ $group->assignedInstructor->name ?? '-' }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ── Installments ─────────────────────────── --}}
                    <div class="tab-pane" id="tab-installments">
                        <x-data-table
                            id="installments-table"
                            :show-checkboxes="false"
                            :has-rows="$member->installments->isNotEmpty()"
                            :empty-title="__('dashboard.groups.members.no_installments')"
                            :empty-colspan="5"
                        >
                            <x-slot:header>
                                <th>#</th>
                                <th>{{ __('dashboard.groups.members.due_date') }}</th>
                                <th>{{ __('dashboard.groups.members.amount') }}</th>
                                <th>{{ __('dashboard.groups.members.paid') }}</th>
                                <th>{{ __('dashboard.groups.members.status') }}</th>
                            </x-slot:header>

                            @foreach($member->installments as $installment)
                                @php
                                    $isOverdue = $installment->status->value !== 'paid' && $installment->due_date && $installment->due_date->isPast();
                                @endphp
                                <tr>
                                    <td>{{ $installment->installment_number }}</td>
                                    <td>
                                        {{ $installment->due_date?->format('Y-m-d') ?? '-' }}
                                        @if($isOverdue)
                                            <span class="badge bg-danger-lt text-danger ms-1">{{ __('dashboard.groups.members.overdue') }}</span>
                                        @endif
                                    </td>
                                    <td>{{ number_format($installment->due_amount, 2) }}</td>
                                    <td class="text-success">{{ number_format($installment->paid_amount, 2) }}</td>
                                    <td>
                                        <span class="badge
                                            @if($installment->status->value == 'paid') bg-green
                                            @elseif($isOverdue) bg-red
                                            @else bg-orange @endif">
                                            {{ __('dashboard.groups.members.installment_status.' . $installment->status->value) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </x-data-table>
                    </div>

                    {{-- ── Payments ──────────────────────────────── --}}
                    <div class="tab-pane" id="tab-payments">
                        <x-data-table
                            id="payments-table"
                            :show-checkboxes="false"
                            :has-rows="$member->payments->isNotEmpty()"
                            :empty-title="__('dashboard.groups.members.no_payments')"
                            :empty-colspan="6"
                        >
                            <x-slot:header>
                                <th>{{ __('dashboard.groups.members.payment_date') }}</th>
                                <th>{{ __('dashboard.groups.members.amount') }}</th>
                                <th>{{ __('dashboard.groups.members.payment_method') }}</th>
                                <th>{{ __('dashboard.groups.members.transaction_id') }}</th>
                                <th>{{ __('dashboard.groups.members.received_by') }}</th>
                                <th>{{ __('dashboard.groups.members.receipt') }}</th>
                            </x-slot:header>

                            <x-slot:emptyAction>
                                <a href="{{ route('dashboard.groups.members.create', $group) }}" class="btn btn-primary">
                                    <i class="ti ti-plus me-2"></i>{{ __('dashboard.groups.members.add_first_payment') }}
                                </a>
                            </x-slot:emptyAction>

                            @foreach($member->payments as $payment)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('Y-m-d') }}</td>
                                    <td class="text-success fw-bold">{{ number_format($payment->amount, 2) }}</td>
                                    <td>{{ __('dashboard.groups.members.payment_methods.' . $payment->payment_method->value) }}</td>
                                    <td>{{ $payment->transaction_id ?? '-' }}</td>
                                    <td>{{ $payment->receiver->name ?? '-' }}</td>
                                    <td>
                                        @if($payment->receipt_image)
                                            <a href="{{ asset('storage/' . $payment->receipt_image) }}" target="_blank">
                                                <i class="ti ti-photo"></i>
                                            </a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </x-data-table>
                    </div>

                    {{-- ── Attendance ────────────────────────────── --}}
                    {{-- <div class="tab-pane" id="tab-attendance">
                        <div class="row mb-3">
                            <div class="col-auto">
                                <span class="badge bg-green-lt text-green fs-3">{{ __('dashboard.groups.members.attendance_status.present') }}: {{ $attendanceStats['present'] }}</span>
                            </div>
                            <div class="col-auto">
                                <span class="badge bg-orange-lt text-orange fs-3">{{ __('dashboard.groups.members.attendance_status.late') }}: {{ $attendanceStats['late'] }}</span>
                            </div>
                            <div class="col-auto">
                                <span class="badge bg-red-lt text-red fs-3">{{ __('dashboard.groups.members.attendance_status.absent') }}: {{ $attendanceStats['absent'] }}</span>
                            </div>
                            <div class="col-auto">
                                <span class="badge bg-azure-lt text-azure fs-3">{{ __('dashboard.groups.members.attendance_status.excused') }}: {{ $attendanceStats['excused'] }}</span>
                            </div>
                        </div>

                        <x-data-table
                            id="attendance-table"
                            :show-checkboxes="false"
                            :has-rows="$lectures->isNotEmpty()"
                            :empty-title="__('dashboard.groups.members.no_lectures')"
                            :empty-colspan="4"
                        >
                            <x-slot:header>
                                <th>#</th>
                                <th>{{ __('dashboard.groups.members.lecture_date') }}</th>
                                <th>{{ __('dashboard.groups.members.topics_covered') }}</th>
                                <th>{{ __('dashboard.groups.members.status') }}</th>
                            </x-slot:header>

                            @foreach($lectures as $lecture)
                                @php
                                    $attendance = $attendanceByLecture->get($lecture->id);
                                    $status = $attendance->status ?? null;
                                @endphp
                                <tr>
                                    <td>{{ $lecture->lecture_number }}</td>
                                    <td>{{ $lecture->date->format('Y-m-d') }}</td>
                                    <td class="text-muted">{{ \Illuminate\Support\Str::limit($lecture->topics_covered, 60) ?: '-' }}</td>
                                    <td>
                                        @if(!$lecture->delivered)
                                            <span class="badge bg-secondary-lt text-secondary">{{ __('dashboard.groups.members.not_delivered_yet') }}</span>
                                        @elseif($status)
                                            <span class="badge
                                                @if($status == 'present') bg-green
                                                @elseif($status == 'late') bg-orange
                                                @elseif($status == 'excused') bg-azure
                                                @else bg-red @endif">
                                                {{ __('dashboard.groups.members.attendance_status.' . $status) }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary-lt text-secondary">{{ __('dashboard.groups.members.not_recorded') }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </x-data-table>
                    </div> --}}

                    {{-- ── Discounts ─────────────────────────────── --}}
                    <div class="tab-pane" id="tab-discounts">
                        <h4>{{ __('dashboard.groups.members.group_discounts') }}</h4>
                        @if($group->discounts->isEmpty())
                            <p class="text-muted">{{ __('dashboard.groups.members.no_group_discounts') }}</p>
                        @else
                            <div class="list-group list-group-flush mb-4">
                                @foreach($group->discounts as $discount)
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="fw-bold">
                                                {{ $discount->type === 'percentage' ? $discount->value . '%' : number_format($discount->value, 2) . ' EGP' }}
                                            </div>
                                            <div class="text-muted small">{{ $discount->reason ?? '-' }}</div>
                                        </div>
                                        <div class="text-muted small">
                                            @if($discount->valid_from || $discount->valid_to)
                                                {{ optional($discount->valid_from)->format('Y-m-d') ?? '...' }}
                                                &rarr;
                                                {{ optional($discount->valid_to)->format('Y-m-d') ?? '...' }}
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        {{-- <h4>{{ __('dashboard.groups.members.individual_discounts') }}</h4>
                        @if($member->discounts->isEmpty())
                            <p class="text-muted">{{ __('dashboard.groups.members.no_individual_discounts') }}</p>
                        @else
                            <div class="list-group list-group-flush">
                                @foreach($member->discounts as $discount)
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="fw-bold">
                                                {{ $discount->type === 'percentage' ? $discount->value . '%' : number_format($discount->value, 2) . ' EGP' }}
                                                @if(!$discount->is_active)
                                                    <span class="badge bg-secondary-lt text-secondary ms-1">{{ __('dashboard.groups.members.inactive') }}</span>
                                                @endif
                                            </div>
                                            <div class="text-muted small">{{ $discount->reason ?? '-' }}</div>
                                        </div>
                                        <div class="text-muted small">
                                            @if($discount->valid_from || $discount->valid_to)
                                                {{ optional($discount->valid_from)->format('Y-m-d') ?? '...' }}
                                                &rarr;
                                                {{ optional($discount->valid_to)->format('Y-m-d') ?? '...' }}
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif --}}
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection