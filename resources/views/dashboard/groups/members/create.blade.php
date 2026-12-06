{{-- resources/views/dashboard/groups/members/create.blade.php --}}
@extends('layouts.app')

@section('page-pretitle', $group->course->title ?? '')
@section('page-title', __('dashboard.groups.members.create.enroll_student'))

@section('page-header')
    <!---->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.groups.members.index', $group) }}" 
       class="btn btn-link d-inline-flex align-items-center gap-1">
        @if(app()->getLocale() === 'ar')
            {{ __('dashboard.groups.members.create.back_to_members') }}
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M5 12l14 0" />
                <path d="M5 12l6 6" />
                <path d="M5 12l6 -6" />
            </svg>
        @else
            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="20" height="20" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M5 12l14 0" />
                <path d="M5 12l6 6" />
                <path d="M5 12l6 -6" />
            </svg>
            {{ __('dashboard.groups.members.create.back_to_members') }}
        @endif
    </a>
@endsection

@section('content')

    @php
        // 1. الحصول على السعر الأساسي من وضع التسليم
        $deliveryMode = $group->course->deliveryModes->firstWhere('mode', $group->delivery_mode);
        $basePrice = $deliveryMode->price ?? 0;
        $installmentsDefault = $deliveryMode->installments_count ?? 1;

        $totalLectures = $group->course->lectures_count;
        $maxInstallments = $totalLectures > 0 ? max(1, (int) floor($totalLectures / 5)) : 1;

        // 2. دالة مساعدة للتحقق من صلاحية الخصم
        $now = now();
        $isActiveDiscount = function ($discount) use ($now) {
            if (!$discount->is_active) return false;
            if ($discount->valid_from && \Carbon\Carbon::parse($discount->valid_from)->gt($now)) return false;
            if ($discount->valid_to && \Carbon\Carbon::parse($discount->valid_to)->lt($now)) return false;
            return true;
        };

        // 3. دالة مساعدة لاستخراج نوع الخصم (Enum أو string)
        $getDiscountType = function ($type) {
            if ($type instanceof \App\Enums\DiscountType) {
                return $type->value;
            }
            return (string) $type;
        };

        // 4. جمع كل الخصومات التلقائية
        $autoDiscounts = collect();

        // خصومات الكورس
        foreach ($group->course->discounts->filter($isActiveDiscount) as $discount) {
            $autoDiscounts->push([
                'source' => __('dashboard.groups.members.create.course_discount'),
                'reason' => $discount->reason ?? __('dashboard.groups.members.create.course_discount'),
                'type' => $getDiscountType($discount->type),
                'value' => (float) $discount->value,
            ]);
        }

        // خصومات المجموعة
        foreach ($group->discounts->filter($isActiveDiscount) as $discount) {
            $autoDiscounts->push([
                'source' => __('dashboard.groups.members.create.group_discount'),
                'reason' => $discount->reason ?? __('dashboard.groups.members.create.group_discount'),
                'type' => $getDiscountType($discount->type),
                'value' => (float) $discount->value,
            ]);
        }

        // 5. حساب إجمالي الخصومات التلقائية
        $autoDiscountTotal = $autoDiscounts->sum(function ($d) use ($basePrice) {
            if ($d['type'] === 'percentage') {
                return round($basePrice * ($d['value'] / 100), 2);
            }
            return (float) $d['value'];
        });
        $autoDiscountTotal = min($autoDiscountTotal, $basePrice);
    @endphp

    <form action="{{ route('dashboard.groups.members.store', $group) }}" method="POST" enctype="multipart/form-data" id="enroll-form" novalidate>
        @csrf

        <div class="row row-cards">
            <div class="col-lg-8">

                <!-- Student & group details -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('dashboard.groups.members.create.student_course_details') }}</h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label required">{{ __('dashboard.groups.members.create.student') }}</label>
                            <select name="student_id" class="form-select @error('student_id') is-invalid @enderror" required>
                                <option value="">{{ __('dashboard.groups.members.create.select_student') }}</option>
                                @foreach($students as $student)
                                    <option value="{{ $student->id }}" @selected(old('student_id') == $student->id)>
                                        {{ $student->name }} — {{ $student->email }}
                                    </option>
                                @endforeach
                            </select>
                            @error('student_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if($students->isEmpty())
                                <div class="form-hint text-warning mt-1">
                                    {{ __('dashboard.groups.members.create.no_eligible_students') }}
                                </div>
                            @endif
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">{{ __('dashboard.groups.members.create.course') }}</label>
                                <input type="text" class="form-control" value="{{ $group->course->title }}" disabled>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">{{ __('dashboard.groups.members.create.group_code') }}</label>
                                <input type="text" class="form-control" value="{{ $group->code }}" disabled>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">{{ __('dashboard.groups.members.create.delivery_mode') }}</label>
                                <input type="text" class="form-control" value="{{ $group->delivery_mode->label() }}" disabled>
                            </div>
                        </div>

                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <label class="form-label required">{{ __('dashboard.groups.members.create.joined_date') }}</label>
                                <input type="date" name="joined_at"
                                    class="form-control @error('joined_at') is-invalid @enderror"
                                    value="{{ old('joined_at', now()->format('Y-m-d')) }}" required>
                                @error('joined_at')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">{{ __('dashboard.groups.members.create.notes') }}</label>
                                <input type="text" name="notes" class="form-control" value="{{ old('notes') }}">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pricing & discounts -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('dashboard.groups.members.create.pricing_discounts') }}</h3>
                    </div>
                    <div class="card-body">
                        <table class="table table-vcenter card-table">
                            <tbody>
                                <tr>
                                    <td>
                                        {{ __('dashboard.groups.members.create.base_price') }}
                                        <span class="text-muted">({{ $group->delivery_mode->label() }})</span>
                                    </td>
                                    <td class="text-end fw-bold">{{ number_format($basePrice, 2) }}</td>
                                </tr>

                                @forelse($autoDiscounts as $discount)
                                    <tr>
                                        <td>
                                            <span class="badge bg-success-lt me-1">{{ $discount['source'] }}</span>
                                            {{ $discount['reason'] }}
                                            <span class="text-muted">
                                                ({{ $discount['type'] === 'percentage' ? $discount['value'] . '%' : number_format($discount['value'], 2) . ' ' . __('dashboard.groups.members.create.fixed') }})
                                            </span>
                                        </td>
                                        <td class="text-end text-success">
                                            -{{ number_format($discount['type'] === 'percentage' ? round($basePrice * ($discount['value'] / 100), 2) : $discount['value'], 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-muted">{{ __('dashboard.groups.members.create.no_automatic_discounts') }}</td>
                                    </tr>
                                @endforelse

                                <tr>
                                    <td>
                                        {{ __('dashboard.groups.members.create.extra_discount') }}
                                        <div class="form-hint">{{ __('dashboard.groups.members.create.optional_additional_discount') }}</div>
                                    </td>
                                    <td class="text-end" style="max-width:160px; margin-inline-start:auto;">
                                        <input type="number" min="0" step="0.01" id="manual-discount" name="manual_discount_amount"
                                            class="form-control text-end" value="{{ old('manual_discount_amount', 0) }}">
                                    </td>
                                </tr>
                                <tr class="border-top">
                                    <td class="fw-bold">{{ __('dashboard.groups.members.create.total_discount') }}</td>
                                    <td class="text-end fw-bold text-danger" data-total-discount>0.00</td>
                                </tr>
                                <tr>
                                    <td class="fs-3 fw-bold">{{ __('dashboard.groups.members.create.final_total') }}</td>
                                    <td class="text-end fs-3 fw-bold text-primary" data-final-total>{{ number_format($basePrice, 2) }}</td>
                                </tr>
                            </tbody>
                        </table>

                        <input type="hidden" name="discount_amount" id="discount_amount_input">
                        <input type="hidden" name="total_cost" id="total_cost_input">
                        @error('total_cost')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>
                </div>



                <!-- Payment -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('dashboard.groups.members.create.payment_plan') }}</h3>
                    </div>
                    <div class="card-body">

                        {{-- ✅ مفيش radio buttons — الأقساط هي الوضع الدائم --}}

                        <div id="installments-section">
                            {{-- معلومات توضيحية --}}
                            <div class="alert alert-info d-flex align-items-start mb-3" role="alert">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 flex-shrink-0" width="20" height="20" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 8h.01" />
                                    <path d="M11 12h1v4h1" />
                                </svg>
                                <div>
                                    <strong>{{ __('dashboard.groups.members.create.installment_info') }}:</strong>
                                    {{ __('dashboard.groups.members.create.installment_linked_to_lecture') }}
                                    <div class="mt-1 small text-muted">
                                        {{ __('dashboard.groups.members.create.max_installments') }}: {{ $maxInstallments }}
                                        — {{ __('dashboard.groups.members.create.total_lectures') }}: {{ $totalLectures }}
                                    </div>
                                </div>
                            </div>

                            {{-- عدد الأقساط + زر إنشاء الجدول --}}
                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.groups.members.create.number_of_installments') }}</label>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="flex-grow-1 position-relative">
                                        <input type="number" min="1" max="{{ $maxInstallments }}" id="installments-count"
                                            class="form-control @error('installments_count') is-invalid @enderror"
                                            name="installments_count"
                                            value="{{ old('installments_count', min($installmentsDefault, $maxInstallments)) }}">
                                        @error('installments_count')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <button type="button" class="btn btn-primary flex-shrink-0" id="generate-schedule-btn">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="18" height="18" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M12 5l0 14" />
                                            <path d="M5 12l14 0" />
                                        </svg>
                                        {{ __('dashboard.groups.members.create.generate_schedule') }}
                                    </button>
                                </div>
                                <div class="form-hint mt-1">
                                    {{ __('dashboard.groups.members.create.installments_hint', ['max' => $maxInstallments]) }}
                                </div>
                            </div>

                            {{-- جدول الأقساط --}}
                            <div class="table-responsive">
                                <table class="table table-vcenter card-table">
                                    <thead>
                                        <tr>
                                            <th style="width: 50px;">#</th>
                                            <th style="width: 150px;">{{ __('dashboard.groups.members.create.lecture_number') }}</th>
                                            <th>{{ __('dashboard.groups.members.create.amount') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody id="installments-tbody">
                                        {{-- ✅ بيتعبّى تلقائياً بالـ JS --}}
                                    </tbody>
                                    <tfoot id="installments-tfoot" class="d-none">
                                        <tr class="table-active">
                                            <td colspan="2" class="fw-bold text-end">
                                                {{ __('dashboard.groups.members.create.total_installments') }}:
                                            </td>
                                            <td class="text-end">
                                                <span id="installments-total" class="fw-bold text-primary">0.00</span>
                                                <span id="installments-diff" class="ms-2 small"></span>
                                            </td>
                                        </tr>
                                        <tr id="redistribute-row" class="d-none">
                                            <td colspan="3" class="text-center py-2">
                                                <button type="button" class="btn btn-sm btn-outline-primary" id="redistribute-btn">
                                                    {{ __('dashboard.groups.members.create.redistribute_amounts') }}
                                                </button>
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            @error('installments')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>

                        {{-- ✅ تسجيل دفعة أولى (اختياري) --}}
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="record-payment-toggle"
                                @checked(old('payment.amount') && old('payment.amount') > 0)>
                            <label class="form-check-label" for="record-payment-toggle">
                                {{ __('dashboard.groups.members.create.record_payment_now') }}
                            </label>
                        </div>

                        <div id="payment-fields" class="{{ old('payment.amount') && old('payment.amount') > 0 ? '' : 'd-none' }}">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">{{ __('dashboard.groups.members.create.amount_paid') }}</label>
                                    <div class="input-group">
                                        <input type="number" min="0" step="0.01" name="payment[amount]"
                                            id="payment-amount" class="form-control"
                                            value="{{ old('payment.amount') }}">
                                        <button type="button" class="btn btn-outline-secondary" id="pay-full-btn">
                                            {{ __('dashboard.groups.members.create.full_amount') }}
                                        </button>
                                    </div>
                                    <div class="form-hint" id="remaining-hint"></div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">{{ __('dashboard.groups.members.create.payment_date') }}</label>
                                    <input type="date" name="payment[payment_date]" class="form-control"
                                        value="{{ old('payment.payment_date', now()->format('Y-m-d')) }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">{{ __('dashboard.groups.members.create.payment_method_select') }}</label>
                                    <select name="payment[payment_method]" class="form-select">
                                        <option value="cash" @selected(old('payment.payment_method') === 'cash')>{{ __('dashboard.groups.members.create.cash') }}</option>
                                        <option value="bank_transfer" @selected(old('payment.payment_method') === 'bank_transfer')>{{ __('dashboard.groups.members.create.bank_transfer') }}</option>
                                        <option value="instapay" @selected(old('payment.payment_method') === 'instapay')>{{ __('dashboard.groups.members.create.instapay') }}</option>
                                        <option value="card" @selected(old('payment.payment_method') === 'card')>{{ __('dashboard.groups.members.create.card') }}</option>
                                        <option value="other" @selected(old('payment.payment_method') === 'other')>{{ __('dashboard.groups.members.create.other') }}</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('dashboard.groups.members.create.transaction_id') }}</label>
                                    <input type="text" name="payment[transaction_id]" class="form-control"
                                        value="{{ old('payment.transaction_id') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('dashboard.groups.members.create.receipt_image') }}</label>
                                    <input type="file" name="payment[receipt_image]" id="receipt-image"
                                        accept="image/*" class="form-control">
                                </div>
                                <div class="col-12">
                                    <img id="receipt-preview" class="img-thumbnail mt-2 d-none" style="max-height:150px;">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">{{ __('dashboard.groups.members.create.payment_notes') }}</label>
                                    <textarea name="payment[notes]" rows="2" class="form-control">{{ old('payment.notes') }}</textarea>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                
            </div>

            <!-- Summary sidebar -->
            <div class="col-lg-4">
                <div class="card mb-3 sticky-top" style="top: 1rem;">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('dashboard.groups.members.create.summary') }}</h3>
                    </div>
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">{{ __('dashboard.groups.members.create.base_price') }}</span>
                            <span>{{ number_format($basePrice, 2) }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">{{ __('dashboard.groups.members.create.discount') }}</span>
                            <span class="text-danger" data-summary-discount>-0.00</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between fs-4 fw-bold">
                            <span>{{ __('dashboard.groups.members.create.total') }}</span>
                            <span class="text-primary" data-summary-total>{{ number_format($basePrice, 2) }}</span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary w-100">
                            {{ __('dashboard.groups.members.create.enroll_student') }}
                        </button>
                        <a href="{{ route('dashboard.groups.members.index', $group) }}" class="btn btn-link w-100 mt-1">
                            {{ __('dashboard.groups.members.create.cancel') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection


@push('css')
<style>
    /* ✅ بس الـ CSS الخاص بالصفحة دي — مش للـ toast */
    .installment-error {
        border-color: #d63939 !important;
        background-image: none !important;
        box-shadow: 0 0 0 1px rgba(214, 57, 57, 0.35) !important;
    }
    .installment-error:focus {
        border-color: #206bc4 !important;
        box-shadow: 0 0 0 2px rgba(32, 107, 196, 0.25) !important;
    }
    .lecture-input.is-invalid,
    .amount-input.is-invalid {
        background-image: none !important;
    }
</style>
@endpush


@push('js')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // =========================================================
    // Constants & Elements
    // =========================================================
    const basePrice = {{ $basePrice }};
    const autoDiscountTotal = {{ $autoDiscountTotal }};
    const totalLectures = {{ $totalLectures }};
    const maxInstallments = {{ $maxInstallments }};

    const manualDiscountInput = document.getElementById('manual-discount');
    const discountAmountInput = document.getElementById('discount_amount_input');
    const totalCostInput = document.getElementById('total_cost_input');
    const installmentsSection = document.getElementById('installments-section');
    const installmentsCountInput = document.getElementById('installments-count');

    function fmt(n) {
        return n.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    const oldInstallments = @json(old('installments', []));
    const oldPaymentAmount = {{ (float) old('payment.amount', 0) }};

    // =========================================================
    // 1) حساب السعر النهائي
    // =========================================================
    function recalc() {
        let manual = parseFloat(manualDiscountInput.value) || 0;
        if (manual < 0) manual = 0;

        let totalDiscount = autoDiscountTotal + manual;
        if (totalDiscount > basePrice) {
            totalDiscount = basePrice;
            if (manual > 0) manualDiscountInput.value = (basePrice - autoDiscountTotal).toFixed(2);
        }

        const finalTotal = basePrice - totalDiscount;

        document.querySelector('[data-total-discount]').textContent = fmt(totalDiscount);
        document.querySelector('[data-final-total]').textContent = fmt(finalTotal);
        document.querySelector('[data-summary-discount]').textContent = '-' + fmt(totalDiscount);
        document.querySelector('[data-summary-total]').textContent = fmt(finalTotal);

        discountAmountInput.value = totalDiscount.toFixed(2);
        totalCostInput.value = finalTotal.toFixed(2);

        updateRemainingHint();
        updateInstallmentsTotal();
        markVisualErrors();
    }

    manualDiscountInput.addEventListener('input', recalc);

    // =========================================================
    // 2) توليد الجدول
    // =========================================================
    function generateTable(count, prefillData = []) {
        const total = parseFloat(totalCostInput.value) || 0;
        if (total <= 0) return;

        const base = Math.floor((total / count) * 100) / 100;
        const remainder = +(total - base * count).toFixed(2);

        const tbody = document.getElementById('installments-tbody');
        const tfoot = document.getElementById('installments-tfoot');
        tbody.innerHTML = '';
        tfoot.classList.remove('d-none');

        for (let i = 1; i <= count; i++) {
            const amount = i === count ? +(base + remainder).toFixed(2) : base;
            const lectureNumber = 1 + (i - 1) * 5;

            const oldData = prefillData[i - 1] || {};
            const finalLecture = oldData.due_on_lecture_number ?? lectureNumber;
            const finalAmount = Number(oldData.amount ?? amount);

            const row = document.createElement('tr');
            row.innerHTML = `
                <td class="text-muted fw-bold">${i}</td>
                <td>
                    <input type="number" class="form-control form-control-sm lecture-input"
                        value="${finalLecture}" data-index="${i - 1}">
                    <input type="hidden" name="installments[${i - 1}][installment_number]" value="${i}">
                    <input type="hidden" name="installments[${i - 1}][due_on_lecture_number]"
                        class="lecture-number-input" value="${finalLecture}">
                </td>
                <td class="text-end">
                    <div class="input-group input-group-sm" style="max-width: 180px; margin-inline-start: auto;">
                        <input type="number" step="0.01"
                            name="installments[${i - 1}][amount]"
                            class="form-control form-control-sm text-end amount-input"
                            value="${finalAmount.toFixed(2)}" data-index="${i - 1}">
                        <span class="input-group-text">EGP</span>
                    </div>
                </td>
            `;
            tbody.appendChild(row);
        }

        updateInstallmentsTotal();
        markVisualErrors();
    }

    document.getElementById('generate-schedule-btn').addEventListener('click', function () {
        if (totalLectures === 0) {
            showToast('warning',
                "{{ __('dashboard.groups.members.create.no_lectures_title') }}",
                "{{ __('dashboard.groups.members.create.no_lectures') }}"
            );
            return;
        }

        const count = parseInt(installmentsCountInput.value) || 1;

        if (count > maxInstallments) {
            installmentsCountInput.value = maxInstallments;
            showToast('warning',
                "{{ __('dashboard.groups.members.create.installments_exceed_max_title') }}",
                "{{ __('dashboard.groups.members.create.installments_exceed_max', ['max' => $maxInstallments]) }}"
            );
            return;
        }

        const total = parseFloat(totalCostInput.value) || 0;
        if (total <= 0) {
            showToast('info',
                "{{ __('dashboard.groups.members.create.total_cost_zero_title') }}",
                "{{ __('dashboard.groups.members.create.total_cost_zero') }}"
            );
            return;
        }

        generateTable(count);

        showToast('success',
            "{{ __('dashboard.groups.members.create.schedule_generated_title') }}",
            "{{ __('dashboard.groups.members.create.schedule_generated', ['count' => '__COUNT__']) }}".replace('__COUNT__', count),
            { timer: 3000 }
        );
    });

    // =========================================================
    // 3) ربط الـ events (Event Delegation)
    // =========================================================
    const tbody = document.getElementById('installments-tbody');

    tbody.addEventListener('input', function (e) {
        if (e.target.classList.contains('lecture-input')) {
            syncHiddenLecture(e.target);
            markVisualErrors();
        } else if (e.target.classList.contains('amount-input')) {
            updateInstallmentsTotal();
            markVisualErrors();
        }
    });

    tbody.addEventListener('keydown', function (e) {
        if (e.key !== 'Enter') return;

        if (e.target.classList.contains('lecture-input')) {
            e.preventDefault();
            const row = e.target.closest('tr');
            const amountInput = row.querySelector('.amount-input');
            if (amountInput) amountInput.focus();
        } else if (e.target.classList.contains('amount-input')) {
            e.preventDefault();
            const nextRow = e.target.closest('tr').nextElementSibling;
            if (nextRow) {
                const nextLecture = nextRow.querySelector('.lecture-input');
                if (nextLecture) nextLecture.focus();
            }
        }
    });

    function syncHiddenLecture(input) {
        const row = input.closest('tr');
        const hidden = row.querySelector('.lecture-number-input');
        const val = parseInt(input.value, 10);
        hidden.value = isNaN(val) ? '' : val;
    }

    // =========================================================
    // 4) قراءة الأقساط
    // =========================================================
    function collectInstallments() {
        const rows = document.querySelectorAll('#installments-tbody tr');
        const items = [];
        rows.forEach((row, idx) => {
            const lectureEl = row.querySelector('.lecture-input');
            const amountEl = row.querySelector('.amount-input');
            if (!lectureEl || !amountEl) return;
            items.push({
                index: idx + 1,
                lectureRaw: lectureEl.value.trim(),
                amountRaw: amountEl.value.trim(),
                lecture: lectureEl.value.trim() === '' ? null : parseInt(lectureEl.value, 10),
                amount: amountEl.value.trim() === '' ? null : parseFloat(amountEl.value),
                lectureEl, amountEl,
            });
        });
        return items;
    }

    // =========================================================
    // 5) أدوات الإشارة البصرية
    // =========================================================
    function markError(el) {
        el.classList.add('installment-error');
        el.classList.remove('is-invalid');
    }

    function clearError(el) {
        el.classList.remove('installment-error');
        el.classList.remove('is-invalid');
    }

    function markVisualErrors() {
        const items = collectInstallments();
        const seen = {};

        items.forEach(it => {
            let bad = false;

            if (it.lecture !== null && !isNaN(it.lecture)) {
                if (it.lecture < 1 || it.lecture > totalLectures) {
                    bad = true;
                } else if (seen[it.lecture] !== undefined) {
                    bad = true;
                } else {
                    seen[it.lecture] = it.index;
                }
            }

            bad ? markError(it.lectureEl) : clearError(it.lectureEl);

            const badAmount = it.amount !== null && (isNaN(it.amount) || it.amount < 0);
            badAmount ? markError(it.amountEl) : clearError(it.amountEl);
        });

        for (let i = 1; i < items.length; i++) {
            const a = items[i - 1].lecture, b = items[i].lecture;
            if (a !== null && b !== null && !isNaN(a) && !isNaN(b) && b <= a) {
                markError(items[i].lectureEl);
            }
        }
    }

    // =========================================================
    // 6) تحديث المجموع
    // =========================================================
    function updateInstallmentsTotal() {
        const amountInputs = document.querySelectorAll('.amount-input');
        const total = parseFloat(totalCostInput.value) || 0;

        if (amountInputs.length === 0) {
            document.getElementById('installments-tfoot').classList.add('d-none');
            return;
        }

        let sum = 0;
        amountInputs.forEach(inp => sum += parseFloat(inp.value) || 0);
        sum = Math.round(sum * 100) / 100;

        const totalSpan = document.getElementById('installments-total');
        const diffSpan = document.getElementById('installments-diff');
        totalSpan.textContent = fmt(sum);

        const diff = Math.round((total - sum) * 100) / 100;

        if (Math.abs(diff) < 0.01) {
            totalSpan.className = 'fw-bold text-success';
            diffSpan.innerHTML = `<span class="badge bg-success-lt">✓ {{ __('dashboard.groups.members.create.installments_sum_ok') }}</span>`;
        } else {
            totalSpan.className = 'fw-bold text-danger';
            const diffWord = diff > 0
                ? "{{ __('dashboard.groups.members.create.installments_sum_diff_short') }}"
                : "{{ __('dashboard.groups.members.create.installments_sum_diff_extra') }}";
            diffSpan.innerHTML = `<span class="badge bg-danger-lt">${diffWord} ${fmt(Math.abs(diff))}</span>`;
        }
    }

    // =========================================================
    // 7) الـ Submit validation
    // =========================================================
    document.getElementById('enroll-form').addEventListener('submit', function (e) {
        const errors = [];

        // ✅ (0) التحقق من اختيار الطالب
        const studentSelect = document.querySelector('select[name="student_id"]');
        if (!studentSelect || !studentSelect.value) {
            errors.push("{{ __('dashboard.groups.members.create.student_required') }}");
            studentSelect?.classList.add('is-invalid');
        } else {
            studentSelect?.classList.remove('is-invalid');
        }

        // ✅ (1) التحقق من الأقساط — دايماً شغال
        const amountInputs = document.querySelectorAll('.amount-input');
        if (amountInputs.length > 0) {
            const items = collectInstallments();
            const total = parseFloat(totalCostInput.value) || 0;

            // تحقق من تطابق عدد الأقساط
            const expectedCount = parseInt(installmentsCountInput.value) || 0;
            if (expectedCount > 0 && items.length !== expectedCount) {
                errors.push("{{ __('dashboard.groups.members.create.installments_count_mismatch') }}");
            }

            // أرقام المحاضرات
            items.forEach(it => {
                if (it.lectureRaw === '') {
                    errors.push(@json(__('dashboard.groups.members.create.installment_lecture_required')).replace(':index', it.index));
                    markError(it.lectureEl);
                } else if (isNaN(it.lecture) || it.lecture < 1 || it.lecture > totalLectures) {
                    errors.push(@json(__('dashboard.groups.members.create.installment_lecture_invalid'))
                        .replace(':index', it.index)
                        .replace(':lecture', it.lectureRaw)
                        .replace(':total', totalLectures));
                    markError(it.lectureEl);
                }
            });

            // التكرار
            const seen = {};
            items.forEach(it => {
                if (it.lecture !== null && !isNaN(it.lecture) && it.lecture >= 1 && it.lecture <= totalLectures) {
                    if (seen[it.lecture] !== undefined) {
                        errors.push(@json(__('dashboard.groups.members.create.installment_lecture_duplicate'))
                            .replace(':lecture', it.lecture)
                            .replace(':first', seen[it.lecture])
                            .replace(':second', it.index));
                        markError(it.lectureEl);
                    } else {
                        seen[it.lecture] = it.index;
                    }
                }
            });

            // الترتيب
            for (let i = 1; i < items.length; i++) {
                const a = items[i - 1].lecture, b = items[i].lecture;
                if (a !== null && b !== null && !isNaN(a) && !isNaN(b) &&
                    a >= 1 && a <= totalLectures && b >= 1 && b <= totalLectures && b <= a) {
                    errors.push(@json(__('dashboard.groups.members.create.installment_lecture_order'))
                        .replace(':first', i)
                        .replace(':lecture_a', a)
                        .replace(':second', i + 1)
                        .replace(':lecture_b', b));
                    markError(items[i].lectureEl);
                }
            }

            // المبالغ + المجموع
            let sum = 0, amountsOk = true;
            items.forEach(it => {
                if (it.amountRaw === '') {
                    errors.push(@json(__('dashboard.groups.members.create.installment_amount_required')).replace(':index', it.index));
                    markError(it.amountEl);
                    amountsOk = false;
                } else if (isNaN(it.amount)) {
                    errors.push(@json(__('dashboard.groups.members.create.installment_amount_invalid'))
                        .replace(':index', it.index)
                        .replace(':amount', it.amountRaw));
                    markError(it.amountEl);
                    amountsOk = false;
                } else if (it.amount < 0) {
                    errors.push(@json(__('dashboard.groups.members.create.installment_amount_negative'))
                        .replace(':index', it.index)
                        .replace(':amount', fmt(it.amount)));
                    markError(it.amountEl);
                    amountsOk = false;
                } else {
                    sum += it.amount;
                }
            });

            if (amountsOk) {
                sum = Math.round(sum * 100) / 100;
                const diff = Math.round((total - sum) * 100) / 100;
                if (Math.abs(diff) > 0.01) {
                    const diffWord = diff > 0
                        ? @json(__('dashboard.groups.members.create.installments_sum_diff_short'))
                        : @json(__('dashboard.groups.members.create.installments_sum_diff_extra'));
                    errors.push(@json(__('dashboard.groups.members.create.installments_sum_invalid'))
                        .replace(':sum', fmt(sum))
                        .replace(':total', fmt(total))
                        .replace(':diff', diffWord)
                        .replace(':amount', fmt(Math.abs(diff))));
                }
            }
        } else {
            errors.push("{{ __('dashboard.groups.members.create.installments_required') }}");
        }

        // ✅ عرض الأخطاء
        if (errors.length > 0) {
            e.preventDefault();

            const title = @json(__('dashboard.groups.members.create.installments_validation_title'));

            if (errors.length === 1) {
                showToast('error', title, errors[0], { timer: 0 });
            } else {
                const list = errors.map(err => `<li class="mb-1">${err}</li>`).join('');
                Swal.fire({
                    icon: 'error',
                    title: title,
                    html: `<ul class="text-start mb-0 ps-3">${list}</ul>`,
                    confirmButtonText: @json(__('dashboard.common.ok')),
                    confirmButtonColor: '#206bc4',
                    width: 600,
                    showCloseButton: true,
                });
            }

            const firstError = document.querySelector('.installment-error, .is-invalid');
            if (firstError) firstError.focus();
            return;
        }
    });

    // =========================================================
    // 8) باقي الـ UI
    // =========================================================
    const recordToggle = document.getElementById('record-payment-toggle');
    const paymentFields = document.getElementById('payment-fields');
    const paymentInputs = paymentFields.querySelectorAll('input, select, textarea');

    recordToggle.addEventListener('change', function () {
        paymentFields.classList.toggle('d-none', !this.checked);
        paymentInputs.forEach(input => input.disabled = !this.checked);
    });

    // ✅ Initialize من الـ old payment.amount
    if (oldPaymentAmount > 0) {
        recordToggle.checked = true;
        paymentFields.classList.remove('d-none');
        paymentInputs.forEach(input => input.disabled = false);
        updateRemainingHint();
    } else {
        paymentInputs.forEach(input => input.disabled = true);
    }

    document.getElementById('pay-full-btn').addEventListener('click', function () {
        document.getElementById('payment-amount').value = totalCostInput.value;
        updateRemainingHint();
    });
    document.getElementById('payment-amount').addEventListener('input', updateRemainingHint);

    function updateRemainingHint() {
        const finalTotal = parseFloat(totalCostInput.value) || 0;
        const paid = parseFloat(document.getElementById('payment-amount').value) || 0;
        const remaining = finalTotal - paid;
        const hint = document.getElementById('remaining-hint');
        hint.textContent = remaining > 0
            ? "{{ __('dashboard.groups.members.create.remaining') }}: " + fmt(remaining)
            : "{{ __('dashboard.groups.members.create.fully_paid') }}";
        hint.className = 'form-hint ' + (remaining > 0 ? 'text-warning' : 'text-success');
    }

    document.getElementById('receipt-image').addEventListener('change', function (e) {
        const file = e.target.files[0];
        const preview = document.getElementById('receipt-preview');
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
        } else {
            preview.classList.add('d-none');
        }
    });

    if (window.TomSelect) {
        new TomSelect('select[name="student_id"]', { create: false, sortField: 'text' });
    }

    // ✅ زر إعادة التوزيع
    const redistributeRow = document.getElementById('redistribute-row');
    const redistributeBtn = document.getElementById('redistribute-btn');

    if (redistributeBtn) {
        redistributeBtn.addEventListener('click', function () {
            const items = collectInstallments();
            const total = parseFloat(totalCostInput.value) || 0;
            if (items.length === 0 || total <= 0) return;

            const base = Math.floor((total / items.length) * 100) / 100;
            const remainder = +(total - base * items.length).toFixed(2);

            items.forEach((it, idx) => {
                const amount = idx === items.length - 1 ? +(base + remainder).toFixed(2) : base;
                it.amountEl.value = amount.toFixed(2);
            });

            updateInstallmentsTotal();
            markVisualErrors();
        });
    }

    function updateRedistributeVisibility() {
        const amountInputs = document.querySelectorAll('.amount-input');
        if (amountInputs.length === 0) {
            redistributeRow?.classList.add('d-none');
            return;
        }

        const total = parseFloat(totalCostInput.value) || 0;
        let sum = 0;
        amountInputs.forEach(inp => sum += parseFloat(inp.value) || 0);
        sum = Math.round(sum * 100) / 100;

        const diff = Math.round((total - sum) * 100) / 100;
        if (Math.abs(diff) > 0.01 && redistributeRow) {
            redistributeRow.classList.remove('d-none');
        } else if (redistributeRow) {
            redistributeRow.classList.add('d-none');
        }
    }

    const originalUpdateTotal = updateInstallmentsTotal;
    updateInstallmentsTotal = function () {
        originalUpdateTotal();
        updateRedistributeVisibility();
    };

    // ✅ توليد الجدول تلقائياً عند التحميل (قبل recalc)
    if (oldInstallments.length > 0) {
        installmentsCountInput.value = oldInstallments.length;
        generateTable(oldInstallments.length, oldInstallments);
    } else {
        const defaultCount = parseInt(installmentsCountInput.value) || 1;
        generateTable(defaultCount);
    }

    recalc();
});
</script>                                                                                                                                                                    
@endpush                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    