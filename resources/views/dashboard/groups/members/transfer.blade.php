<!-- resources/views/dashboard/groups/members/transfer.blade.php -->
@extends('layouts.app')

@php
    $t = 'dashboard.groups.members.transfer.';
    $paid = $member->paid_amount;
    $remaining = $member->remaining_amount;
@endphp

@section('page-pretitle', $group->code)
@section('page-title', __($t . 'title', ['name' => $member->student->name]))

@section('page-actions')
    <a href="{{ route('dashboard.groups.members.show', [$group, $member]) }}" class="btn btn-ghost-secondary">
        <x-icon name="arrow-left" class="icon me-2" />
        {{ __($t . 'back') }}
    </a>
@endsection

@section('content')
    <form id="transfer-form" method="POST" novalidate
        action="{{ route('dashboard.groups.members.transfer.store', [$group, $member]) }}"
        data-preview-url="{{ route('dashboard.groups.members.transfer.preview', [$group, $member]) }}">
        @csrf
        <input type="hidden" name="idempotency_key" value="{{ old('idempotency_key', $idempotencyKey) }}">
        <input type="hidden" name="custom_schedule" id="custom_schedule" value="{{ old('custom_schedule', 0) }}">

        <div class="row row-cards">

            {{-- ═══════════════ العمود الأول: الوضع الحالي + الاختيارات ═══════════════ --}}
            <div class="col-lg-5">

                {{-- الوضع الحالي --}}
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">{{ __($t . 'current_membership', ['group' => $group->code]) }}</h3>
                    </div>
                    <div class="card-body">
                        <dl class="row mb-3">
                            <dt class="col-7 fw-normal text-muted">{{ __($t . 'sum.original_price') }}</dt>
                            <dd class="col-5 text-end mb-1">{{ number_format($member->original_price, 2) }}</dd>

                            @if ((float) $member->carried_credit > 0)
                                <dt class="col-7 fw-normal text-muted">{{ __($t . 'sum.carried_before') }}</dt>
                                <dd class="col-5 text-end mb-1">{{ number_format($member->carried_credit, 2) }}</dd>
                            @endif

                            <dt class="col-7 fw-normal text-muted">{{ __($t . 'sum.paid_in_old') }}</dt>
                            <dd class="col-5 text-end mb-1 text-success">{{ number_format($paid, 2) }}</dd>

                            <dt class="col-7">{{ __($t . 'sum.old_remaining') }}</dt>
                            <dd class="col-5 text-end mb-1 fw-bold">{{ number_format($remaining, 2) }}</dd>

                            <dt class="col-7 fw-normal text-muted">{{ __($t . 'progress_from') }}</dt>
                            <dd class="col-5 text-end mb-0">{{ $fromProgress }}</dd>
                        </dl>

                        @if ($member->installments->isNotEmpty())
                            <div class="table-responsive">
                                <table class="table table-sm table-vcenter mb-0">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>{{ __($t . 'lecture') }}</th>
                                            <th class="text-end">{{ __($t . 'amount') }}</th>
                                            <th class="text-end">{{ __($t . 'paid') }}</th>
                                            <th class="text-end">{{ __($t . 'remaining') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($member->installments as $installment)
                                            <tr @class(['text-muted' => (float) $installment->remaining_amount <= 0])>
                                                <td>{{ $installment->installment_number }}</td>
                                                <td>{{ $installment->due_on_lecture_number ?? '-' }}</td>
                                                <td class="text-end">{{ number_format($installment->due_amount, 2) }}</td>
                                                <td class="text-end">{{ number_format($installment->paid_amount, 2) }}</td>
                                                <td class="text-end">{{ number_format($installment->remaining_amount, 2) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-muted small">{{ __($t . 'no_old_installments') }}</div>
                        @endif
                    </div>
                </div>

                {{-- الاختيارات --}}
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label required" for="to_group_id">{{ __($t . 'target_group') }}</label>
                            <select name="to_group_id" id="to_group_id" class="form-select" required>
                                <option value="">{{ __($t . 'choose_group') }}</option>
                                @foreach ($targets as $target)
                                    @php $full = $target->active_members_count >= $target->capacity; @endphp
                                    <option value="{{ $target->id }}" @selected(old('to_group_id') == $target->id)
                                        @disabled($full && ! $canOverCapacity)>
                                        {{ $target->code }}
                                        ({{ __($t . 'option_info', [
                                            'delivered' => (int) $target->delivered_upto,
                                            'active' => $target->active_members_count,
                                            'capacity' => $target->capacity,
                                        ]) }})
                                        {{ $full ? '— ' . __($t . 'full') : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @if ($targets->isEmpty())
                                <div class="form-hint text-warning">{{ __($t . 'no_targets') }}</div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __($t . 'pricing_mode') }}</label>
                            <label class="form-check">
                                <input class="form-check-input" type="radio" name="pricing_mode" value="keep_price"
                                    @checked(old('pricing_mode', 'keep_price') === 'keep_price')>
                                <span class="form-check-label">{{ __($t . 'keep_price') }}</span>
                                <span class="form-check-description">{{ __($t . 'keep_price_hint') }}</span>
                            </label>
                            <label class="form-check">
                                <input class="form-check-input" type="radio" name="pricing_mode" value="reprice"
                                    @checked(old('pricing_mode') === 'reprice') @disabled(! $canReprice)>
                                <span class="form-check-label">{{ __($t . 'reprice') }}</span>
                                <span class="form-check-description">
                                    {{ $canReprice ? __($t . 'reprice_hint') : __($t . 'reprice_no_permission') }}
                                </span>
                            </label>
                        </div>

                        @if ($canReprice)
                            <fieldset id="reprice-fields" class="border rounded p-3 mb-3 d-none">
                                <div class="mb-2">
                                    <label class="form-label" for="enrollment_type">{{ __($t . 'enrollment_type') }}</label>
                                    <select name="enrollment_type" id="enrollment_type" class="form-select" disabled>
                                        @foreach (\App\Enums\EnrollmentType::cases() as $type)
                                            <option value="{{ $type->value }}"
                                                @selected(old('enrollment_type', $member->enrollment_type?->value) === $type->value)>
                                                {{ $type->label() }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-2 d-none" id="private-price-wrap">
                                    <label class="form-label required" for="private_price">{{ __($t . 'private_price') }}</label>
                                    <input type="number" step="0.01" min="0.01" name="private_price" id="private_price"
                                        class="form-control" value="{{ old('private_price') }}" disabled>
                                </div>
                                <div>
                                    <label class="form-label" for="manual_discount">{{ __($t . 'manual_discount') }}</label>
                                    <input type="number" step="0.01" min="0" name="manual_discount" id="manual_discount"
                                        class="form-control" value="{{ old('manual_discount', 0) }}" disabled>
                                </div>
                            </fieldset>
                        @endif

                        <div class="mb-3">
                            <label class="form-label" for="joined_at">{{ __($t . 'joined_at') }}</label>
                            <input type="date" name="joined_at" id="joined_at" class="form-control"
                                value="{{ old('joined_at', now()->toDateString()) }}">
                        </div>

                        @if ($canOverCapacity)
                            <label class="form-check mb-3">
                                <input type="hidden" name="allow_over_capacity" value="0">
                                <input class="form-check-input" type="checkbox" name="allow_over_capacity" value="1"
                                    id="allow_over_capacity" @checked(old('allow_over_capacity'))>
                                <span class="form-check-label">{{ __($t . 'allow_over_capacity') }}</span>
                            </label>
                        @endif

                        <div class="mb-3">
                            <label class="form-label required" for="reason">{{ __($t . 'reason') }}</label>
                            <textarea name="reason" id="reason" rows="2" class="form-control" required minlength="3"
                                placeholder="{{ __($t . 'reason_placeholder') }}">{{ old('reason') }}</textarea>
                        </div>

                        <div>
                            <label class="form-label" for="notes">{{ __($t . 'notes') }}</label>
                            <textarea name="notes" id="notes" rows="2" class="form-control">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ═══════════════ العمود التاني: المعاينة ═══════════════ --}}
            <div class="col-lg-7">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __($t . 'preview') }}</h3>
                        <div class="card-actions">
                            <span id="preview-loading" class="spinner-border spinner-border-sm text-muted d-none"
                                role="status"></span>
                        </div>
                    </div>

                    <div class="card-body">
                        <div id="preview-empty" class="text-muted">{{ __($t . 'preview_empty') }}</div>
                        <div id="preview-error" class="alert alert-danger d-none" role="alert"></div>

                        <div id="preview-body" class="d-none">
                            <div class="table-responsive mb-3">
                                <table class="table table-sm mb-0">
                                    <tbody id="preview-summary"></tbody>
                                </table>
                            </div>

                            <div id="preview-progress" class="text-muted small mb-3"></div>

                            <ul id="preview-warnings" class="list-unstyled mb-3"></ul>

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h4 class="mb-0">{{ __($t . 'schedule') }}</h4>
                                <div class="btn-list">
                                    <button type="button" class="btn btn-sm btn-outline-secondary d-none"
                                        id="reset-schedule">{{ __($t . 'reset_schedule') }}</button>
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="add-row">
                                        <x-icon name="plus" class="icon me-1" />{{ __($t . 'add_row') }}
                                    </button>
                                </div>
                            </div>
                            <div class="form-hint mb-2">{{ __($t . 'schedule_hint') }}</div>

                            <div class="table-responsive">
                                <table class="table table-sm table-vcenter mb-0">
                                    <thead>
                                        <tr>
                                            <th style="width:3rem">#</th>
                                            <th>{{ __($t . 'lecture') }}</th>
                                            <th>{{ __($t . 'amount') }}</th>
                                            <th style="width:3rem"></th>
                                        </tr>
                                    </thead>
                                    <tbody id="schedule-body"></tbody>
                                    <tfoot>
                                        <tr>
                                            <th></th>
                                            <th>{{ __($t . 'sum_label') }}</th>
                                            <th id="schedule-sum" colspan="2"></th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer d-flex justify-content-end">
                        <button type="submit" id="submit-btn" class="btn btn-primary" disabled>
                            {{ __($t . 'submit') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

{{-- ⚠️ غيّر اسم الـ stack لو الـ layout عندك بيستخدم اسم تاني (js مثلاً) --}}
@push('scripts')
    <script>
        (() => {
            // النصوص كلها من Blade كـ JSON (مفيش @json جوه علامات تنصيص)
            const T = @json(trans('dashboard.groups.members.transfer.js'));
            const OLD_SCHEDULE = @json(old('schedule', []));

            const form = document.getElementById('transfer-form');
            const el = (id) => document.getElementById(id);
            const money = (v) => Number(v || 0).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
            const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
            }[c]));

            let timer = null;
            let seq = 0;
            let state = { ok: false, newTotal: 0, maxLecture: null };

            // ─── واجهة التسعير ───
            function applyPricingUI() {
                const reprice = form.querySelector('[name=pricing_mode]:checked')?.value === 'reprice';
                const box = el('reprice-fields');
                if (!box) return;

                box.classList.toggle('d-none', !reprice);
                box.querySelectorAll('select, input').forEach((i) => i.disabled = !reprice);

                const isPrivate = reprice && el('enrollment_type')?.value === 'private';
                el('private-price-wrap')?.classList.toggle('d-none', !isPrivate);
                if (el('private_price')) el('private_price').disabled = !isPrivate;
            }

            // ─── المعاينة (السيرفر هو المرجع الوحيد للأرقام) ───
            function schedulePreview(resetCustom = false) {
                if (resetCustom) el('custom_schedule').value = 0;
                clearTimeout(timer);
                timer = setTimeout(runPreview, 350);
            }

            async function runPreview() {
                if (!el('to_group_id').value) {
                    showState('empty');
                    return;
                }

                const my = ++seq;
                setSubmit(false);
                el('preview-loading').classList.remove('d-none');

                try {
                    const res = await fetch(form.dataset.previewUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': form.querySelector('[name=_token]').value
                        },
                        body: new FormData(form)
                    });
                    const json = await res.json().catch(() => ({}));
                    if (my !== seq) return; // رد قديم وصل متأخر

                    if (!res.ok || !json.success) {
                        showError(json.message || firstError(json) || T.preview_failed);
                        return;
                    }
                    render(json.data);
                } catch (e) {
                    if (my === seq) showError(T.preview_failed);
                } finally {
                    if (my === seq) el('preview-loading').classList.add('d-none');
                }
            }

            function firstError(json) {
                const errors = json?.errors ? Object.values(json.errors) : [];
                return errors.length ? errors[0][0] : null;
            }

            function showState(which) {
                el('preview-empty').classList.toggle('d-none', which !== 'empty');
                el('preview-body').classList.toggle('d-none', which !== 'body');
                if (which !== 'error') el('preview-error').classList.add('d-none');
                if (which === 'empty') setSubmit(false);
            }

            function showError(message) {
                state.ok = false;
                el('preview-error').textContent = message;
                el('preview-error').classList.remove('d-none');
                el('preview-empty').classList.add('d-none');
                setSubmit(false);
            }

            function render(d) {
                showState('body');
                state = { ok: true, newTotal: Number(d.new_total_cost), maxLecture: d.max_lecture, data: d };

                const rows = [
                    [T.original_price, money(d.original_price)],
                    [T.paid_before, money(d.carried_credit_before + d.paid_in_old), 'text-success'],
                    [T.old_remaining, money(d.old_remaining)],
                ];
                if (d.pricing_mode === 'reprice') {
                    rows.push([T.new_price, money(d.new_price)]);
                    rows.push([T.price_delta, (d.price_delta > 0 ? '+' : '') + money(d.price_delta),
                        d.price_delta > 0 ? 'text-danger' : (d.price_delta < 0 ? 'text-success' : '')]);
                }
                rows.push([T.new_total, money(d.new_total_cost), 'fw-bold']);
                if (d.refund_amount > 0) rows.push([T.refund, money(d.refund_amount), 'text-purple fw-bold']);

                el('preview-summary').innerHTML = rows.map(([label, value, cls]) =>
                    `<tr><td class="text-muted">${esc(label)}</td><td class="text-end ${cls || ''}">${esc(value)}</td></tr>`
                ).join('');

                el('preview-progress').textContent = T.progress
                    .replace(':from', d.from_progress)
                    .replace(':to', d.to_progress)
                    .replace(':attended', d.attended_lectures);

                el('preview-warnings').innerHTML = (d.warnings || []).map((w) =>
                    `<li class="alert alert-warning py-2 mb-2">${esc(w)}</li>`
                ).join('');

                if (!d.custom_schedule) renderSchedule(d.schedule);
                el('reset-schedule').classList.toggle('d-none', !d.custom_schedule);
                el('add-row').classList.toggle('d-none', d.new_total_cost <= 0);

                updateSum();
            }

            // ─── جدول الأقساط ───
            function renderSchedule(rows) {
                const body = el('schedule-body');

                if (!rows.length) {
                    body.innerHTML = `<tr><td colspan="4" class="text-muted">${esc(T.no_installments_needed)}</td></tr>`;
                    return;
                }

                body.innerHTML = rows.map((r) => rowHtml(r.due_on_lecture_number, r.amount)).join('');
                reindex();
            }

            function rowHtml(lecture, amount) {
                const max = state.maxLecture ? `max="${Number(state.maxLecture)}"` : '';
                return `<tr data-row>
                    <td class="text-muted" data-n></td>
                    <td><input type="number" class="form-control form-control-sm" data-field="due_on_lecture_number"
                        min="1" ${max} step="1" value="${esc(lecture)}" required></td>
                    <td><input type="number" class="form-control form-control-sm" data-field="amount"
                        min="0.01" step="0.01" value="${esc(Number(amount).toFixed(2))}" required></td>
                    <td><button type="button" class="btn btn-sm btn-ghost-danger" data-remove
                        aria-label="${esc(T.remove_row)}">×</button></td>
                </tr>`;
            }

            function reindex() {
                el('schedule-body').querySelectorAll('tr[data-row]').forEach((tr, i) => {
                    tr.querySelector('[data-n]').textContent = i + 1;
                    tr.querySelectorAll('[data-field]').forEach((input) => {
                        input.name = `schedule[${i}][${input.dataset.field}]`;
                    });
                });
            }

            function updateSum() {
                let sum = 0;
                el('schedule-body').querySelectorAll('[data-field=amount]').forEach((i) => sum += Number(i.value || 0));
                sum = Math.round(sum * 100) / 100;

                const diff = Math.round((sum - state.newTotal) * 100) / 100;
                const ok = Math.abs(diff) < 0.01;
                el('schedule-sum').innerHTML = `<span class="${ok ? 'text-success' : 'text-danger'}">${money(sum)} / ${money(state.newTotal)}</span>` +
                    (ok ? '' : ` <span class="text-danger small">(${esc(T.diff)} ${diff > 0 ? '+' : ''}${money(diff)})</span>`);

                setSubmit(state.ok && ok);
            }

            function markCustom() {
                el('custom_schedule').value = 1;
                el('reset-schedule').classList.remove('d-none');
                updateSum();
                schedulePreview(false); // السيرفر يتحقق من الجدول المعدّل
            }

            el('schedule-body').addEventListener('input', (e) => {
                if (e.target.matches('[data-field]')) markCustom();
            });

            el('schedule-body').addEventListener('click', (e) => {
                if (!e.target.closest('[data-remove]')) return;
                e.target.closest('tr').remove();
                reindex();
                markCustom();
            });

            el('add-row').addEventListener('click', () => {
                const inputs = el('schedule-body').querySelectorAll('[data-field=due_on_lecture_number]');
                const last = inputs.length ? Number(inputs[inputs.length - 1].value || 0) : 0;
                el('schedule-body').querySelector('td[colspan]')?.closest('tr')?.remove();
                el('schedule-body').insertAdjacentHTML('beforeend', rowHtml(last + 1, 0));
                reindex();
                markCustom();
            });

            el('reset-schedule').addEventListener('click', () => schedulePreview(true));

            // ─── تغييرات الفورم ───
            // أي تغيير في الجروب أو السعر بيلغي الجدول المعدّل لأن مجموعه بيتغير
            el('to_group_id').addEventListener('change', () => schedulePreview(true));
            form.querySelectorAll('[name=pricing_mode]').forEach((r) => r.addEventListener('change', () => {
                applyPricingUI();
                schedulePreview(true);
            }));
            el('enrollment_type')?.addEventListener('change', () => {
                applyPricingUI();
                schedulePreview(true);
            });
            ['private_price', 'manual_discount'].forEach((id) =>
                el(id)?.addEventListener('input', () => schedulePreview(true)));
            el('allow_over_capacity')?.addEventListener('change', () => schedulePreview(false));

            function setSubmit(enabled) {
                el('submit-btn').disabled = !enabled;
            }

            // ─── التأكيد والإرسال ───
            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                if (!state.ok || el('submit-btn').disabled) return;

                if (el('reason').value.trim().length < 3) {
                    el('reason').classList.add('is-invalid');
                    el('reason').focus();
                    return;
                }
                el('reason').classList.remove('is-invalid');

                const d = state.data;
                const target = el('to_group_id').selectedOptions[0]?.textContent.trim().split(' ')[0] ?? '';
                let text = T.confirm_text
                    .replace(':group', target)
                    .replace(':total', money(d.new_total_cost))
                    .replace(':count', d.schedule.length);
                if (d.refund_amount > 0) text += ' ' + T.confirm_refund.replace(':amount', money(d.refund_amount));

                let confirmed;
                if (window.Swal) {
                    const r = await Swal.fire({
                        icon: 'question',
                        title: T.confirm_title,
                        text,
                        showCancelButton: true,
                        confirmButtonText: T.confirm_yes,
                        cancelButtonText: T.confirm_no,
                        reverseButtons: document.dir === 'rtl'
                    });
                    confirmed = r.isConfirmed;
                } else {
                    confirmed = window.confirm(text);
                }

                if (!confirmed) return;
                setSubmit(false);
                form.submit();
            });

            // ─── البداية ───
            applyPricingUI();
            if (el('to_group_id').value) {
                // رجوع بعد خطأ: لو كان فيه جدول معدّل نرجّعه
                if (Number(el('custom_schedule').value) === 1 && OLD_SCHEDULE.length) {
                    renderSchedule(OLD_SCHEDULE);
                }
                runPreview();
            }
        })();
    </script>
@endpush