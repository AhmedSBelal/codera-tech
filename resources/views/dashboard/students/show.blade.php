{{-- resources/views/dashboard/students/show.blade.php --}}
@extends('layouts.app')

@push('css')
    <style>
        /* Soft status badge */
        .student-status-badge {
            font-weight: 500;
        }

        /* Timeline icon with soft background */
        .timeline-event-icon.bg-green-lt {
            background: var(--tblr-green-lt, rgba(var(--tblr-green-rgb), .1)) !important;
            color: var(--tblr-green, #2fb344) !important;
        }

        .timeline-event-icon.bg-blue-lt {
            background: var(--tblr-blue-lt, rgba(var(--tblr-blue-rgb), .1)) !important;
            color: var(--tblr-blue, #206bc4) !important;
        }
    </style>
@endpush

@section('page-title', $student->name)
@section('page-pretitle', __('dashboard.students.show.students'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.students.edit', $student) }}" class="btn btn-primary">
        <x-icon name="edit" class="icon me-1" />
        {{ __('dashboard.students.show.edit') }}
    </a>
    <a href="{{ route('dashboard.students.index') }}" class="btn btn-outline-secondary">
        <x-icon name="arrow-left" class="icon me-1" />
        {{ __('dashboard.students.show.back_to_list') }}
    </a>
@endsection

@section('content')
    <div class="row row-cards">

        <!-- ═══════════════════════════════════════════════════════════
             MAIN CONTENT
        ════════════════════════════════════════════════════════════ -->
        <div class="col-lg-8">

            <!-- ── Basic Information ─────────────────────────────── -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.students.show.basic_information') }}</h3>
                </div>
                <div class="card-body">
                    <div class="datagrid">
                        <div class="datagrid-item">
                            <div class="datagrid-title">{{ __('dashboard.students.show.full_name') }}</div>
                            <div class="datagrid-content">{{ $student->name }}</div>
                        </div>
                        <div class="datagrid-item">
                            <div class="datagrid-title">{{ __('dashboard.students.show.email') }}</div>
                            <div class="datagrid-content">
                                @if($student->email)
                                    <a href="mailto:{{ $student->email }}" class="text-reset">{{ $student->email }}</a>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </div>
                        </div>
                        <div class="datagrid-item">
                            <div class="datagrid-title">{{ __('dashboard.students.show.phone') }}</div>
                            <div class="datagrid-content">
                                @if($student->phone)
                                    <x-icon name="phone" class="icon icon-sm me-1" />
                                    <a href="tel:{{ $student->phone }}" class="text-reset">{{ $student->phone }}</a>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </div>
                        </div>
                        <div class="datagrid-item">
                            <div class="datagrid-title">{{ __('dashboard.students.show.status') }}</div>
                            <div class="datagrid-content">
                                @if($student->is_active)
                                    <span class="badge badge-sm bg-green-lt student-status-badge">
                                        <x-icon name="check" class="icon icon-sm me-1" />
                                        {{ __('dashboard.students.show.active') }}
                                    </span>
                                @else
                                    <span class="badge badge-sm bg-red-lt student-status-badge">
                                        <x-icon name="x" class="icon icon-sm me-1" />
                                        {{ __('dashboard.students.show.inactive') }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── Profile Information ───────────────────────────── -->
            @if($student->profile)
                <div class="card mt-3">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('dashboard.students.show.profile_information') }}</h3>
                    </div>
                    <div class="card-body">
                        <div class="datagrid">
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.students.show.guardian_phone') }}</div>
                                <div class="datagrid-content">
                                    @if($student->profile->guardian_phone)
                                        <x-icon name="phone" class="icon icon-sm me-1" />
                                        <a href="tel:{{ $student->profile->guardian_phone }}"
                                            class="text-reset">{{ $student->profile->guardian_phone }}</a>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </div>
                            </div>
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.students.show.education_level') }}</div>
                                <div class="datagrid-content">
                                    {{ $student->profile->education_level ?? '—' }}
                                </div>
                            </div>
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.students.show.age') }}</div>
                                <div class="datagrid-content">
                                    {{ $student->profile->age ? $student->profile->age . ' ' . __('dashboard.students.show.years') : '—' }}
                                </div>
                            </div>
                            @if($student->profile->notes)
                                <div class="datagrid-item">
                                    <div class="datagrid-title">{{ __('dashboard.students.show.notes') }}</div>
                                    <div class="datagrid-content">
                                        {{ $student->profile->notes }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <!-- ── Branches ──────────────────────────────────────── -->
            <div class="card mt-3">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.students.show.branches') }}</h3>
                </div>
                <div class="card-body">
                    @if($student->branches->count() > 0)
                        <div class="d-flex flex-wrap gap-1">
                            @foreach($student->branches as $branch)
                                <span class="badge bg-blue-lt">{{ $branch->name }}</span>
                            @endforeach
                        </div>
                    @else
                        <div class="empty">
                            <p class="empty-title">{{ __('dashboard.students.show.no_branches_assigned') }}</p>
                            <p class="empty-subtitle text-muted">
                                {{ __('dashboard.students.show.no_branches_assigned_message') }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- ═══════════════════════════════════════════════════════════
             SIDEBAR
        ════════════════════════════════════════════════════════════ -->
        <div class="col-lg-4">

            <!-- ── Quick Stats ───────────────────────────────────── -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.students.show.quick_stats') }}</h3>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="card card-sm">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-auto">
                                            <span class="bg-primary-lt avatar">
                                                <x-icon name="building" class="icon text-primary" />
                                            </span>
                                        </div>
                                        <div class="col">
                                            <div class="font-weight-medium">{{ $student->branches->count() }}</div>
                                            <div class="text-muted">{{ __('dashboard.students.show.branches') }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card card-sm">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-auto">
                                            @if($student->is_active)
                                                <span class="bg-green-lt avatar">
                                                    <x-icon name="check" class="icon text-success" />
                                                </span>
                                            @else
                                                <span class="bg-red-lt avatar">
                                                    <x-icon name="x" class="icon text-danger" />
                                                </span>
                                            @endif
                                        </div>
                                        <div class="col">
                                            <div class="font-weight-medium">
                                                {{ $student->is_active ? __('dashboard.students.show.active') : __('dashboard.students.show.inactive') }}
                                            </div>
                                            <div class="text-muted">{{ __('dashboard.students.show.status') }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── Timeline ──────────────────────────────────────── -->
            <div class="card mt-3">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.students.show.timeline') }}</h3>
                </div>
                <div class="card-body">
                    <ul class="timeline">
                        <li class="timeline-event">
                            <div class="timeline-event-icon bg-blue-lt">
                                <x-icon name="plus" class="icon" />
                            </div>
                            <div class="card timeline-event-card">
                                <div class="card-body">
                                    <div class="text-muted small">{{ $student->created_at->format('M d, Y h:i A') }}</div>
                                    <div>{{ __('dashboard.students.show.student_created') }}</div>
                                    @if($student->creator)
                                        <div class="text-muted small">{{ __('dashboard.students.show.by') }}
                                            {{ $student->creator->name }}</div>
                                    @endif
                                </div>
                            </div>
                        </li>
                        @if($student->updated_at != $student->created_at)
                            <li class="timeline-event">
                                <div class="timeline-event-icon bg-green-lt">
                                    <x-icon name="edit" class="icon" />
                                </div>
                                <div class="card timeline-event-card">
                                    <div class="card-body">
                                        <div class="text-muted small">{{ $student->updated_at->format('M d, Y h:i A') }}</div>
                                        <div>{{ __('dashboard.students.show.last_updated') }}</div>
                                        @if($student->updater)
                                            <div class="text-muted small">{{ __('dashboard.students.show.by') }}
                                                {{ $student->updater->name }}</div>
                                        @endif
                                    </div>
                                </div>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>

            <!-- ── Actions ───────────────────────────────────────── -->
            <div class="card mt-3">
                <div class="card-body">
                    <div class="d-flex flex-column gap-2">
                        <form action="{{ route('dashboard.students.toggle-status', $student) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-primary w-100">
                                @if($student->is_active)
                                    <x-icon name="player-pause" class="icon me-1" />
                                    {{ __('dashboard.students.show.deactivate_student') }}
                                @else
                                    <x-icon name="check" class="icon me-1" />
                                    {{ __('dashboard.students.show.activate_student') }}
                                @endif
                            </button>
                        </form>

                        <form id="delete-student-form" action="{{ route('dashboard.students.destroy', $student) }}"
                            method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100">
                                <x-icon name="trash" class="icon me-1" />
                                {{ __('dashboard.students.show.delete_student') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- ═══════════════════════════════════════════════════════════
             TABS: FINANCIALS, GROUPS, LECTURES
        ════════════════════════════════════════════════════════════ -->
        <div class="card mt-3">
            <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs" data-bs-toggle="tabs">
                    <li class="nav-item">
                        <a href="#tabs-financials" class="nav-link active" data-bs-toggle="tab">
                            <x-icon name="wallet" class="icon me-1" />
                            {{ __('dashboard.students.show.financials') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#tabs-groups" class="nav-link" data-bs-toggle="tab">
                            <x-icon name="users" class="icon me-1" />
                            {{ __('dashboard.students.show.groups') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#tabs-lectures" class="nav-link" data-bs-toggle="tab">
                            <x-icon name="book" class="icon me-1" />
                            {{ __('dashboard.students.show.lectures') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#tab-timeline" class="nav-link" data-bs-toggle="tab">
                            <x-icon name="clock" class="icon me-1" />{{ __('dashboard.students.show.timeline') }}
                        </a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content">

                    <!-- ── Tab 1: Financials ──────────────────────── -->
                    <div class="tab-pane active show" id="tabs-financials">

                        <!-- Financial Summary Cards (5 Cards) -->
                        <div class="row g-2 mb-4">
                            <!-- 1. إجمالي التكلفة -->
                            <div class="col-12 col-sm-6 col-md-4 col-xl">
                                <div class="card card-sm bg-primary-lt border-0 h-100">
                                    <div class="card-body p-3 text-center">
                                        <div class="text-muted small mb-1">{{ __('dashboard.students.show.total_cost') }}
                                        </div>
                                        <div class="h2 mb-0 text-primary">{{ number_format($student->total_cost, 2) }}</div>
                                    </div>
                                </div>
                            </div>

                            <!-- 2. المدفوع للكورسات (تسديد الأقساط) -->
                            <div class="col-12 col-sm-6 col-md-4 col-xl">
                                <div class="card card-sm bg-success-lt border-0 h-100">
                                    <div class="card-body p-3 text-center">
                                        <div class="text-muted small mb-1">
                                            {{ __('dashboard.students.show.total_paid_courses') }}</div>
                                        <div class="h2 mb-0 text-success">
                                            {{ number_format($student->installments->sum('paid_amount'), 2) }}</div>
                                    </div>
                                </div>
                            </div>

                            <!-- 3. إجمالي الداخل للخزنة (الكاش الفعلي) -->
                            <div class="col-12 col-sm-6 col-md-4 col-xl">
                                <div class="card card-sm bg-teal-lt border-0 h-100">
                                    <div class="card-body p-3 text-center">
                                        <div class="text-muted small mb-1">
                                            {{ __('dashboard.students.show.total_cash_received') }}</div>
                                        <div class="h2 mb-0 text-teal">{{ number_format($student->total_paid, 2) }}</div>
                                    </div>
                                </div>
                            </div>

                            <!-- 4. المتبقي (الديون) -->
                            <div class="col-12 col-sm-6 col-md-4 col-xl">
                                <div class="card card-sm bg-danger-lt border-0 h-100">
                                    <div class="card-body p-3 text-center">
                                        <div class="text-muted small mb-1">{{ __('dashboard.students.show.remaining') }}
                                        </div>
                                        <div class="h2 mb-0 text-danger">
                                            {{ number_format($student->installments->sum('remaining_amount'), 2) }}</div>
                                    </div>
                                </div>
                            </div>

                            <!-- 5. الرصيد في المحفظة -->
                            <div class="col-12 col-sm-6 col-md-4 col-xl">
                                <div class="card card-sm bg-azure-lt border-0 h-100">
                                    <div class="card-body p-3 text-center">
                                        <div class="text-muted small mb-1">
                                            {{ __('dashboard.students.show.wallet_balance') }}</div>
                                        <div class="h2 mb-0 text-azure">{{ number_format($student->balance, 2) }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Transactions Table -->
                        <h4 class="mb-3">{{ __('dashboard.students.show.transaction_history') }}</h4>
                        <div class="table-responsive">
                            <table class="table table-vcenter card-table table-striped">
                                <thead>
                                    <tr>
                                        <th>{{ __('dashboard.students.show.actual_payment_date') }}</th>
                                        <th>{{ __('dashboard.students.show.system_registration_date') }}</th>
                                        <th>{{ __('dashboard.students.show.recorded_by_employee') }}</th>
                                        <th>{{ __('dashboard.students.show.type') }}</th>
                                        <th>{{ __('dashboard.students.show.transaction_details') }}</th>
                                        <th>{{ __('dashboard.students.show.amount') }}</th>
                                        <th>{{ __('dashboard.students.show.proof') }}</th>
                                        <th>{{ __('dashboard.students.show.notes') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($student->transactions as $txn)
                                        @php
                                            $typeValue = $txn->type?->value ?? $txn->type;
                                            $installment = null;

                                            if ($txn->type === \App\Enums\TransactionType::InstallmentPayment) {
                                                // إذا كان المرجع يبدأ بـ INST- كما في الـ migration التاريخية
                                                if (str_starts_with($txn->reference_number ?? '', 'INST-')) {
                                                    $instId = str_replace('INST-', '', $txn->reference_number);
                                                    $installment = $student->installments->firstWhere('id', $instId);
                                                } else {
                                                    // محاولة البحث في الـ notes أو عبر علاقة مباشرة لو متوفرة
                                                    $installment = $student->installments->first(function ($inst) use ($txn) {
                                                        return str_contains($txn->notes ?? '', 'قسط #' . $inst->installment_number);
                                                    });
                                                }
                                            }

                                            $group = $installment?->groupMember?->group;

                                            $receiptImage = null;
                                            if (str_starts_with($txn->idempotency_key ?? '', 'historical_payment_')) {
                                                $paymentId = str_replace('historical_payment_', '', $txn->idempotency_key);
                                                $payment = $student->allGroups->flatMap->payments->firstWhere('id', $paymentId);
                                                $receiptImage = $payment?->receipt_image;
                                            }
                                        @endphp
                                        <tr>
                                            <td class="text-nowrap">
                                                {{ $txn->posted_at ? \Carbon\Carbon::parse($txn->posted_at)->format('Y-m-d') : '—' }}
                                            </td>
                                            <td class="text-muted small text-nowrap">
                                                {{ $txn->created_at->format('Y-m-d H:i') }}
                                            </td>
                                            <td>
                                                @if($txn->creator)
                                                    <span class="badge bg-purple-lt">{{ $txn->creator->name }}</span>
                                                @else
                                                    <span class="badge bg-secondary-lt">{{ __('dashboard.students.show.system_settlement') }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge {{ $txn->direction->value === 'credit' ? 'bg-success-lt' : 'bg-danger-lt' }}">
                                                    {{ method_exists($txn->type, 'label') ? $txn->type->label() : $txn->type->value }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($typeValue === 'installment_payment' && $installment)
                                                    <div class="fw-bold text-danger">{{ __('dashboard.students.show.installment_hash') }}{{ $installment->installment_number }}</div>
                                                    <small class="text-muted">{{ __('dashboard.students.show.group') }}: {{ $group?->code }}</small>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                            <td class="fw-bold {{ $txn->direction->value === 'credit' ? 'text-success' : 'text-danger' }}">
                                                {{ $txn->direction->value === 'credit' ? '+' : '-' }}{{ number_format($txn->amount, 2) }}
                                            </td>
                                            <td>
                                                @if($receiptImage)
                                                    <a href="{{ asset('storage/' . $receiptImage) }}" target="_blank" class="btn btn-sm btn-icon btn-ghost-primary" title="{{ __('dashboard.students.show.view_receipt') }}">
                                                        <x-icon name="photo" class="icon" />
                                                    </a>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                            <td class="text-muted small">{{ $txn->notes ?? '—' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center text-muted py-3">
                                                {{ __('dashboard.students.show.no_transactions') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>

                    <!-- ── Tab 2: Groups & Installments ──────────────────────────── -->
                    <div class="tab-pane" id="tabs-groups">
                        @forelse($student->allGroups as $group)
                           @php
                                // 1. حسابات الأقساط
                                $groupInstallments = $student->installments->where('group_member_id', $group->pivot->id ?? $group->pivot->group_member_id);
                                $totalPaid = $groupInstallments->sum('paid_amount');
                                $totalDue = $groupInstallments->sum('due_amount');

                                // 2. حالة اشتراك الطالب في الجروب
                                $pivotStatus = $group->pivot->status->value ?? $group->pivot->status;
                                $color = match($pivotStatus) {
                                    'active' => 'success',
                                    'left', 'completed' => 'danger',
                                    default => 'secondary'
                                };
                                $statusLabel = match($pivotStatus) {
                                    'active' => __('dashboard.students.show.status_active'),
                                    'left' => __('dashboard.students.show.status_left'),
                                    'completed' => __('dashboard.students.show.status_completed'),
                                    default => $pivotStatus
                                };

                                // 3. فلترة الخصومات في الذاكرة (بدون استعلامات داتابيز)
                                $joinedAt = $group->pivot->joined_at ?? $group->pivot->created_at;
                                
                                $courseDiscounts = $allCourseDiscounts->where('course_id', $group->course_id)->filter(function($cd) use ($joinedAt) {
                                    return (!$cd->valid_from || $cd->valid_from <= $joinedAt) && 
                                        (!$cd->valid_to || $cd->valid_to >= $joinedAt);
                                });

                                $groupDiscounts = $allGroupDiscounts->where('group_id', $group->id)->filter(function($gd) use ($joinedAt) {
                                    return (!$gd->valid_from || $gd->valid_from <= $joinedAt) && 
                                        (!$gd->valid_to || $gd->valid_to >= $joinedAt);
                                });
                                    
                                $totalDiscounts = $group->pivot->discount_amount; // خصم الطالب الشخصي
                            @endphp

                            <div class="accordion mb-3" id="accordion-group-{{ $group->id }}">
                                <div class="accordion-item">
                                    <!-- ── Header ────────────────────────────────────────── -->
                                    <h4 class="accordion-header" id="heading-{{ $group->id }}">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapse-{{ $group->id }}" aria-expanded="false">
                                            <div class="d-flex justify-content-between w-100 pe-3 align-items-center">
                                                <div class="d-flex align-items-center gap-2">
                                                    <!-- حالة الطالب -->
                                                    <span class="badge bg-{{ $color }}-lt text-{{ $color }}">{{ $statusLabel }}</span>
                                                    
                                                    <!-- اسم الجروب -->
                                                    <strong class="fs-4">{{ $group->name ?? $group->code }}</strong>
                                                    
                                                    <!-- حالة الجروب -->
                                                    <span class="badge bg-azure-lt text-azure">{{ $group->status->label() ?? $group->status }}</span>
                                                    
                                                    <!-- اسم الكورس (لو موجود) -->
                                                    @if($group->course)
                                                        <span class="text-muted">({{ $group->course->name ?? $group->course->slug }})</span>
                                                    @endif
                                                </div>
                                                
                                                <div class="text-end">
                                                    <span class="text-muted small me-2">{{ __('dashboard.students.show.net_cost') }}:</span>
                                                    <strong class="fs-4 text-primary">{{ number_format($group->pivot->total_cost, 2) }} <small>EGP</small></strong>
                                                </div>
                                            </div>
                                        </button>
                                    </h4>

                                    <!-- ── Body ──────────────────────────────────────────── -->
                                    <div id="collapse-{{ $group->id }}" class="accordion-collapse collapse" data-bs-parent="#tabs-groups">
                                        <div class="accordion-body">
                                            
                                            <!-- 1. تفاصيل الانضمام والانسحاب -->
                                            <div class="row mb-3 p-3 bg-light-lt rounded border">
                                                <div class="col-md-3">
                                                    <div class="text-muted small">{{ __('dashboard.students.show.join_date') }}</div>
                                                    <div class="fw-bold">
                                                        <x-icon name="calendar-plus" class="icon icon-sm text-primary me-1" />
                                                        {{ $group->pivot->joined_at ? \Carbon\Carbon::parse($group->pivot->joined_at)->format('Y-m-d') : ($group->pivot->created_at ? $group->pivot->created_at->format('Y-m-d') : '—') }}
                                                    </div>
                                                </div>
                                                
                                                <div class="col-md-3">
                                                    <div class="text-muted small">{{ __('dashboard.students.show.leave_date') }}</div>
                                                    <div class="fw-bold {{ $group->pivot->left_at ? 'text-danger' : 'text-muted' }}">
                                                        @if($group->pivot->left_at)
                                                            <x-icon name="calendar-minus" class="icon icon-sm me-1" />
                                                            {{ \Carbon\Carbon::parse($group->pivot->left_at)->format('Y-m-d') }}
                                                        @else
                                                            —
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="col-md-3">
                                                    <div class="text-muted small">{{ __('dashboard.students.show.added_by') }}</div>
                                                    <div class="fw-bold">
                                                        <span class="badge bg-purple-lt">{{ $student->creator?->name ?? __('dashboard.students.show.unknown') }}</span>
                                                    </div>
                                                </div>
                                                
                                                <div class="col-md-3">
                                                    <div class="text-muted small">{{ __('dashboard.students.show.subscription_status') }}</div>
                                                    <div class="fw-bold">
                                                        {{ $statusLabel }}
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- 2. تفاصيل الرسوم والخصومات -->
                                            @if($totalDiscounts > 0 || $courseDiscounts->isNotEmpty() || $groupDiscounts->isNotEmpty())
                                                <div class="card bg-warning-lt border-warning mb-3">
                                                    <div class="card-body p-3">
                                                        <div class="d-flex align-items-center mb-3">
                                                            <x-icon name="discount" class="icon text-warning me-2" />
                                                            <h4 class="mb-0 text-warning">{{ __('dashboard.students.show.applied_fees_and_discounts') }}</h4>
                                                        </div>
                                                        
                                                        <div class="row g-3">
                                                            <!-- العمود الأول: قائمة الخصومات -->
                                                            <div class="col-md-6">
                                                                <ul class="list-unstyled mb-0">
                                                                    @foreach($courseDiscounts as $cd)
                                                                        <li class="mb-2">
                                                                            <x-icon name="check" class="icon icon-sm text-success me-1" />
                                                                            <strong>{{ __('dashboard.students.show.course_discount_colon') }}</strong> {{ $cd->reason ?? __('dashboard.students.show.general_discount') }} 
                                                                            <span class="text-danger">({{ $cd->type === 'percentage' ? $cd->value . '%' : number_format($cd->value, 2) . ' EGP' }})</span>
                                                                        </li>
                                                                    @endforeach
                                                                    
                                                                    @foreach($groupDiscounts as $gd)
                                                                        <li class="mb-2">
                                                                            <x-icon name="check" class="icon icon-sm text-success me-1" />
                                                                            <strong>{{ __('dashboard.students.show.group_discount_colon') }}</strong> {{ $gd->reason ?? __('dashboard.students.show.group_discount') }} 
                                                                            <span class="text-danger">({{ $gd->type === 'percentage' ? $gd->value . '%' : number_format($gd->value, 2) . ' EGP' }})</span>
                                                                        </li>
                                                                    @endforeach
                                                                    
                                                                    @if($group->pivot->discount_amount > 0)
                                                                        <li class="mb-2">
                                                                            <x-icon name="user-check" class="icon icon-sm text-purple me-1" />
                                                                            <strong>{{ __('dashboard.students.show.admin_student_discount') }}</strong> 
                                                                            <span class="text-danger">({{ number_format($group->pivot->discount_amount, 2) }} EGP)</span>
                                                                        </li>
                                                                    @endif
                                                                </ul>
                                                            </div>

                                                            <!-- العمود التاني: الفاتورة -->
                                                            <div class="col-md-6 border-start-md ps-md-4">
                                                                <div class="d-flex justify-content-between mb-2">
                                                                    <span class="text-muted">{{ __('dashboard.students.show.base_course_price') }}</span>
                                                                    <span class="text-decoration-line-through text-muted">{{ number_format($group->course->default_price ?? $group->pivot->total_cost, 2) }} EGP</span>
                                                                </div>
                                                                
                                                                <div class="d-flex justify-content-between mb-2">
                                                                    <span class="text-muted">{{ __('dashboard.students.show.total_applied_discounts') }}</span>
                                                                    <span class="text-danger fw-bold">- {{ number_format(($group->course->default_price ?? $group->pivot->total_cost) - $group->pivot->total_cost, 2) }} EGP</span>
                                                                </div>
                                                                
                                                                <hr class="my-2">
                                                                
                                                                <div class="d-flex justify-content-between align-items-center">
                                                                    <span class="fw-bold fs-4">{{ __('dashboard.students.show.net_amount_due') }}</span>
                                                                    <span class="fw-bold text-success fs-2">{{ number_format($group->pivot->total_cost, 2) }} <small>EGP</small></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @else
                                                <div class="alert alert-light mb-3 py-2 text-muted">
                                                    <x-icon name="info-circle" class="icon me-1" />
                                                    {{ __('dashboard.students.show.no_discounts_applied') }} ({{ __('dashboard.students.show.cost') }}: {{ number_format($group->pivot->total_cost, 2) }} EGP)
                                                </div>
                                            @endif

                                            <!-- 3. المدفوع والمتبقي -->
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="text-success">{{ __('dashboard.students.show.paid') }}: {{ number_format($totalPaid, 2) }} EGP</span>
                                                <span class="text-danger">{{ __('dashboard.students.show.remaining') }}: {{ number_format($totalDue - $totalPaid, 2) }} EGP</span>
                                            </div>

                                            <!-- 4. جدول الأقساط -->
                                            <div class="table-responsive">
                                                <x-installments-table :installments="$groupInstallments" :show-student="false" />
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="empty">
                                <p class="empty-title">{{ __('dashboard.students.show.no_groups') }}</p>
                            </div>
                        @endforelse
                    </div>


                    <!-- ── Tab 3: Lectures ────────────────────────── -->
                    <div class="tab-pane" id="tabs-lectures">
                        @php
                            // تجميع كل المحاضرات من كل الجروبات وترتيبها من الأحدث
                            $allLectures = $student->allGroups->flatMap->lectures->sortByDesc('date');
                        @endphp
                        <div class="table-responsive">
                            <table class="table table-vcenter card-table table-striped">
                                <thead>
                                    <tr>
                                        <th>{{ __('dashboard.students.show.date') }}</th>
                                        <th>{{ __('dashboard.students.show.group') }}</th>
                                        <th>{{ __('dashboard.students.show.lecture_number') }}</th>
                                        <th>{{ __('dashboard.students.show.attendance') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($allLectures as $lecture)
                                        <tr>
                                            <td>{{ $lecture->date->format('Y-m-d') }}</td>
                                            <td>{{ $lecture->group?->name ?? $lecture->group?->code }}</td>
                                            <td>#{{ $lecture->lecture_number }}</td>
                                            <td>
                                                @php
                                                    $attendance = $lecture->attendances->first();
                                                @endphp
                                                @if($attendance && $attendance->status)
                                                    @php
                                                        $statusValue = $attendance->status->value ?? $attendance->status;
                                                        $badgeClass = match ($statusValue) {
                                                            'present' => 'bg-success-lt',
                                                            'absent' => 'bg-danger-lt',
                                                            'late' => 'bg-warning-lt',
                                                            'excused' => 'bg-info-lt',
                                                            default => 'bg-secondary-lt'
                                                        };
                                                    @endphp
                                                    <span class="badge {{ $badgeClass }}">
                                                        {{ ucfirst($statusValue) }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-3">
                                                {{ __('dashboard.students.show.no_lectures') }}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>


                    <!-- ── Tab 4: TimeLine ────────────────────────── -->
                    <div class="tab-pane" id="tab-timeline">
                        @include('dashboard.students.partials._timeline', ['timeline' => $timeline])
                    </div>

                </div>
            </div>
        </div>



    </div>


@include('dashboard.installments.partials._modals_and_scripts')

@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            /* ── Delete confirmation with SweetAlert2 ────────────────────── */
            const deleteForm = document.getElementById('delete-student-form');
            if (deleteForm && typeof Swal !== 'undefined') {
                deleteForm.addEventListener('submit', function (e) {
                    e.preventDefault();

                    Swal.fire({
                        title: "{{ __('dashboard.students.show.confirm_delete_title') }}",
                        text: "{{ __('dashboard.students.show.confirm_delete') }}",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: "{{ __('dashboard.students.show.yes_delete') }}",
                        cancelButtonText: "{{ __('dashboard.students.show.cancel') }}",
                        reverseButtons: true,
                    }).then((result) => {
                        if (result.isConfirmed) deleteForm.submit();
                    });
                });
            }


        });
    </script>
@endpush