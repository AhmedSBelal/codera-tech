<!-- resources/views/dashboard/students/index.blade.php -->
@extends('layouts.app')

@push('css')
    <style>
        /* --- Custom Styles for a Better UX --- */
        .page-actions .btn-primary {
            background-color: #4f46e5;
            border-color: #4f46e5;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            transition: background-color 0.2s, border-color 0.2s;
        }

        .page-actions .btn-primary:hover {
            background-color: #4338ca;
            border-color: #4338ca;
            color: white;
        }

        /* Status toggle badge — clickable but looks like a badge */
        .status-toggle-form {
            display: inline;
        }

        .status-toggle-btn {
            background: none;
            border: none;
            padding: 0;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: .25rem;
            transition: opacity .15s;
        }

        .status-toggle-btn:hover {
            opacity: .8;
        }

        .status-toggle-btn:focus {
            outline: none;
            box-shadow: none;
        }
    </style>
@endpush

@section('page-title', __('dashboard.students.index.page_title'))
@section('page-pretitle', __('dashboard.students.index.page_pretitle'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    @can(\App\Enums\Permission::CREATE_STUDENTS->value)
        <div class="page-actions">
            <a href="{{ route('dashboard.students.create') }}" class="btn-primary">
                <x-icon name="plus" class="me-2" />
                {{ __('dashboard.students.index.add_student') }}
            </a>
        </div>
    @endcan
@endsection

@section('content')

    {{-- ════════════════════════════════════════════════════
    FINANCIAL STATS CARDS
    ════════════════════════════════════════════════════ ══ --}}
    <div class="row row-cards mb-3">
        {{-- Total Students --}}
        <div class="col-sm-6 col-lg-3">
            <div class="card card-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-primary text-white avatar">
                                <x-icon name="users" />
                            </span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium">{{ $stats['total'] }}</div>
                            <div class="text-muted">{{ __('dashboard.students.index.total_students') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Active Students --}}
        <div class="col-sm-6 col-lg-3">
            <div class="card card-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-success text-white avatar">
                                <x-icon name="circle-check" />
                            </span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium">{{ $stats['active'] }}</div>
                            <div class="text-muted">{{ __('dashboard.students.index.active_students') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Students with Balance --}}
        <div class="col-sm-6 col-lg-3">
            <div class="card card-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-info text-white avatar">
                                <x-icon name="currency-dollar" />
                            </span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium">{{ $stats['with_balance'] }}</div>
                            <div class="text-muted">{{ __('dashboard.students.index.students_with_balance') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Balance --}}
        <div class="col-sm-6 col-lg-3">
            <div class="card card-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-azure text-white avatar">
                                <x-icon name="credit-card" />
                            </span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium">{{ number_format($stats['total_balance'], 2) }}
                                <small>EGP</small>
                            </div>
                            <div class="text-muted">{{ __('dashboard.students.index.total_balance') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row row-deck row-cards">
        <div class="col-12">
            <div class="card">

                <!-- Filters -->
                <x-table-filter :action="route('dashboard.students.index')"
                    :search-placeholder="__('dashboard.students.index.search_students')">
                    <div class="col-md-2">
                        <label for="status" class="form-label">{{ __('dashboard.students.index.status') }}</label>
                        <select name="status" class="form-select">
                            <option value="">{{ __('dashboard.students.index.all_status') }}</option>
                            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>
                                {{ __('dashboard.students.index.active') }}
                            </option>
                            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>
                                {{ __('dashboard.students.index.inactive') }}
                            </option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="balance_filter" class="form-label">{{ __('dashboard.students.index.balance') }}</label>
                        <select name="balance_filter" class="form-select">
                            <option value="">{{ __('dashboard.students.index.all_balances') }}</option>
                            <option value="positive" {{ request('balance_filter') === 'positive' ? 'selected' : '' }}>
                                {{ __('dashboard.students.index.with_balance') }}
                            </option>
                            <option value="negative" {{ request('balance_filter') === 'negative' ? 'selected' : '' }}>
                                {{ __('dashboard.students.index.negative_balance') }}
                            </option>
                            <option value="zero" {{ request('balance_filter') === 'zero' ? 'selected' : '' }}>
                                {{ __('dashboard.students.index.zero_balance') }}
                            </option>
                            <option value="no_account" {{ request('balance_filter') === 'no_account' ? 'selected' : '' }}>
                                {{ __('dashboard.students.index.no_account') }}
                            </option>
                        </select>
                    </div>
                </x-table-filter>

                <!-- ════════════════════════════════════════════════════
                                 DATA TABLE
                                 · id              → used by JS to target this table
                                 · show-checkboxes → false (no bulk actions needed)
                                 · has-rows        → false triggers the empty state
                                 · empty-colspan   → must equal total column count (8)
                            ════════════════════════════════════════════════════ -->
                <x-data-table id="students-table" :show-checkboxes="false" :has-rows="$students->isNotEmpty()"
                    :empty-title="__('dashboard.students.index.no_students_found')"
                    :empty-subtitle="__('dashboard.students.index.try_adjusting_search')" :empty-colspan="9">
                    <!-- ── Header ──────────────────────────────────── -->
                    <x-slot:header>
                        <th>{{ __('dashboard.students.index.id') }}</th>
                        <th>{{ __('dashboard.students.index.name') }}</th>
                        <th>{{ __('dashboard.students.index.email') }}</th>
                        <th>{{ __('dashboard.students.index.phone') }}</th>
                        <th>{{ __('dashboard.students.index.branches') }}</th>
                        <th class="text-end">
                            <a href="{{ route('dashboard.students.index', array_merge(request()->query(), ['sort_by' => 'balance', 'order' => request('order') === 'asc' ? 'desc' : 'asc'])) }}"
                                class="text-decoration-none text-reset">
                                {{ __('dashboard.students.index.balance') }}
                                @if(request('sort_by') === 'balance')
                                    <span class="ms-1">{{ request('order') === 'asc' ? '↑' : '↓' }}</span>
                                @endif
                            </a>
                        </th>
                        <th>{{ __('dashboard.students.index.status') }}</th>
                        <th>{{ __('dashboard.students.index.created_at') }}</th>
                        <th class="w-1">{{ __('dashboard.students.index.actions') }}</th>
                    </x-slot:header>

                    <!-- ── Empty-state icon ────────────────────────── -->
                    <x-slot:emptyIcon>
                        {{-- تأكد من إضافة 'archive' في ملف icon.blade.php --}}
                        <x-icon name="archive" class="icon-4x text-muted" />
                    </x-slot:emptyIcon>

                    <!-- ── Empty-state action ──────────────────────── -->
                    <x-slot:emptyAction>
                        @can(\App\Enums\Permission::CREATE_STUDENTS->value)
                            <a href="{{ route('dashboard.students.create') }}" class="btn btn-primary">
                                <x-icon name="plus" class="me-2" />
                                {{ __('dashboard.students.index.add_first_student') }}
                            </a>
                        @endcan
                    </x-slot:emptyAction>

                    <!-- ── Rows ────────────────────────────────────── -->
                    @foreach($students as $student)
                        <tr>
                            <!-- ID -->
                            <td>
                                <span class="text-secondary">#{{ $student->id }}</span>
                            </td>

                            <!-- Name (with avatar) -->
                            <td>
                                <div class="d-flex py-1 align-items-center">
                                    <span class="avatar me-2"
                                        style="background-image: url(https://ui-avatars.com/api/?name={{ urlencode($student->name) }}&background=random&color=fff)">
                                        {{ mb_substr($student->name, 0, 2) }}
                                    </span>
                                    <div class="flex-fill">
                                        <a href="{{ route('dashboard.students.show', $student) }}"
                                            class="text-reset text-decoration-none">
                                            <div class="font-weight-medium">{{ $student->name }}</div>
                                        </a>
                                    </div>
                                </div>
                            </td>

                            <!-- Email -->
                            <td>
                                @if($student->email)
                                    <div class="text-secondary">
                                        <a href="mailto:{{ $student->email }}" class="text-reset">{{ $student->email }}</a>
                                    </div>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>

                            <!-- Phone -->
                            <td>
                                @if($student->phone)
                                    <div class="text-secondary">
                                        <x-icon name="phone" class="icon-sm me-1" />
                                        {{ $student->phone }}
                                    </div>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>



                            <!-- Branches -->
                            <td>
                                @if($student->branches->count() > 0)
                                    {{-- استبدلنا flex-wrap بـ flex-column واضفنا align-items-start --}}
                                    <div class="d-flex flex-column gap-1 align-items-start">
                                        @foreach($student->branches->take(2) as $branch)
                                            <span class="badge bg-blue-lt">{{ $branch->name }}</span>
                                        @endforeach
                                        @if($student->branches->count() > 2)
                                            <span class="badge bg-secondary-lt">+{{ $student->branches->count() - 2 }}</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-muted">{{ __('dashboard.students.index.no_branches') }}</span>
                                @endif
                            </td>

                            <!-- Balance -->
                            <td class="text-end">
                                @php
                                    $balance = $student->balance;
                                    $balanceClass = match (true) {
                                        $balance > 0 => 'text-success',
                                        $balance < 0 => 'text-danger',
                                        default => 'text-muted',
                                    };
                                @endphp

                                <div class="d-flex flex-column align-items-end gap-1">
                                    @if(!$student->account)
                                        <span class="badge bg-secondary-lt">
                                            {{ __('dashboard.students.index.no_account') }}
                                        </span>
                                    @elseif($balance >= 0)
                                        <span class="badge bg-success-lt">
                                            {{ __('dashboard.students.index.has_balance') }}
                                        </span>
                                    @endif

                                    <div>
                                        <span class="font-weight-medium {{ $balanceClass }}">
                                            {{ number_format($balance, 2) }}
                                        </span>
                                        <span class="text-muted small">EGP</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Status (soft badge + clickable toggle) -->
                            <td>
                                @can(\App\Enums\Permission::TOGGLE_STUDENT_STATUS->value)
                                    <form action="{{ route('dashboard.students.toggle-status', $student) }}" method="POST"
                                        class="status-toggle-form">
                                        @csrf
                                        <button type="submit" class="status-toggle-btn"
                                            title="{{ $student->is_active ? __('dashboard.students.index.click_to_deactivate') : __('dashboard.students.index.click_to_activate') }}"
                                            data-bs-toggle="tooltip">
                                            @if($student->is_active)
                                                <span class="badge badge-sm bg-green-lt">
                                                    <x-icon name="check" class="icon-sm me-1" />
                                                    {{ __('dashboard.students.index.active') }}
                                                </span>
                                            @else
                                                <span class="badge badge-sm bg-red-lt">
                                                    <x-icon name="x" class="icon-sm me-1" />
                                                    {{ __('dashboard.students.index.inactive') }}
                                                </span>
                                            @endif
                                        </button>
                                    </form>
                                @else
                                    @if($student->is_active)
                                        <span class="badge badge-sm bg-green-lt">
                                            <x-icon name="check" class="icon-sm me-1" />
                                            {{ __('dashboard.students.index.active') }}
                                        </span>
                                    @else
                                        <span class="badge badge-sm bg-red-lt">
                                            <x-icon name="x" class="icon-sm me-1" />
                                            {{ __('dashboard.students.index.inactive') }}
                                        </span>
                                    @endif
                                @endcan
                            </td>

                            <!-- Created -->
                            <td>
                                <div class="text-secondary">{{ $student->created_at->format('M d, Y') }}</div>
                            </td>

                            <!-- Actions -->
                            <td>
                                @php
                                    $rowActions = [];
                                    $perms = [
                                        'view' => \App\Enums\Permission::VIEW_STUDENTS->value,
                                        'deposit' => \App\Enums\Permission::DEPOSIT_STUDENT_BALANCE->value,
                                        'edit' => \App\Enums\Permission::EDIT_STUDENTS->value,
                                        'delete' => \App\Enums\Permission::DELETE_STUDENTS->value,
                                    ];

                                    if (auth()->user()->can($perms['view'])) {
                                        $rowActions[] = [
                                            'type' => 'link',
                                            'url' => route('dashboard.students.show', $student),
                                            'label' => __('dashboard.students.index.view'),
                                            'icon' => 'eye',
                                            'class' => 'btn-primary',
                                        ];
                                    }

                                    if (auth()->user()->can($perms['deposit'])) {
                                        $rowActions[] = [
                                            'type' => 'button',
                                            'label' => __('dashboard.students.index.deposit'),
                                            'icon' => 'plus',
                                            'class' => 'btn-success',
                                            'dropdown_class' => 'text-success',
                                            'attributes' => [
                                                'class' => 'deposit-btn',
                                                'data-url' => route('dashboard.students.deposit', $student),
                                                'data-name' => $student->name
                                            ]
                                        ];
                                    }

                                    if (auth()->user()->can($perms['edit'])) {
                                        $rowActions[] = [
                                            'type' => 'link',
                                            'url' => route('dashboard.students.edit', $student),
                                            'label' => __('dashboard.students.index.edit'),
                                            'icon' => 'edit',
                                            'class' => 'btn-outline-primary',
                                        ];
                                    }

                                    if (auth()->user()->can($perms['delete'])) {
                                        $rowActions[] = [
                                            'type' => 'form',
                                            'action' => route('dashboard.students.destroy', $student),
                                            'method' => 'DELETE',
                                            'label' => __('dashboard.students.index.delete'),
                                            'icon' => 'trash',
                                            'class' => 'btn-outline-danger',
                                            'dropdown_class' => 'text-danger',
                                            'divider' => true,
                                            'form_class' => 'delete-form'
                                        ];
                                    }
                                @endphp

                                <x-table-actions :actions="$rowActions" />
                            </td>


                        </tr>
                    @endforeach
                </x-data-table>

                <x-pagination :paginator="$students" />

            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const csrfToken = @json(csrf_token());

            document.querySelectorAll('.deposit-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    Swal.fire({
                        title: @json(__('dashboard.students.index.deposit_title')),
                        // text: btn.dataset.name, // text مش html عشان نتجنب XSS
                        html: `
                                <p class="mb-3 text-muted">${btn.dataset.name}</p>
                                <input id="deposit-amount" type="number" min="0.01" step="0.01"
                                    class="swal2-input" placeholder="{{ __('dashboard.students.index.amount') }}">
                                <input id="deposit-notes" type="text" maxlength="255"
                                    class="swal2-input" placeholder="{{ __('dashboard.students.index.notes') }}">
                            `,
                        focusConfirm: false,
                        showCancelButton: true,
                        confirmButtonText: @json(__('dashboard.students.index.deposit')),
                        cancelButtonText: @json(__('dashboard.students.index.cancel')),
                        showLoaderOnConfirm: true,
                        allowOutsideClick: () => !Swal.isLoading(),
                        preConfirm: async () => {
                            const amount = document.getElementById('deposit-amount').value;
                            const notes = document.getElementById('deposit-notes').value;

                            if (!amount || parseFloat(amount) <= 0) {
                                Swal.showValidationMessage(@json(__('dashboard.students.index.amount_invalid')));
                                return false;
                            }

                            try {
                                const response = await fetch(btn.dataset.url, {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': csrfToken,
                                        'X-Requested-With': 'XMLHttpRequest',
                                    },
                                    body: JSON.stringify({ amount, notes }),
                                });

                                const data = await response.json();

                                if (!response.ok) {
                                    const msg = data.errors
                                        ? Object.values(data.errors).flat().join(' | ')
                                        : (data.message || 'Error');
                                    Swal.showValidationMessage(msg);
                                    return false;
                                }
                                return data;
                            } catch (error) {
                                Swal.showValidationMessage(`Request failed: ${error}`);
                                return false;
                            }
                        },
                    }).then(result => {
                        if (result.isConfirmed) {
                            // استخدام الفانكشن العامة اللي انت عاملها
                            window.showToast('success', result.value.message, '', {
                                timer: 2000 // (اختياري) عشان تعمل ريفريش أسرع زي ما كنت عامل
                            }).then(() => {
                                location.reload();
                            });
                        }
                    });
                });
            });

            // ════════════════════════════════════════════════════
            // Delete Confirmation
            // ════════════════════════════════════════════════════
            document.querySelectorAll('.delete-form').forEach(form => {
                form.addEventListener('submit', function (e) {
                    e.preventDefault(); // منع الحذف المباشر

                    Swal.fire({
                        title: @json(__('dashboard.students.index.are_you_sure')),
                        text: @json(__('dashboard.students.index.delete_warning')),
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',   // لون أحمر للحذف
                        cancelButtonColor: '#6c757d', // لون رمادي للإلغاء
                        confirmButtonText: @json(__('dashboard.students.index.yes_delete')),
                        cancelButtonText: @json(__('dashboard.students.index.cancel')),
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit(); // تنفيذ الحذف الفعلي
                        }
                    });
                });
            });

        });
    </script>
@endpush