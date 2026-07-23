
{{-- resources/views/dashboard/groups/members/index.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.groups.members.group_members'))
@section('page-pretitle', $group->code . ' - ' . $group->course->getTranslation('title', app()->getLocale()))

@section('page-header')
    <!--  -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.groups.members.create', $group) }}" class="btn btn-primary">
        <i class="ti ti-user-plus me-2"></i>{{ __('dashboard.groups.members.enroll_student') }}
    </a>
    <a href="{{ route('dashboard.groups.show', $group) }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.groups.members.back_to_group') }}
    </a>
@endsection

@section('content')
    <div class="row row-deck row-cards">
        <!-- ════════════════════════════════════════════════════
             Statistics Cards (بدون تعديل)
        ════════════════════════════════════════════════════ -->
        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="text-truncate">{{ __('dashboard.groups.members.total_members') }}</div>
                            <div class="h1 mb-0">{{ $members->total() }}</div>
                        </div>
                        <div class="ms-3">
                            <div class="avatar avatar-md bg-blue-lt">
                                <i class="ti ti-users"></i>
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 text-muted small">
                        {{ __('dashboard.groups.members.capacity') }}:
                        {{ $group->activeMembers()->count() }}/{{ $group->capacity }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="text-truncate">{{ __('dashboard.groups.members.total_expected') }}</div>
                            <div class="h1 mb-0">{{ number_format($stats['total_expected'], 0) }} EGP</div>
                        </div>
                        <div class="ms-3">
                            <div class="avatar avatar-md bg-primary-lt">
                                <i class="ti ti-coin"></i>
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 text-muted small">
                        {{ __('dashboard.groups.members.total_cost_all_members') }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="text-truncate">{{ __('dashboard.groups.members.total_paid') }}</div>
                            <div class="h1 mb-0 text-success">{{ number_format($stats['total_paid'], 0) }} EGP</div>
                        </div>
                        <div class="ms-3">
                            <div class="avatar avatar-md bg-green-lt">
                                <i class="ti ti-cash"></i>
                            </div>
                        </div>
                    </div>
                    <div class="mt-2">
                        @php
                            $collectionRate = $stats['total_expected'] > 0
                                ? ($stats['total_paid'] / $stats['total_expected']) * 100
                                : 0;
                        @endphp
                        <div class="progress progress-sm">
                            <div class="progress-bar bg-success" style="width: {{ $collectionRate }}%"></div>
                        </div>
                        <small class="text-muted">{{ number_format($collectionRate, 1) }}%
                            {{ __('dashboard.groups.members.collected') }}</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="text-truncate">{{ __('dashboard.groups.members.total_remaining') }}</div>
                            <div class="h1 mb-0 text-danger">{{ number_format($stats['total_remaining'], 0) }} EGP</div>
                        </div>
                        <div class="ms-3">
                            <div class="avatar avatar-md bg-red-lt">
                                <i class="ti ti-alert-circle"></i>
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 text-muted small">
                        {{ __('dashboard.groups.members.overdue_amount') }}:
                        <span class="text-danger fw-bold">{{ number_format($stats['overdue_amount'], 0) }} EGP</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ════════════════════════════════════════════════════
             Members Table
        ════════════════════════════════════════════════════ -->
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.groups.members.members_list') }}</h3>
                    <div class="card-actions">
                        <div class="btn-group">
                            <button type="button" class="btn btn-sm btn-primary" id="filter-all"
                                onclick="filterMembers('all')">
                                {{ __('dashboard.groups.members.all') }} ({{ $members->total() }})
                            </button>
                            <button type="button" class="btn btn-sm" id="filter-active" onclick="filterMembers('active')">
                                {{ __('dashboard.groups.members.active') }}
                            </button>
                            <button type="button" class="btn btn-sm" id="filter-paid" onclick="filterMembers('paid')">
                                {{ __('dashboard.groups.members.fully_paid') }}
                            </button>
                            <button type="button" class="btn btn-sm" id="filter-unpaid" onclick="filterMembers('unpaid')">
                                {{ __('dashboard.groups.members.has_balance') }}
                            </button>
                        </div>
                    </div>
                </div>

                {{-- ═══════ استبدلنا الـ form اليدوي بالـ x-table-filter ═══════ --}}
                <x-table-filter :action="route('dashboard.groups.members.index', $group)" search-name="search"
                    :search-placeholder="__('dashboard.groups.members.search_placeholder')"
                    :clear-route="route('dashboard.groups.members.index', $group)" trans-prefix="dashboard.groups.members">
                    {{-- Status --}}
                    <div class="col-md-2">
                        <label class="form-label">{{ __('dashboard.groups.members.status') }}</label>
                        <select name="status" class="form-select">
                            <option value="all">{{ __('dashboard.groups.members.all') }}</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>
                                {{ __('dashboard.groups.members.active') }}
                            </option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>
                                {{ __('dashboard.groups.members.inactive') }}
                            </option>
                            <option value="left" {{ request('status') === 'left' ? 'selected' : '' }}>
                                {{ __('dashboard.groups.members.left') }}
                            </option>
                        </select>
                    </div>

                    {{-- Payment Method --}}
                    <div class="col-md-2">
                        <label class="form-label">{{ __('dashboard.groups.members.payment_method') }}</label>
                        <select name="payment_method" class="form-select">
                            <option value="">{{ __('dashboard.groups.members.all') }}</option>
                            <option value="full" {{ request('payment_method') === 'full' ? 'selected' : '' }}>
                                {{ __('dashboard.groups.members.full_payment') }}
                            </option>
                            <option value="installments" {{ request('payment_method') === 'installments' ? 'selected' : '' }}>
                                {{ __('dashboard.groups.members.installments') }}
                            </option>
                        </select>
                    </div>

                    {{-- Payment Status --}}
                    <div class="col-md-2">
                        <label class="form-label">{{ __('dashboard.groups.members.payment_status') }}</label>
                        <select name="payment_status" class="form-select">
                            <option value="">{{ __('dashboard.groups.members.all') }}</option>
                            <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>
                                {{ __('dashboard.groups.members.fully_paid') }}
                            </option>
                            <option value="partial" {{ request('payment_status') === 'partial' ? 'selected' : '' }}>
                                {{ __('dashboard.groups.members.partially_paid') }}
                            </option>
                            <option value="unpaid" {{ request('payment_status') === 'unpaid' ? 'selected' : '' }}>
                                {{ __('dashboard.groups.members.unpaid') }}
                            </option>
                        </select>
                    </div>

                    {{-- Overdue --}}
                    <div class="col-md-2">
                        <label class="form-label">{{ __('dashboard.groups.members.overdue_status') }}</label>
                        <select name="has_overdue" class="form-select">
                            <option value="">{{ __('dashboard.groups.members.all') }}</option>
                            <option value="1" {{ request('has_overdue') === '1' ? 'selected' : '' }}>
                                {{ __('dashboard.groups.members.has_overdue_only') }}
                            </option>
                        </select>
                    </div>
                </x-table-filter>

                <x-data-table id="members-table" :show-checkboxes="false" :has-rows="$members->isNotEmpty()"
                    :empty-title="__('dashboard.groups.members.no_members_found')" :empty-colspan="9">
                    <x-slot:header>
                        <th>{{ __('dashboard.groups.members.student') }}</th>
                        <th>{{ __('dashboard.groups.members.status') }}</th>
                        <th>{{ __('dashboard.groups.members.payment_method') }}</th>
                        <th>{{ __('dashboard.groups.members.total_cost') }}</th>
                        <th>{{ __('dashboard.groups.members.paid') }}</th>
                        <th>{{ __('dashboard.groups.members.remaining') }}</th>
                        <th>{{ __('dashboard.groups.members.joined_at') }}</th>
                        <th>{{ __('dashboard.groups.members.last_payment') }}</th>
                        <th class="w-1">{{ __('dashboard.groups.members.actions') }}</th>
                    </x-slot:header>

                    <x-slot:emptyIcon>
                        <i class="ti ti-users display-4 text-muted"></i>
                    </x-slot:emptyIcon>

                    <x-slot:emptyAction>
                        <a href="{{ route('dashboard.groups.members.create', $group) }}" class="btn btn-primary">
                            <i class="ti ti-user-plus me-2"></i>{{ __('dashboard.groups.members.enroll_first_student') }}
                        </a>
                    </x-slot:emptyAction>

                    @foreach($members as $member)
                        @php
                            $paidAmount = $member->total_paid ?? $member->payments()->sum('amount');
                            $remainingAmount = max(0, $member->total_cost - $paidAmount);
                            $paymentPercentage = $member->total_cost > 0
                                ? ($paidAmount / $member->total_cost) * 100
                                : 0;
                            $isFullyPaid = $remainingAmount <= 0;
                            $hasOverdue = $member->installments()
                                ->where('status', '!=', 'paid')
                                ->where('due_date', '<', now())
                                ->exists();
                        @endphp
                        <tr data-status="{{ $member->status }}" data-paid="{{ $isFullyPaid ? 'yes' : 'no' }}"
                            data-has-balance="{{ $remainingAmount > 0 ? 'yes' : 'no' }}">

                            <!-- Student -->
                            <td>
                                <div class="d-flex py-1 align-items-center">
                                    <span class="avatar me-2"
                                        style="background-image: url({{ asset('defaults/images/student-placeholder.jpeg') }})"></span>
                                    <div class="flex-fill">
                                        <div class="font-weight-medium">
                                            {{-- @dd($member->student->id)  
                                            <a href="{{ route('dashboard.students.show', $member->student->id) }}"
                                                class="text-reset">
                                                {{ $member->student->name ?? '-' }}
                                            </a> --}}
                                            @if($member->student)
                                                <a href="{{ route('dashboard.students.show', $member->student->id) }}" class="text-reset">
                                                    {{ $member->student->name }}
                                                </a>
                                            @else
                                                <span class="text-muted">
                                                    <i class="ti ti-user-off me-1"></i>
                                                    {{ __('dashboard.groups.members.index.student_deleted') ?? 'Student deleted' }}
                                                </span>
                                            @endif
                                        </div>
                                        <div class="text-muted small">{{ $member->student->phone ?? '' }}</div>
                                    </div>
                                </div>
                            </td>
                            <!-- Status -->
                            <td>
                                @php
                                    $statusColors = [
                                        'active' => 'success',
                                        'left' => 'secondary',
                                        'completed' => 'info',
                                        'suspended' => 'warning',
                                        'pending' => 'primary',
                                    ];
                                    $statusIcons = [
                                        'active' => 'circle-check',
                                        'left' => 'exit',
                                        'completed' => 'award',
                                        'suspended' => 'pause',
                                        'pending' => 'clock',
                                    ];
                                    $statusValue = $member->status->value ?? $member->status;
                                    $statusColor = $statusColors[$statusValue] ?? 'secondary';
                                    $statusIcon = $statusIcons[$statusValue] ?? 'help-circle';
                                @endphp
                                <span class="badge bg-{{ $statusColor }}-lt text-{{ $statusColor }}">
                                    <i class="ti ti-{{ $statusIcon }} me-1"></i>
                                    {{ $member->status_label ?? ucfirst($statusValue) }}
                                </span>
                                @if($hasOverdue)
                                    <div class="mt-1">
                                        <span class="badge bg-danger-lt text-danger"
                                            title="{{ __('dashboard.groups.members.has_overdue') }}">
                                            <i class="ti ti-alert-triangle me-1"></i>{{ __('dashboard.groups.members.overdue') }}
                                        </span>
                                    </div>
                                @endif
                            </td>

                            <!-- Payment Method -->
                            <td>
                                @if($member->payment_method == 'full')
                                    <span class="badge bg-blue-lt">
                                        <i class="ti ti-credit-card me-1"></i>{{ __('dashboard.groups.members.full_payment') }}
                                    </span>
                                @else
                                    <span class="badge bg-purple-lt">
                                        <i class="ti ti-calendar-time me-1"></i>{{ __('dashboard.groups.members.installments') }}
                                    </span>
                                    <div class="text-muted small mt-1">
                                        {{ $member->installments()->count() }}
                                        {{ __('dashboard.groups.members.installments_count_short') }}
                                    </div>
                                @endif
                            </td>

                            <!-- Total Cost -->
                            <td class="fw-bold">
                                {{ number_format($member->total_cost, 0) }} EGP
                                @if($member->discount_amount > 0)
                                    <div class="text-danger small">
                                        <i class="ti ti-discount-2 me-1"></i>-{{ number_format($member->discount_amount, 0) }}
                                    </div>
                                @endif
                            </td>

                            <!-- Paid -->
                            <td class="text-success fw-bold">
                                {{ number_format($paidAmount, 0) }} EGP
                                <div class="progress progress-sm mt-1" style="width: 80px;">
                                    <div class="progress-bar bg-success" style="width: {{ $paymentPercentage }}%"></div>
                                </div>
                                <small class="text-muted">{{ number_format($paymentPercentage, 0) }}%</small>
                            </td>

                            <!-- Remaining -->
                            <td class="text-danger fw-bold">
                                @if($remainingAmount > 0)
                                    {{ number_format($remainingAmount, 0) }} EGP
                                @else
                                    <span class="text-success">
                                        <i class="ti ti-circle-check"></i> {{ __('dashboard.groups.members.paid') }}
                                    </span>
                                @endif
                            </td>

                            <!-- Joined At -->
                            <td>
                                <span class="text-muted">{{ $member->joined_at->format('Y-m-d') }}</span>
                            </td>

                            <!-- Last Payment -->
                            <td>
                                @if($member->last_payment_at)
                                    <span class="text-muted">{{ $member->last_payment_at->diffForHumans() }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            <!-- Actions -->
                            {{-- <td>
                                <div class="btn-list flex-nowrap">
                                    <a href="{{ route('dashboard.groups.members.show', [$group, $member]) }}"
                                        class="btn btn-sm btn-icon btn-ghost-secondary"
                                        title="{{ __('dashboard.groups.members.show_details') }}">
                                        <i class="ti ti-eye"></i>
                                    </a>

                                    <a href="{{ route('dashboard.groups.members.edit', [$group, $member]) }}"
                                        class="btn btn-sm btn-icon btn-ghost-primary"
                                        title="{{ __('dashboard.groups.members.edit') }}">
                                        <i class="ti ti-edit"></i>
                                    </a>

                                    <a href="{{ route('dashboard.invoices.create', ['group_member_id' => $member->id]) }}"
                                        class="btn btn-sm btn-icon btn-ghost-primary"
                                        title="{{ __('dashboard.groups.members.create_invoice') }}">
                                        <i class="ti ti-receipt"></i>
                                    </a>

                                    @if($member->status == 'active')
                                        <form action="{{ route('dashboard.groups.members.toggle-status', [$group, $member]) }}"
                                            method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-icon btn-ghost-warning"
                                                title="{{ __('dashboard.groups.members.toggle_status') }}">
                                                <i class="ti ti-toggle-left"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td> --}}


                            <!-- Actions -->
                            <td>
                                <div class="btn-list flex-nowrap">

                                    {{-- زر عرض التفاصيل --}}
                                    {{-- @can(App\Enums\Permission::VIEW_GROUP_MEMBER_DETAILS->value) --}}
                                        <a href="{{ route('dashboard.groups.members.show', [$group, $member]) }}"
                                            class="btn btn-sm btn-icon btn-primary"
                                            title="{{ __('dashboard.groups.members.index.show_details') }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                                <path
                                                    d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                            </svg>
                                        </a>
                                    {{-- @endcan --}}

                                    {{-- زر تغيير الحالة (تفعيل/إلغاء تفعيل) --}}
                                    {{-- @can(App\Enums\Permission::EDIT_GROUP_MEMBERS->value) --}}
                                        <form action="{{ route('dashboard.groups.members.toggle-status', [$group, $member]) }}"
                                            method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit"
                                                class="btn btn-sm btn-icon btn-{{ $member->status == 'active' ? 'warning' : 'success' }} toggle-status"
                                                title="{{ $member->status == 'active' ? __('dashboard.groups.members.deactivate') : __('dashboard.groups.members.activate') }}">
                                                @if($member->status == 'active')
                                                    {{-- أيقونة القفل (Lock) --}}
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                        stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path
                                                            d="M6 19a2 2 0 0 1 -2 -2v-4a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v4a2 2 0 0 1 -2 2" />
                                                        <path d="M9 13v-7a3 3 0 0 1 6 0v7" />
                                                    </svg>
                                                @else
                                                    {{-- أيقونة الفتح (Unlock) --}}
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                        stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path
                                                            d="M5 13a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v4a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-4z" />
                                                        <path d="M11 16a1 1 0 1 0 2 0a1 1 0 0 0 -2 0" />
                                                        <path d="M8 11v-5a4 4 0 0 1 8 0" />
                                                    </svg>
                                                @endif
                                            </button>
                                        </form>
                                    {{-- @endcan --}}

                                    {{-- القائمة المنسدلة للإجراءات الأخرى --}}
                                    <div class="dropdown">
                                        <button class="btn btn-outline-secondary btn-sm dropdown-toggle"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                                <path d="M12 19m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                                <path d="M12 5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                            </svg>
                                        </button>
                                        <div class="dropdown-menu">

                                            {{-- زر التعديل --}}
                                            {{-- @can(App\Enums\Permission::EDIT_GROUP_MEMBERS->value) --}}
                                                <a class="dropdown-item"
                                                    href="{{ route('dashboard.groups.members.edit', [$group, $member]) }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24"
                                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                        stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                                        <path
                                                            d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                                        <path d="M16 5l3 3" />
                                                    </svg>
                                                    {{ __('dashboard.groups.members.index.edit') }}
                                                </a>
                                            {{-- @endcan --}}

                                            {{-- زر إنشاء فاتورة --}}
                                            {{-- @can(App\Enums\Permission::MANAGE_INVOICES->value) --}}
                                                <a class="dropdown-item"
                                                    href="{{ route('dashboard.invoices.create', ['group_member_id' => $member->id]) }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24"
                                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                        stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path
                                                            d="M5 21l1.5 -1.5l1.5 1.5l1.5 -1.5l1.5 1.5l1.5 -1.5l1.5 1.5l1.5 -1.5l1.5 1.5v-16l-1.5 1.5l-1.5 -1.5l-1.5 1.5l-1.5 -1.5l-1.5 1.5l-1.5 -1.5l-1.5 1.5l-1.5 -1.5v16z" />
                                                        <path d="M9 7h6" />
                                                        <path d="M9 11h6" />
                                                        <path d="M9 15h4" />
                                                    </svg>
                                                    {{ __('dashboard.groups.members.create_invoice') }}
                                                </a>
                                            {{-- @endcan --}}

                                        </div>
                                    </div>

                                </div>
                            </td>

                        </tr>
                    @endforeach
                </x-data-table>

                <x-pagination :paginator="$members" />
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        // Filter members
        function filterMembers(filter) {
            const rows = document.querySelectorAll('tbody tr[data-status]');

            document.querySelectorAll('#filter-all, #filter-active, #filter-paid, #filter-unpaid').forEach(btn => {
                btn.classList.remove('btn-primary');
                btn.classList.add('btn-outline-secondary');
            });

            const activeBtn = document.getElementById('filter-' + filter);
            if (activeBtn) {
                activeBtn.classList.remove('btn-outline-secondary');
                activeBtn.classList.add('btn-primary');
            }

            rows.forEach(row => {
                let show = false;

                switch (filter) {
                    case 'all':
                        show = true;
                        break;
                    case 'active':
                        show = row.dataset.status === 'active';
                        break;
                    case 'paid':
                        show = row.dataset.paid === 'yes';
                        break;
                    case 'unpaid':
                        show = row.dataset.hasBalance === 'yes';
                        break;
                }

                row.style.display = show ? '' : 'none';
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            filterMembers('all');
        });
    </script>
@endpush