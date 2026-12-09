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
        @if (app()->getLocale() === 'ar')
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
        $basePrice = $pricing['base_price'];
        $autoDiscounts = collect($pricing['auto_discounts']);
        $autoDiscountTotal = $pricing['auto_total'];
    @endphp

    <form action="{{ route('dashboard.groups.members.store', $group) }}" method="POST" enctype="multipart/form-data"
        id="enroll-form" novalidate>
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
                            <select name="student_id" class="form-select @error('student_id') is-invalid @enderror"
                                required>
                                <option value="">{{ __('dashboard.groups.members.create.select_student') }}</option>
                                @foreach ($students as $student)
                                    <option value="{{ $student->id }}" @selected(old('student_id') == $student->id)>
                                        {{ $student->name }} — {{ $student->email }}
                                    </option>
                                @endforeach
                            </select>
                            @error('student_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if ($students->isEmpty())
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
                                <input type="text" class="form-control" value="{{ $group->delivery_mode->label() }}"
                                    disabled>
                            </div>
                        </div>

                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <label
                                    class="form-label required">{{ __('dashboard.groups.members.create.joined_date') }}</label>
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

                        <div class="mb-3">
                            <label class="form-label required">نوع التسجيل</label>
                            <div class="form-selectgroup">
                                <label class="form-selectgroup-item">
                                    <input type="radio" name="enrollment_type" value="group"
                                        class="form-selectgroup-input" @checked(old('enrollment_type', 'group') === 'group')>
                                    <span class="form-selectgroup-label">مجموعة</span>
                                </label>
                                <label class="form-selectgroup-item">
                                    <input type="radio" name="enrollment_type" value="private"
                                        class="form-selectgroup-input" @checked(old('enrollment_type') === 'private')>
                                    <span class="form-selectgroup-label">خصوصي (Private)</span>
                                </label>
                            </div>
                        </div>

                        <div id="private-price-box" class="mb-3 d-none">
                            <label class="form-label required">سعر الخصوصي</label>
                            <div class="input-group">
                                <input type="number" min="0.01" step="0.01" name="private_price"
                                    id="private-price" class="form-control @error('private_price') is-invalid @enderror"
                                    value="{{ old('private_price') }}">
                                <span class="input-group-text">EGP</span>
                            </div>
                            @error('private_price')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <table class="table table-vcenter card-table">
                            <tbody>
                                <tr>
                                    <td>
                                        {{ __('dashboard.groups.members.create.base_price') }}
                                        <span class="text-muted">({{ $group->delivery_mode->label() }})</span>
                                    </td>
                                    {{-- <td class="text-end fw-bold">{{ number_format($basePrice, 2) }}</td> --}}
                                    <td class="text-end fw-bold" data-base-price>{{ number_format($basePrice, 2) }}</td>
                                </tr>

                                @forelse($autoDiscounts as $discount)
                                    {{-- <tr> --}}
                                    <tr class="auto-discount-row">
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
                                    <tr class="auto-discount-row">
                                        <td colspan="2" class="text-muted">
                                            {{ __('dashboard.groups.members.create.no_automatic_discounts') }}</td>
                                    </tr>
                                @endforelse

                                <tr>
                                    <td>
                                        {{ __('dashboard.groups.members.create.extra_discount') }}
                                        <div class="form-hint">
                                            {{ __('dashboard.groups.members.create.optional_additional_discount') }}</div>
                                    </td>
                                    <td class="text-end" style="max-width:160px; margin-inline-start:auto;">
                                        <input type="number" min="0" step="0.01" id="manual-discount"
                                            name="manual_discount_amount" class="form-control text-end"
                                            value="{{ old('manual_discount_amount', 0) }}">
                                    </td>
                                </tr>
                                <tr class="border-top">
                                    <td class="fw-bold">{{ __('dashboard.groups.members.create.total_discount') }}</td>
                                    <td class="text-end fw-bold text-danger" data-total-discount>0.00</td>
                                </tr>
                                <tr>
                                    <td class="fs-3 fw-bold">{{ __('dashboard.groups.members.create.final_total') }}</td>
                                    <td class="text-end fs-3 fw-bold text-primary" data-final-total>
                                        {{ number_format($basePrice, 2) }}</td>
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
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 flex-shrink-0" width="20"
                                    height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 8h.01" />
                                    <path d="M11 12h1v4h1" />
                                </svg>
                                <div>
                                    <strong>{{ __('dashboard.groups.members.create.installment_info') }}:</strong>
                                    {{ __('dashboard.groups.members.create.installment_linked_to_lecture') }}
                                    <div class="mt-1 small text-muted">
                                        {{ __('dashboard.groups.members.create.max_installments') }}:
                                        {{ $maxInstallments }}
                                        — {{ __('dashboard.groups.members.create.total_lectures') }}: {{ $totalLectures }}
                                    </div>
                                </div>
                            </div>

                            {{-- عدد الأقساط + زر إنشاء الجدول --}}
                            <div class="mb-3">
                                <label
                                    class="form-label">{{ __('dashboard.groups.members.create.number_of_installments') }}</label>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="flex-grow-1 position-relative">
                                        <input type="number" min="1" max="{{ $maxInstallments }}"
                                            id="installments-count"
                                            class="form-control @error('installments_count') is-invalid @enderror"
                                            name="installments_count"
                                            value="{{ old('installments_count', min($installmentsDefault, $maxInstallments)) }}">
                                        @error('installments_count')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <button type="button" class="btn btn-primary flex-shrink-0"
                                        id="generate-schedule-btn">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="18"
                                            height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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
                                            <th style="width: 150px;">
                                                {{ __('dashboard.groups.members.create.lecture_number') }}</th>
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
                                                <button type="button" class="btn btn-sm btn-outline-primary"
                                                    id="redistribute-btn">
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

                        {{-- ✅ قسم الإيداع المبدئي في المحفظة --}}
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="record-payment-toggle"
                                @checked(old('payment.amount') && (float) old('payment.amount') > 0)>
                            <label class="form-check-label fw-bold text-primary" for="record-payment-toggle">
                                <x-icon name="wallet" class="icon icon-sm me-1" />
                                {{ __('dashboard.groups.members.create.add_initial_wallet_deposit') ?? 'إيداع مبلغ مبدئي في محفظة الطالب' }}
                            </label>
                        </div>

                        <div id="payment-fields"
                            class="{{ old('payment.amount') && (float) old('payment.amount') > 0 ? '' : 'd-none' }}">

                            {{-- رسالة توضيحية هامة --}}
                            <div class="alert alert-azure d-flex align-items-start mb-3" role="alert">
                                <x-icon name="info-circle" class="icon me-2 flex-shrink-0" />
                                <div class="small">
                                    <strong>تنويه:</strong> المبلغ المدخل هنا سيتم إضافته كرصيد في <strong>محفظة
                                        الطالب</strong> فقط.
                                    الأقساط ستظل بحالة "غير مدفوعة" (Pending) حتى تقوم بسدادها لاحقاً من رصيد المحفظة عبر
                                    صفحة الأقساط أو ملف الطالب.
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label
                                        class="form-label required">{{ __('dashboard.groups.members.create.deposit_amount') ?? 'مبلغ الإيداع' }}</label>
                                    <div class="input-group">
                                        <input type="number" min="0.01" step="0.01" name="payment[amount]"
                                            id="payment-amount" class="form-control" value="{{ old('payment.amount') }}"
                                            required>
                                        <span class="input-group-text">EGP</span>
                                    </div>
                                    <div class="form-hint text-muted" id="deposit-hint">أدخل المبلغ المراد إضافته لرصيد
                                        الطالب</div>
                                </div>

                                <div class="col-md-6">
                                    <label
                                        class="form-label required">{{ __('dashboard.groups.members.create.payment_method_select') ?? 'طريقة الإيداع' }}</label>
                                    <select name="payment[payment_method]" class="form-select" required>
                                        <option value="cash" @selected(old('payment.payment_method') === 'cash')>نقدي (Cash)</option>
                                        <option value="bank_transfer" @selected(old('payment.payment_method') === 'bank_transfer')>تحويل بنكي</option>
                                        <option value="instapay" @selected(old('payment.payment_method') === 'instapay')>إنستاباي (Instapay)</option>
                                        <option value="card" @selected(old('payment.payment_method') === 'card')>بطاقة ائتمان</option>
                                        <option value="other" @selected(old('payment.payment_method') === 'other')>أخرى</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label
                                        class="form-label">{{ __('dashboard.groups.members.create.payment_date') ?? 'تاريخ الإيداع' }}</label>
                                    <input type="date" name="payment[payment_date]" class="form-control"
                                        value="{{ old('payment.payment_date', now()->format('Y-m-d')) }}">
                                </div>

                                <div class="col-md-6">
                                    <label
                                        class="form-label">{{ __('dashboard.groups.members.create.transaction_id') ?? 'رقم المرجع / العملية' }}</label>
                                    <input type="text" name="payment[transaction_id]" class="form-control"
                                        value="{{ old('payment.transaction_id') }}" placeholder="اختياري">
                                </div>

                                <div class="col-12">
                                    <label
                                        class="form-label">{{ __('dashboard.groups.members.create.payment_notes') ?? 'ملاحظات' }}</label>
                                    <textarea name="payment[notes]" rows="2" class="form-control" placeholder="أي ملاحظات إضافية على الإيداع...">{{ old('payment.notes') }}</textarea>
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
                            {{-- <span>{{ number_format($basePrice, 2) }}</span> --}}
                            <span data-summary-base>{{ number_format($basePrice, 2) }}</span>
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
        document.addEventListener('DOMContentLoaded', function() {

            // =========================================================
            // Constants & Elements
            // =========================================================
            const groupBasePrice = {{ $basePrice }};
            const groupAutoDiscount = {{ $autoDiscountTotal }};
            const typeRadios = document.querySelectorAll('input[name="enrollment_type"]');
            const privateBox = document.getElementById('private-price-box');
            const privatePriceInput = document.getElementById('private-price');
            const totalLectures = {{ $totalLectures }};
            const maxInstallments = {{ $maxInstallments }};

            const manualDiscountInput = document.getElementById('manual-discount');
            const discountAmountInput = document.getElementById('discount_amount_input');
            const totalCostInput = document.getElementById('total_cost_input');
            const installmentsCountInput = document.getElementById('installments-count');
            const installmentsTbody = document.getElementById('installments-tbody');
            const installmentsTfoot = document.getElementById('installments-tfoot');
            const redistributeRow = document.getElementById('redistribute-row');
            const redistributeBtn = document.getElementById('redistribute-btn');
            const enrollForm = document.getElementById('enroll-form');

            const oldInstallments = @json(old('installments', []));
            const oldPaymentAmount = {{ (float) old('payment.amount', 0) }};

            // نصوص الترجمة
            const T = {
                noLecturesTitle: @json(__('dashboard.groups.members.create.no_lectures_title')),
                noLectures: @json(__('dashboard.groups.members.create.no_lectures')),
                exceedMaxTitle: @json(__('dashboard.groups.members.create.installments_exceed_max_title')),
                exceedMax: @json(__('dashboard.groups.members.create.installments_exceed_max', ['max' => $maxInstallments])),
                totalZeroTitle: @json(__('dashboard.groups.members.create.total_cost_zero_title')),
                totalZero: @json(__('dashboard.groups.members.create.total_cost_zero')),
                generatedTitle: @json(__('dashboard.groups.members.create.schedule_generated_title')),
                generated: @json(__('dashboard.groups.members.create.schedule_generated')),
                discountClampedTitle: @json(__('dashboard.groups.members.create.discount_clamped_title')),
                discountClamped: @json(__('dashboard.groups.members.create.discount_clamped')),
                sumOk: @json(__('dashboard.groups.members.create.installments_sum_ok')),
                sumShort: @json(__('dashboard.groups.members.create.installments_sum_diff_short')),
                sumExtra: @json(__('dashboard.groups.members.create.installments_sum_diff_extra')),
                studentRequired: @json(__('dashboard.groups.members.create.student_required')),
                countMismatch: @json(__('dashboard.groups.members.create.installments_count_mismatch')),
                lectureRequired: @json(__('dashboard.groups.members.create.installment_lecture_required')),
                lectureInvalid: @json(__('dashboard.groups.members.create.installment_lecture_invalid')),
                lectureDuplicate: @json(__('dashboard.groups.members.create.installment_lecture_duplicate')),
                lectureOrder: @json(__('dashboard.groups.members.create.installment_lecture_order')),
                amountRequired: @json(__('dashboard.groups.members.create.installment_amount_required')),
                amountInvalid: @json(__('dashboard.groups.members.create.installment_amount_invalid')),
                amountNegative: @json(__('dashboard.groups.members.create.installment_amount_negative')),
                sumInvalid: @json(__('dashboard.groups.members.create.installments_sum_invalid')),
                installmentsRequired: @json(__('dashboard.groups.members.create.installments_required')),
                depositAmountRequired: @json(__('dashboard.groups.members.create.deposit_amount_required')),
                depositHintDefault: @json(__('dashboard.groups.members.create.deposit_hint_default')),
                depositHintAmount: @json(__('dashboard.groups.members.create.deposit_hint_amount')),
                validationTitle: @json(__('dashboard.groups.members.create.installments_validation_title')),
                ok: @json(__('dashboard.common.ok')),
            };

            // =========================================================
            // Helpers
            // =========================================================
            function fmt(n) {
                return Number(n).toLocaleString(undefined, {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }

            function toast(type, title, msg, opts) {
                if (typeof showToast === 'function') {
                    showToast(type, title, msg, opts || {});
                } else if (window.Swal) {
                    Swal.fire({
                        icon: type,
                        title: title,
                        text: msg
                    });
                }
            }

            // الأقساط اختيارية لو مفيش محاضرات أو السعر النهائي صفر
            function installmentsOptional() {
                const total = parseFloat(totalCostInput.value) || 0;
                return totalLectures === 0 || total <= 0;
            }

            function isPrivate() {
                return document.querySelector('input[name="enrollment_type"]:checked').value === 'private';
            }

            // =========================================================
            // 1) حساب السعر النهائي
            // =========================================================

            function recalc() {
                const priv = isPrivate();
                const basePrice = priv ?
                    Math.max(0, parseFloat(privatePriceInput.value) || 0) :
                    groupBasePrice;
                const autoDiscountTotal = priv ? 0 : groupAutoDiscount;

                let manual = parseFloat(manualDiscountInput.value) || 0;
                if (manual < 0) manual = 0;

                // الخصم اليدوي مايعدّيش (السعر الأساسي - الخصومات التلقائية)
                const maxManual = Math.max(0, basePrice - autoDiscountTotal);
                if (manual > maxManual) {
                    manual = maxManual;
                    manualDiscountInput.value = maxManual.toFixed(2);
                    toast('info', T.discountClampedTitle, T.discountClamped, {
                        timer: 2500
                    });
                }

                const totalDiscount = autoDiscountTotal + manual;
                const finalTotal = Math.max(0, basePrice - totalDiscount);

                document.querySelector('[data-base-price]').textContent = fmt(basePrice);
                document.querySelector('[data-summary-base]').textContent = fmt(basePrice);
                document.querySelector('[data-total-discount]').textContent = fmt(totalDiscount);
                document.querySelector('[data-final-total]').textContent = fmt(finalTotal);
                document.querySelector('[data-summary-discount]').textContent = '-' + fmt(totalDiscount);
                document.querySelector('[data-summary-total]').textContent = fmt(finalTotal);

                discountAmountInput.value = totalDiscount.toFixed(2);
                totalCostInput.value = finalTotal.toFixed(2);

                updateInstallmentsTotal();
                markVisualErrors();
            }

            manualDiscountInput.addEventListener('input', recalc);

            function applyTypeUI() {
                const priv = isPrivate();
                privateBox.classList.toggle('d-none', !priv);
                document.querySelectorAll('.auto-discount-row').forEach(el => el.classList.toggle('d-none', priv));
            }

            function onPricingChanged() {
                recalc();
                generateTable(parseInt(installmentsCountInput.value) || 1);
            }

            typeRadios.forEach(r => r.addEventListener('change', function() {
                applyTypeUI();
                onPricingChanged();
            }));

            privatePriceInput.addEventListener('input', onPricingChanged);

            // =========================================================
            // 2) توليد الجدول
            // =========================================================
            function clearTable() {
                installmentsTbody.innerHTML = '';
                installmentsTfoot.classList.add('d-none');
                redistributeRow?.classList.add('d-none');
            }

            function generateTable(count, prefillData = []) {
                const total = parseFloat(totalCostInput.value) || 0;
                if (total <= 0 || totalLectures === 0) {
                    clearTable();
                    return;
                }

                count = Math.min(Math.max(1, count), maxInstallments);

                const base = Math.floor((total / count) * 100) / 100;
                const remainder = +(total - base * count).toFixed(2);

                installmentsTbody.innerHTML = '';
                installmentsTfoot.classList.remove('d-none');

                for (let i = 1; i <= count; i++) {
                    const amount = i === count ? +(base + remainder).toFixed(2) : base;
                    const lectureNumber = Math.min(1 + (i - 1) * 5, totalLectures);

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
                    installmentsTbody.appendChild(row);
                }

                updateInstallmentsTotal();
                markVisualErrors();
            }

            document.getElementById('generate-schedule-btn').addEventListener('click', function() {
                if (totalLectures === 0) {
                    toast('warning', T.noLecturesTitle, T.noLectures);
                    return;
                }

                const count = parseInt(installmentsCountInput.value) || 1;

                if (count > maxInstallments) {
                    installmentsCountInput.value = maxInstallments;
                    toast('warning', T.exceedMaxTitle, T.exceedMax);
                    return;
                }

                const total = parseFloat(totalCostInput.value) || 0;
                if (total <= 0) {
                    toast('info', T.totalZeroTitle, T.totalZero);
                    return;
                }

                generateTable(count);

                toast('success', T.generatedTitle, T.generated.replace(':count', count), {
                    timer: 3000
                });
            });

            // =========================================================
            // 3) Event Delegation على الجدول
            // =========================================================
            installmentsTbody.addEventListener('input', function(e) {
                if (e.target.classList.contains('lecture-input')) {
                    syncHiddenLecture(e.target);
                    markVisualErrors();
                } else if (e.target.classList.contains('amount-input')) {
                    updateInstallmentsTotal();
                    markVisualErrors();
                }
            });

            installmentsTbody.addEventListener('keydown', function(e) {
                if (e.key !== 'Enter') return;

                if (e.target.classList.contains('lecture-input')) {
                    e.preventDefault();
                    e.target.closest('tr').querySelector('.amount-input')?.focus();
                } else if (e.target.classList.contains('amount-input')) {
                    e.preventDefault();
                    const nextRow = e.target.closest('tr').nextElementSibling;
                    if (nextRow) {
                        nextRow.querySelector('.lecture-input')?.focus();
                    } else {
                        enrollForm.querySelector('button[type="submit"]')?.focus();
                    }
                }
            });

            function syncHiddenLecture(input) {
                const hidden = input.closest('tr').querySelector('.lecture-number-input');
                const val = parseInt(input.value, 10);
                hidden.value = isNaN(val) ? '' : val;
            }

            // =========================================================
            // 4) قراءة الأقساط
            // =========================================================
            function collectInstallments() {
                const rows = installmentsTbody.querySelectorAll('tr');
                const items = [];
                rows.forEach((row, idx) => {
                    const lectureEl = row.querySelector('.lecture-input');
                    const amountEl = row.querySelector('.amount-input');
                    if (!lectureEl || !amountEl) return;
                    const lectureRaw = lectureEl.value.trim();
                    const amountRaw = amountEl.value.trim();
                    items.push({
                        index: idx + 1,
                        lectureRaw,
                        amountRaw,
                        lecture: lectureRaw === '' ? null : parseInt(lectureRaw, 10),
                        amount: amountRaw === '' ? null : parseFloat(amountRaw),
                        lectureEl,
                        amountEl,
                    });
                });
                return items;
            }

            // =========================================================
            // 5) الإشارة البصرية للأخطاء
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
                        if (it.lecture < 1 || (totalLectures > 0 && it.lecture > totalLectures)) {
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
                    const a = items[i - 1].lecture;
                    const b = items[i].lecture;
                    if (a !== null && b !== null && !isNaN(a) && !isNaN(b) && b <= a) {
                        markError(items[i].lectureEl);
                    }
                }
            }

            // =========================================================
            // 6) تحديث المجموع + زر إعادة التوزيع
            // =========================================================
            function updateInstallmentsTotal() {
                const amountInputs = document.querySelectorAll('.amount-input');
                const total = parseFloat(totalCostInput.value) || 0;

                if (amountInputs.length === 0) {
                    installmentsTfoot.classList.add('d-none');
                    redistributeRow?.classList.add('d-none');
                    return;
                }

                installmentsTfoot.classList.remove('d-none');

                let sum = 0;
                amountInputs.forEach(inp => sum += parseFloat(inp.value) || 0);
                sum = Math.round(sum * 100) / 100;

                const totalSpan = document.getElementById('installments-total');
                const diffSpan = document.getElementById('installments-diff');
                totalSpan.textContent = fmt(sum);

                const diff = Math.round((total - sum) * 100) / 100;

                if (Math.abs(diff) < 0.01) {
                    totalSpan.className = 'fw-bold text-success';
                    diffSpan.innerHTML = `<span class="badge bg-success-lt">✓ ${T.sumOk}</span>`;
                    redistributeRow?.classList.add('d-none');
                } else {
                    totalSpan.className = 'fw-bold text-danger';
                    const diffWord = diff > 0 ? T.sumShort : T.sumExtra;
                    diffSpan.innerHTML =
                        `<span class="badge bg-danger-lt">${diffWord} ${fmt(Math.abs(diff))}</span>`;
                    redistributeRow?.classList.remove('d-none');
                }
            }

            if (redistributeBtn) {
                redistributeBtn.addEventListener('click', function() {
                    const items = collectInstallments();
                    const total = parseFloat(totalCostInput.value) || 0;
                    if (items.length === 0 || total <= 0) return;

                    const base = Math.floor((total / items.length) * 100) / 100;
                    const remainder = +(total - base * items.length).toFixed(2);

                    items.forEach((it, idx) => {
                        const amount = idx === items.length - 1 ? +(base + remainder).toFixed(2) :
                            base;
                        it.amountEl.value = amount.toFixed(2);
                    });

                    updateInstallmentsTotal();
                    markVisualErrors();
                });
            }

            // =========================================================
            // 7) Submit validation
            // =========================================================
            enrollForm.addEventListener('submit', function(e) {
                const errors = [];

                // (0) الطالب
                const studentSelect = document.querySelector('select[name="student_id"]');
                if (!studentSelect || !studentSelect.value) {
                    errors.push(T.studentRequired);
                    studentSelect?.classList.add('is-invalid');
                } else {
                    studentSelect.classList.remove('is-invalid');
                }

                // (1) الأقساط
                const items = collectInstallments();
                const total = parseFloat(totalCostInput.value) || 0;

                if (items.length > 0) {
                    const expectedCount = parseInt(installmentsCountInput.value) || 0;
                    if (expectedCount > 0 && items.length !== expectedCount) {
                        errors.push(T.countMismatch);
                    }

                    // أرقام المحاضرات
                    items.forEach(it => {
                        if (it.lectureRaw === '') {
                            errors.push(T.lectureRequired.replace(':index', it.index));
                            markError(it.lectureEl);
                        } else if (isNaN(it.lecture) || it.lecture < 1 || it.lecture >
                            totalLectures) {
                            errors.push(T.lectureInvalid
                                .replace(':index', it.index)
                                .replace(':lecture', it.lectureRaw)
                                .replace(':total', totalLectures));
                            markError(it.lectureEl);
                        }
                    });

                    // التكرار
                    const seen = {};
                    items.forEach(it => {
                        if (it.lecture !== null && !isNaN(it.lecture) && it.lecture >= 1 &&
                            it.lecture <= totalLectures) {
                            if (seen[it.lecture] !== undefined) {
                                errors.push(T.lectureDuplicate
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
                        const a = items[i - 1].lecture;
                        const b = items[i].lecture;
                        if (a !== null && b !== null && !isNaN(a) && !isNaN(b) &&
                            a >= 1 && a <= totalLectures && b >= 1 && b <= totalLectures && b <= a) {
                            errors.push(T.lectureOrder
                                .replace(':first', i)
                                .replace(':lecture_a', a)
                                .replace(':second', i + 1)
                                .replace(':lecture_b', b));
                            markError(items[i].lectureEl);
                        }
                    }

                    // المبالغ + المجموع
                    let sum = 0;
                    let amountsOk = true;
                    items.forEach(it => {
                        if (it.amountRaw === '') {
                            errors.push(T.amountRequired.replace(':index', it.index));
                            markError(it.amountEl);
                            amountsOk = false;
                        } else if (isNaN(it.amount)) {
                            errors.push(T.amountInvalid
                                .replace(':index', it.index)
                                .replace(':amount', it.amountRaw));
                            markError(it.amountEl);
                            amountsOk = false;
                        } else if (it.amount < 0) {
                            errors.push(T.amountNegative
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
                            errors.push(T.sumInvalid
                                .replace(':sum', fmt(sum))
                                .replace(':total', fmt(total))
                                .replace(':diff', diff > 0 ? T.sumShort : T.sumExtra)
                                .replace(':amount', fmt(Math.abs(diff))));
                        }
                    }
                } else if (!installmentsOptional()) {
                    errors.push(T.installmentsRequired);
                }

                // (2) الإيداع المبدئي
                if (recordToggle.checked) {
                    const dep = parseFloat(paymentAmountInput.value) || 0;
                    if (dep <= 0) {
                        errors.push(T.depositAmountRequired);
                        paymentAmountInput.classList.add('is-invalid');
                    } else {
                        paymentAmountInput.classList.remove('is-invalid');
                    }
                }

                // عرض الأخطاء
                if (errors.length > 0) {
                    e.preventDefault();

                    if (errors.length === 1) {
                        toast('error', T.validationTitle, errors[0], {
                            timer: 0
                        });
                    } else if (window.Swal) {
                        const list = errors.map(err => `<li class="mb-1">${err}</li>`).join('');
                        Swal.fire({
                            icon: 'error',
                            title: T.validationTitle,
                            html: `<ul class="text-start mb-0 ps-3">${list}</ul>`,
                            confirmButtonText: T.ok,
                            confirmButtonColor: '#206bc4',
                            width: 600,
                            showCloseButton: true,
                        });
                    }

                    const firstError = document.querySelector('.installment-error, .is-invalid');
                    if (firstError) firstError.focus();
                }
            });

            // =========================================================
            // 8) الإيداع المبدئي
            // =========================================================
            const recordToggle = document.getElementById('record-payment-toggle');
            const paymentFields = document.getElementById('payment-fields');
            const paymentInputs = paymentFields.querySelectorAll('input, select, textarea');
            const paymentAmountInput = document.getElementById('payment-amount');
            const depositHint = document.getElementById('deposit-hint');

            function setPaymentEnabled(enabled) {
                paymentFields.classList.toggle('d-none', !enabled);
                paymentInputs.forEach(input => {
                    input.disabled = !enabled;
                    const isRequiredField = input.id === 'payment-amount' ||
                        input.name === 'payment[payment_method]';
                    if (enabled && isRequiredField) {
                        input.setAttribute('required', 'required');
                    } else {
                        input.removeAttribute('required');
                    }
                });
                if (enabled) updateDepositHint();
            }

            function updateDepositHint() {
                const amount = parseFloat(paymentAmountInput.value) || 0;
                if (amount > 0) {
                    depositHint.textContent = T.depositHintAmount.replace(':amount', amount.toFixed(2));
                    depositHint.className = 'form-hint text-success fw-bold';
                } else {
                    depositHint.textContent = T.depositHintDefault;
                    depositHint.className = 'form-hint text-muted';
                }
            }

            recordToggle.addEventListener('change', function() {
                setPaymentEnabled(this.checked);
            });

            paymentAmountInput.addEventListener('input', updateDepositHint);

            // الحالة الابتدائية
            if (oldPaymentAmount > 0) {
                recordToggle.checked = true;
            }
            setPaymentEnabled(recordToggle.checked);

            // =========================================================
            // 9) TomSelect
            // =========================================================
            if (window.TomSelect) {
                new TomSelect('select[name="student_id"]', {
                    create: false,
                    sortField: 'text'
                });
            }

            // =========================================================
            // 10) التهيئة الأولية
            // recalc الأول عشان totalCostInput يتملى، وبعدين نولّد الجدول
            // =========================================================
            applyTypeUI();
            recalc();

            if (oldInstallments.length > 0) {
                installmentsCountInput.value = oldInstallments.length;
                generateTable(oldInstallments.length, oldInstallments);
            } else {
                generateTable(parseInt(installmentsCountInput.value) || 1);
            }
        });
    </script>
@endpush
