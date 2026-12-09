{{-- resources/views/dashboard/reports/wallet/index.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.reports.wallet.title'))
@section('page-pretitle', __('dashboard.reports.wallet.management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#quickDepositModal">
        <x-icon name="plus" class="icon me-2" />
        {{ __('dashboard.reports.wallet.quick_deposit') }}
    </button>
@endsection

@section('content')
    <!-- ═══ Stats Cards ═══ -->
    <div class="row row-deck row-cards mb-3">
        {{-- إجمالي الداخل لخزنة الطالب --}}
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="text-truncate">{{ __('dashboard.reports.wallet.total_credit') }}</div>
                            <div class="h1 mb-0 text-success">{{ number_format($stats['total_credit'], 2) }}</div>
                        </div>
                        <div class="ms-3">
                            <div class="avatar avatar-md bg-success-lt text-success">
                                <x-icon name="arrow-up-right" class="icon" />
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 text-muted small">EGP</div>
                </div>
            </div>
        </div>

        {{-- إجمالي الخارج من خزنة الطالب --}}
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="text-truncate">{{ __('dashboard.reports.wallet.total_debit') }}</div>
                            <div class="h1 mb-0 text-danger">{{ number_format($stats['total_debit'], 2) }}</div>
                        </div>
                        <div class="ms-3">
                            <div class="avatar avatar-md bg-danger-lt text-danger">
                                <x-icon name="arrow-down-right" class="icon" />
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 text-muted small">EGP</div>
                </div>
            </div>
        </div>

        {{-- إجمالي أرصدة محافظ الطلاب --}}
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="text-truncate">{{ __('dashboard.reports.wallet.wallets_balance') }}</div>
                            <div class="h1 mb-0 text-info">{{ number_format($stats['wallets_balance'], 2) }}</div>
                        </div>
                        <div class="ms-3">
                            <div class="avatar avatar-md bg-info-lt text-info">
                                <x-icon name="wallet" class="icon" />
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 text-muted small">
                        EGP · {{ $stats['wallets_with_funds'] }} {{ __('dashboard.reports.wallet.wallets_with_funds') }}
                    </div>
                    @if ($stats['balance_mismatch'])
                        <div class="text-danger small mt-1">
                            ⚠ {{ __('dashboard.reports.wallet.balance_mismatch') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- عدد الحركات --}}
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="text-truncate">{{ __('dashboard.reports.wallet.total_transactions') }}</div>
                            <div class="h1 mb-0 text-primary">{{ $stats['count'] }}</div>
                        </div>
                        <div class="ms-3">
                            <div class="avatar avatar-md bg-primary-lt text-primary">
                                <x-icon name="transactions" class="icon" />
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 text-muted small">
                        {{ __('dashboard.reports.wallet.transaction') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══ Filters ═══ -->
    <x-table-filter :action="route('dashboard.reports.wallet.index')" :search-placeholder="__('dashboard.reports.wallet.search_placeholder')">

        <div class="col-md-3">
            <label class="form-label">{{ __('dashboard.reports.wallet.student') }}</label>
            <select name="student_id" class="form-select" data-control="tom-select"
                data-placeholder="{{ __('dashboard.reports.wallet.all_students') }}">
                <option value="">{{ __('dashboard.reports.wallet.all_students') }}</option>
                @foreach ($students as $student)
                    <option value="{{ $student->id }}"
                        {{ ($validated['student_id'] ?? '') == $student->id ? 'selected' : '' }}>
                        {{ $student->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">{{ __('dashboard.reports.wallet.course') }}</label>
            <select name="course_id" class="form-select" data-control="tom-select"
                data-placeholder="{{ __('dashboard.reports.wallet.all_courses') }}">
                <option value="">{{ __('dashboard.reports.wallet.all_courses') }}</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}"
                        {{ ($validated['course_id'] ?? '') == $course->id ? 'selected' : '' }}>
                        {{ $course->name ?? $course->slug }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">{{ __('dashboard.reports.wallet.created_by') }}</label>
            <select name="created_by" class="form-select" data-control="tom-select"
                data-placeholder="{{ __('dashboard.reports.wallet.all_creators') }}">
                <option value="">{{ __('dashboard.reports.wallet.all_creators') }}</option>
                @foreach ($creators as $creator)
                    <option value="{{ $creator->id }}"
                        {{ ($validated['created_by'] ?? '') == $creator->id ? 'selected' : '' }}>
                        {{ $creator->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">{{ __('dashboard.reports.wallet.type') }}</label>
            <select name="transaction_type" class="form-select">
                <option value="">{{ __('dashboard.reports.wallet.all_types') }}</option>
                @foreach ($transactionTypes as $type)
                    <option value="{{ $type->value }}"
                        {{ ($validated['transaction_type'] ?? '') == $type->value ? 'selected' : '' }}>
                        {{ $type->label() }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">{{ __('dashboard.reports.wallet.direction') }}</label>
            <select name="direction" class="form-select">
                <option value="">{{ __('dashboard.reports.wallet.all_directions') }}</option>
                @foreach ($transactionDirections as $dir)
                    <option value="{{ $dir->value }}"
                        {{ ($validated['direction'] ?? '') == $dir->value ? 'selected' : '' }}>
                        {{ $dir->value === 'credit' ? __('dashboard.reports.wallet.money_in') : __('dashboard.reports.wallet.money_out') }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">{{ __('dashboard.reports.wallet.date_from') }}</label>
            <input type="date" name="date_from" class="form-control" value="{{ $validated['date_from'] ?? '' }}">
        </div>

        <div class="col-md-2">
            <label class="form-label">{{ __('dashboard.reports.wallet.date_to') }}</label>
            <input type="date" name="date_to" class="form-control" value="{{ $validated['date_to'] ?? '' }}">
        </div>
    </x-table-filter>

    <!-- ═══ Transactions Table ═══ -->
    <div class="row row-deck row-cards mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <x-icon name="wallet" class="icon me-2" />
                        {{ __('dashboard.reports.wallet.transactions') }}
                    </h3>
                </div>

                <div class="table-responsive">
                    <table class="table table-vcenter card-table table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('dashboard.reports.wallet.student') }}</th>
                                <th>{{ __('dashboard.reports.wallet.type') }}</th>
                                <th>{{ __('dashboard.reports.wallet.direction') }}</th>
                                <th>{{ __('dashboard.reports.wallet.amount') }}</th>
                                <th>{{ __('dashboard.reports.wallet.payment_method') }}</th>
                                <th>{{ __('dashboard.reports.wallet.notes') }}</th>
                                <th>{{ __('dashboard.reports.wallet.date') }}</th>
                                <th>{{ __('dashboard.reports.wallet.created_by') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $transaction)
                                @php
                                    $student = $transaction->account?->student;
                                    $isCredit = $transaction->direction->value === 'credit';
                                    $depositMethod = \App\Enums\WalletDepositMethod::tryFrom(
                                        (string) $transaction->payment_method,
                                    );
                                @endphp
                                <tr>
                                    {{-- رقم الحركة (PK بتاع student_account_transactions) --}}
                                    <td>{{ $transaction->id }}</td>

                                    {{-- Student --}}
                                    <td>
                                        @if ($student)
                                            <div class="d-flex align-items-center">
                                                <span class="avatar avatar-sm me-2"
                                                    style="background-image: url({{ asset('defaults/images/user-default.png') }})">
                                                </span>
                                                <div>
                                                    <div class="font-weight-medium">{{ $student->name }}</div>
                                                    <div class="text-muted small">{{ $student->phone ?? '—' }}</div>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>

                                    {{-- Type + تفاصيل القسط والجروب للحركات الخارجة --}}
                                    <td>
                                        <span
                                            class="badge bg-{{ $transaction->type->value === 'deposit' ? 'success' : 'warning' }}-lt">
                                            {{ $transaction->type->label() }}
                                        </span>

                                        @if (!$isCredit)
                                            @foreach ($transaction->allocations as $a)
                                                <div class="text-muted small mt-1">
                                                    {{ __('dashboard.reports.wallet.installment_no') }}
                                                    {{ $a['installment_number'] ?? '—' }}
                                                    · {{ $a['group'] ?? '—' }}
                                                    · {{ number_format($a['amount'], 2) }}
                                                </div>
                                            @endforeach
                                        @endif
                                    </td>

                                    {{-- Direction --}}
                                    <td>
                                        @if ($isCredit)
                                            <span class="text-success">
                                                <x-icon name="arrow-up-right" class="icon icon-sm" />
                                                {{ __('dashboard.reports.wallet.money_in') }}
                                            </span>
                                        @else
                                            <span class="text-danger">
                                                <x-icon name="arrow-down-right" class="icon icon-sm" />
                                                {{ __('dashboard.reports.wallet.money_out') }}
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Amount --}}
                                    <td class="font-weight-medium">
                                        <span class="{{ $isCredit ? 'text-success' : 'text-danger' }}">
                                            {{ $isCredit ? '+' : '-' }}
                                            {{ number_format($transaction->amount, 2) }}
                                        </span>
                                    </td>

                                    {{-- Payment Method (وسيلة الإيداع) + المرجع + الإيصال --}}
                                    <td>
                                        @if ($transaction->payment_method)
                                            <span class="badge bg-secondary-lt">
                                                {{ $depositMethod?->label() ?? $transaction->payment_method }}
                                            </span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif

                                        @if ($transaction->reference_number)
                                            <div class="text-muted small mt-1">{{ $transaction->reference_number }}</div>
                                        @endif

                                        @if ($transaction->receipt_image)
                                            <a href="{{ asset('storage/' . $transaction->receipt_image) }}"
                                                target="_blank" class="small d-block mt-1">
                                                {{ __('dashboard.reports.wallet.receipt_image') }}
                                            </a>
                                        @endif
                                    </td>

                                    {{-- Notes --}}
                                    <td>
                                        <div class="text-truncate" style="max-width: 200px;"
                                            title="{{ $transaction->notes }}">
                                            {{ $transaction->notes ?: '—' }}
                                        </div>
                                    </td>

                                    {{-- Date --}}
                                    <td>
                                        <div>{{ $transaction->created_at->format('Y-m-d') }}</div>
                                        <div class="text-muted small">{{ $transaction->created_at->format('H:i') }}</div>
                                    </td>

                                    {{-- Created By --}}
                                    <td>
                                        @if ($transaction->creator)
                                            <div class="font-weight-medium">{{ $transaction->creator->name }}</div>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-5">
                                        <x-icon name="database-off" class="icon icon-4x mb-3" />
                                        <div>{{ __('dashboard.reports.wallet.no_transactions') }}</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <x-pagination :paginator="$transactions" />
            </div>
        </div>
    </div>

    <!-- ═══ Quick Deposit Modal ═══ -->
    @include('dashboard.reports.wallet.partials._quick_deposit_modal')

@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const T = {
                success: @json(__('dashboard.common.success')),
                error: @json(__('dashboard.common.error')),
                processing: @json(__('dashboard.common.processing')),
                sessionExpired: @json(__('dashboard.common.session_expired')),
                selectStudent: @json(__('dashboard.reports.wallet.select_student')),
                selectMethod: @json(__('dashboard.reports.wallet.select_payment_method')),
                amountRequired: @json(__('dashboard.reports.wallet.amount_required')),
            };
            const depositUrl = @json(route('dashboard.reports.wallet.deposit'));

            // ───────── Toast (مع fallback) ─────────
            const toast = (type, title, message) => {
                if (typeof window.showToast === 'function') {
                    window.showToast(type, title, message);
                } else {
                    alert(title + (message ? ': ' + message : ''));
                }
            };

            // ───────── قفل المودال بدون الاعتماد على bootstrap global ─────────
            const closeModal = (modalEl) => {
                try {
                    const BS = window.bootstrap || window.tabler?.bootstrap;
                    if (BS?.Modal) {
                        BS.Modal.getOrCreateInstance(modalEl).hide();
                        return;
                    }
                } catch (_) {}
                modalEl.querySelector('[data-bs-dismiss="modal"]')?.click();
            };

            // ───────── Tom Select ─────────
            const tomInstances = [];
            if (typeof TomSelect !== 'undefined') {
                document.querySelectorAll('[data-control="tom-select"]').forEach(el => {
                    const insideModal = !!el.closest('.modal');
                    const ts = new TomSelect(el, {
                        create: false,
                        sortField: {
                            field: 'text',
                            direction: 'asc'
                        },
                        placeholder: el.dataset.placeholder || 'Select...',
                        dropdownParent: insideModal ? 'body' : null,
                    });
                    tomInstances.push(ts);
                });
            }

            // ───────── Auto-submit للفلاتر (بره المودال بس) ─────────
            const filterForm =
                document.getElementById('walletFilterForm') ||
                document.querySelector('select[name="direction"]')?.closest('form');

            filterForm?.querySelectorAll('select').forEach(select => {
                select.addEventListener('change', () => filterForm.submit());
            });

            // ───────── Quick Deposit ─────────
            const depositForm = document.getElementById('quickDepositForm');
            const depositBtn = document.getElementById('depositSubmitBtn');
            const modalEl = document.getElementById('quickDepositModal');

            if (!depositForm || !depositBtn || !modalEl) return;

            depositForm.noValidate = true;
            const originalBtnHtml = depositBtn.innerHTML;

            const setLoading = (loading) => {
                depositBtn.disabled = loading;
                depositBtn.innerHTML = loading ?
                    '<span class="spinner-border spinner-border-sm me-2"></span>' + T.processing :
                    originalBtnHtml;
            };

            const validateClient = () => {
                if (!depositForm.student_id.value) return T.selectStudent;
                const amount = parseFloat(depositForm.amount.value);
                if (!amount || amount <= 0) return T.amountRequired;
                if (!depositForm.payment_method.value) return T.selectMethod;
                return null;
            };

            const resetForm = () => {
                depositForm.reset();
                tomInstances.forEach(ts => {
                    if (ts.input.closest('form') === depositForm) ts.clear(true);
                });
            };

            depositForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                if (depositBtn.disabled) return;

                const clientError = validateClient();
                if (clientError) {
                    toast('error', T.error, clientError);
                    return;
                }

                setLoading(true);
                let succeeded = false;

                try {
                    const res = await fetch(depositUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .content,
                        },
                        body: new FormData(depositForm),
                    });

                    let data = {};
                    try {
                        data = await res.json();
                    } catch (_) {}

                    if (res.ok && data.success) {
                        succeeded = true;
                        toast('success', T.success, data.message);
                        closeModal(modalEl);
                        resetForm();
                        setTimeout(() => window.location.reload(), 1000);
                        return;
                    }

                    let message = data.message;
                    if (data.errors) {
                        const first = Object.values(data.errors)[0];
                        message = Array.isArray(first) ? first[0] : first;
                    } else if (res.status === 419) {
                        message = T.sessionExpired;
                    } else if (!message) {
                        message = T.error + ' (' + res.status + ')';
                    }
                    toast('error', T.error, message);

                } catch (err) {
                    toast('error', T.error, err.message || T.error);
                } finally {
                    if (!succeeded) setLoading(false);
                }
            });
        });
    </script>
@endpush
