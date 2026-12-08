<!-- resources/views/dashboard/groups/members/index.blade.php -->
@extends('layouts.app')

@section('page-title', __('dashboard.groups.members.group_members'))
@section('page-pretitle', $group->code . ' - ' . $group->course->getTranslation('title', app()->getLocale()))

@section('page-header')
    <!--  -->
@endsection

@section('page-actions')
    @can(\App\Enums\Permission::CREATE_GROUP_MEMBERS->value)
        <a href="{{ route('dashboard.groups.members.create', $group) }}" class="btn btn-primary">
            <x-icon name="user-plus" class="icon me-2" />
            {{ __('dashboard.groups.members.enroll_student') }}
        </a>
    @endcan
    <a href="{{ route('dashboard.groups.show', $group) }}" class="btn btn-ghost-secondary">
        <x-icon name="arrow-left" class="icon me-2" />
        {{ __('dashboard.groups.members.back_to_group') }}
    </a>
@endsection

@section('content')
    <div class="row row-deck row-cards">
        <!-- ════════════════════════════════════════════════════
                 Statistics Cards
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
                            <div class="avatar avatar-md bg-blue-lt text-blue">
                                <x-icon name="users" class="icon" />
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
                            <div class="avatar avatar-md bg-primary-lt text-primary">
                                <x-icon name="coin" class="icon" />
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
                            <div class="avatar avatar-md bg-green-lt text-green">
                                <x-icon name="cash" class="icon" />
                            </div>
                        </div>
                    </div>
                    <div class="mt-2">
                        @php
                            $collectionRate =
                                $stats['total_expected'] > 0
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
                            <div class="avatar avatar-md bg-red-lt text-red">
                                <x-icon name="alert-circle" class="icon" />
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

                <x-table-filter :action="route('dashboard.groups.members.index', $group)" search-name="search" :search-placeholder="__('dashboard.groups.members.search_placeholder')" :clear-route="route('dashboard.groups.members.index', $group)"
                    trans-prefix="dashboard.groups.members">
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

                    <div class="col-md-2">
                        <label class="form-label">{{ __('dashboard.groups.members.payment_method') }}</label>
                        <select name="payment_method" class="form-select">
                            <option value="">{{ __('dashboard.groups.members.all') }}</option>
                            <option value="full" {{ request('payment_method') === 'full' ? 'selected' : '' }}>
                                {{ __('dashboard.groups.members.full_payment') }}
                            </option>
                            <option value="installments"
                                {{ request('payment_method') === 'installments' ? 'selected' : '' }}>
                                {{ __('dashboard.groups.members.installments') }}
                            </option>
                        </select>
                    </div>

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

                <x-data-table id="members-table" :show-checkboxes="false" :has-rows="$members->isNotEmpty()" :empty-title="__('dashboard.groups.members.no_members_found')" :empty-colspan="9">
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
                        <x-icon name="users" class="icon icon-4x text-muted" />
                    </x-slot:emptyIcon>

                    <x-slot:emptyAction>
                        @can(\App\Enums\Permission::CREATE_GROUP_MEMBERS->value)
                            <a href="{{ route('dashboard.groups.members.create', $group) }}" class="btn btn-primary">
                                <x-icon name="user-plus" class="icon me-2" />
                                {{ __('dashboard.groups.members.enroll_first_student') }}
                            </a>
                        @endcan
                    </x-slot:emptyAction>

                    @foreach ($members as $member)
                        @php
                            // ✅ التعديل: استخدام payments (بدون أقواس) للجمع من الذاكرة المحملة مسبقاً
                            // هذا أسرع بـ 100 مرة ويمنع مشكلة N+1
                            $paidAmount = $member->payments->sum('amount');
                            $remainingAmount = max(0, $member->total_cost - $paidAmount);
                            $paymentPercentage =
                                $member->total_cost > 0 ? ($paidAmount / $member->total_cost) * 100 : 0;
                            $isFullyPaid = $remainingAmount <= 0;

                            // التحقق من التأخير (يظل كما هو لأنه يستخدم whereExists وهو فعال)
                            $hasOverdue = $member
                                ->installments()
                                ->where('status', '!=', 'paid')
                                ->where('due_date', '<', now())
                                ->exists();
                        @endphp
                        <tr data-status="{{ $member->status }}" data-paid="{{ $isFullyPaid ? 'yes' : 'no' }}"
                            data-has-balance="{{ $remainingAmount > 0 ? 'yes' : 'no' }}">

                            <!-- Student -->
                            <td>
                                <div class="d-flex py-1 align-items-center">
                                    <span class="avatar me-2 bg-secondary-lt text-secondary">
                                        <x-icon name="user" class="icon" />
                                    </span>
                                    <div class="flex-fill">
                                        <div class="font-weight-medium">
                                            @if ($member->student)
                                                @can(\App\Enums\Permission::VIEW_GROUP_MEMBERS->value)
                                                    <a href="{{ route('dashboard.students.show', $member->student->id) }}"
                                                        class="text-reset">
                                                        {{ $member->student->name }}
                                                    </a>
                                                @else
                                                    {{ $member->student->name }}
                                                @endcan
                                            @else
                                                <span class="text-muted">
                                                    <x-icon name="user-off" class="icon icon-sm me-1" />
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
                                        'left' => 'log-out',
                                        'completed' => 'trophy',
                                        'suspended' => 'pause',
                                        'pending' => 'clock',
                                    ];
                                    $statusValue = $member->status->value ?? $member->status;
                                    $statusColor = $statusColors[$statusValue] ?? 'secondary';
                                    $statusIcon = $statusIcons[$statusValue] ?? 'help-circle';
                                @endphp
                                <span class="badge bg-{{ $statusColor }}-lt text-{{ $statusColor }}">
                                    <x-icon name="{{ $statusIcon }}" class="icon icon-sm me-1" />
                                    {{ $member->status_label ?? ucfirst($statusValue) }}
                                </span>
                                @if ($hasOverdue)
                                    <div class="mt-1">
                                        <span class="badge bg-danger-lt text-danger"
                                            title="{{ __('dashboard.groups.members.has_overdue') }}">
                                            <x-icon name="alert-triangle" class="icon icon-sm me-1" />
                                            {{ __('dashboard.groups.members.overdue') }}
                                        </span>
                                    </div>
                                @endif
                            </td>

                            <!-- Payment Method -->
                            <td>
                                @if ($member->payment_method == 'full')
                                    <span class="badge bg-blue-lt text-blue">
                                        <x-icon name="credit-card" class="icon icon-sm me-1" />
                                        {{ __('dashboard.groups.members.full_payment') }}
                                    </span>
                                @else
                                    <span class="badge bg-purple-lt text-purple">
                                        <x-icon name="calendar-event" class="icon icon-sm me-1" />
                                        {{ __('dashboard.groups.members.installments') }}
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
                                @if ($member->discount_amount > 0)
                                    <div class="text-danger small">
                                        <x-icon name="discount" class="icon icon-sm me-1" />
                                        -{{ number_format($member->discount_amount, 0) }}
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
                                @if ($remainingAmount > 0)
                                    {{ number_format($remainingAmount, 0) }} EGP
                                @else
                                    <span class="text-success">
                                        <x-icon name="circle-check" class="icon icon-sm" />
                                        {{ __('dashboard.groups.members.paid') }}
                                    </span>
                                @endif
                            </td>

                            <!-- Joined At -->
                            <td>
                                <span class="text-muted">{{ $member->joined_at->format('Y-m-d') }}</span>
                            </td>

                            <!-- Last Payment -->
                            <td>
                                @if ($member->last_payment_at)
                                    <span class="text-muted">{{ $member->last_payment_at->diffForHumans() }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td>
                                @php
                                    $actions = [];

                                    // View action
                                    $actions[] = [
                                        'key' => 'view',
                                        'type' => 'link',
                                        'url' => route('dashboard.groups.members.show', [$group, $member]),
                                        'class' => 'btn btn-sm btn-icon btn-ghost-secondary',
                                        'title' => __('dashboard.groups.members.index.show_details'),
                                        'icon' => 'eye',
                                        'permission' => \App\Enums\Permission::VIEW_GROUP_MEMBERS->value,
                                    ];

                                    // Toggle Status action (suspend/activate)
                                    $statusValue = $member->status->value ?? $member->status;
                                    if ($statusValue === 'active') {
                                        $actions[] = [
                                            'key' => 'toggle',
                                            'type' => 'form',
                                            'url' => route('dashboard.groups.members.toggle-status', [$group, $member]),
                                            'method' => 'POST',
                                            'class' => 'btn btn-sm btn-icon btn-ghost-warning toggle-status',
                                            'title' => __('dashboard.groups.members.index.deactivate'),
                                            'icon' => 'lock',
                                            'permission' => \App\Enums\Permission::SUSPEND_GROUP_MEMBERS->value,
                                        ];
                                    } elseif ($statusValue === 'inactive' || $statusValue === 'suspended') {
                                        $actions[] = [
                                            'key' => 'toggle',
                                            'type' => 'form',
                                            'url' => route('dashboard.groups.members.toggle-status', [$group, $member]),
                                            'method' => 'POST',
                                            'class' => 'btn btn-sm btn-icon btn-ghost-success toggle-status',
                                            'title' => __('dashboard.groups.members.index.activate'),
                                            'icon' => 'unlock',
                                            'permission' => \App\Enums\Permission::REACTIVATE_GROUP_MEMBERS->value,
                                        ];
                                    }

                                    // Edit action (dropdown)
                                    $actions[] = [
                                        'key' => 'edit',
                                        'type' => 'link',
                                        'url' => route('dashboard.groups.members.edit', [$group, $member]),
                                        'class' => 'dropdown-item',
                                        'title' => __('dashboard.groups.members.index.edit'),
                                        'icon' => 'edit',
                                        'permission' => \App\Enums\Permission::EDIT_GROUP_MEMBERS->value,
                                        'dropdown' => true,
                                    ];

                                    // Create Invoice action (dropdown)
                                    $actions[] = [
                                        'key' => 'invoice',
                                        'type' => 'link',
                                        'url' => route('dashboard.invoices.create', ['group_member_id' => $member->id]),
                                        'class' => 'dropdown-item',
                                        'title' => __('dashboard.groups.members.create_invoice'),
                                        'icon' => 'file-invoice',
                                        'permission' => \App\Enums\Permission::EDIT_GROUP_MEMBERS->value,
                                        'dropdown' => true,
                                    ];

                                    // Add Payment action (dropdown)
                                    $actions[] = [
                                        'key' => 'payment',
                                        'type' => 'link',
                                        'url' => route('dashboard.payments.create', ['group_member_id' => $member->id]),
                                        'class' => 'dropdown-item',
                                        'title' => __('dashboard.groups.members.index.add_payment'),
                                        'icon' => 'cash',
                                        'permission' => \App\Enums\Permission::EDIT_GROUP_MEMBERS->value,
                                        'dropdown' => true,
                                    ];

                                    // Remove from Group action (dropdown)
                                    if ($statusValue === 'active') {
                                        $actions[] = [
                                            'key' => 'remove',
                                            'type' => 'form',
                                            'url' => route('dashboard.groups.members.destroy', [$group, $member]),
                                            'method' => 'DELETE',
                                            'class' => 'dropdown-item text-danger',
                                            'title' => __('dashboard.groups.members.index.remove_from_group'),
                                            'icon' => 'user-off',
                                            'permission' => \App\Enums\Permission::DELETE_GROUP_MEMBERS->value,
                                            'dropdown' => true,
                                            'has-divider' => true,
                                        ];
                                    }

                                    // ✅ فلتر حسب الصلاحيات
                                    $actions = array_filter($actions, function ($action) {
                                        return auth()->user()->can($action['permission']);
                                    });
                                    $actions = array_values($actions);

                                    // افصل الـ inline عن الـ dropdown
                                    $inlineActions = array_filter($actions, fn($a) => !($a['dropdown'] ?? false));
                                    $dropdownActions = array_filter($actions, fn($a) => $a['dropdown'] ?? false);
                                    $inlineActions = array_values($inlineActions);
                                    $dropdownActions = array_values($dropdownActions);
                                @endphp

                                <div class="btn-list flex-nowrap">

                                    @if (count($actions) === 0)
                                        <span class="text-muted">—</span>
                                    @endif

                                    <!-- ── Inline buttons ──────────────────────────── -->
                                    @foreach ($inlineActions as $action)
                                        @if ($action['type'] === 'link')
                                            <a href="{{ $action['url'] }}" class="{{ $action['class'] }}"
                                                title="{{ $action['title'] }}" aria-label="{{ $action['title'] }}">
                                                <x-icon :name="$action['icon']" class="icon" />
                                            </a>
                                        @elseif($action['type'] === 'form')
                                            <form action="{{ $action['url'] }}" method="POST" class="d-inline">
                                                @csrf
                                                @if ($action['method'] !== 'POST')
                                                    @method($action['method'])
                                                @endif
                                                <button type="submit" class="{{ $action['class'] }}"
                                                    title="{{ $action['title'] }}" aria-label="{{ $action['title'] }}">
                                                    <x-icon :name="$action['icon']" class="icon" />
                                                </button>
                                            </form>
                                        @endif
                                    @endforeach

                                    <!-- ── Dropdown ──────────────────────────── -->
                                    @if (count($dropdownActions) > 0)
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-icon btn-ghost-secondary dropdown-toggle"
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                <x-icon name="dots-vertical" class="icon" />
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                @foreach ($dropdownActions as $action)
                                                    @if (isset($action['has-divider']) && $action['has-divider'])
                                                        <div class="dropdown-divider"></div>
                                                    @endif

                                                    @if ($action['type'] === 'link')
                                                        <a class="{{ $action['class'] }}" href="{{ $action['url'] }}">
                                                            <x-icon :name="$action['icon']" class="icon me-2" />
                                                            {{ $action['title'] }}
                                                        </a>
                                                    @elseif($action['type'] === 'form')
                                                        <form action="{{ $action['url'] }}" method="POST"
                                                            class="d-block remove-member-form">
                                                            @csrf
                                                            @if ($action['method'] !== 'POST')
                                                                @method($action['method'])
                                                            @endif
                                                            <button type="submit" class="{{ $action['class'] }}">
                                                                <x-icon :name="$action['icon']" class="icon me-2" />
                                                                {{ $action['title'] }}
                                                            </button>
                                                        </form>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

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

        document.addEventListener('DOMContentLoaded', function() {
            filterMembers('all');

            // تأكيد إزالة الطالب
            document.querySelectorAll('.remove-member-form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    Swal.fire({
                        title: '{{ __('dashboard.groups.members.index.remove_confirm_title') ?? 'إزالة الطالب؟' }}',
                        text: '{{ __('dashboard.groups.members.index.remove_confirm_text') ?? 'هل أنت متأكد من إزالة هذا الطالب من المجموعة؟' }}',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: '{{ __('dashboard.groups.members.index.yes_remove') ?? 'نعم، إزالة' }}',
                        cancelButtonText: '{{ __('dashboard.groups.members.cancel') ?? 'إلغاء' }}',
                        reverseButtons: true,
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
@endpush
