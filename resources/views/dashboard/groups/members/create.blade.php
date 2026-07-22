{{-- resources/views/dashboard/groups/members/create.blade.php --}}
@extends('layouts.app')

@section('page-pretitle', $group->course->title ?? '')
@section('page-title', __('Enroll Student'))

@section('page-header')
    <!---->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.groups.members.index', $group) }}" class="btn btn-link">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="20" height="20" viewBox="0 0 24 24"
            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
            <path d="M5 12l14 0" />
            <path d="M5 12l6 6" />
            <path d="M5 12l6 -6" />
        </svg>
        {{ __('Back to Members') }}
    </a>
@endsection

@section('content')
    @php
        // 1. الحصول على السعر الأساسي من وضع التسليم
        $deliveryMode = $group->course->deliveryModes->firstWhere('mode', $group->delivery_mode);
        $basePrice = $deliveryMode->price ?? 0;
        $installmentsDefault = $deliveryMode->installments_count ?? 1;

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
                'source' => __('Course'),
                'reason' => $discount->reason ?? __('Course discount'),
                'type' => $getDiscountType($discount->type),
                'value' => (float) $discount->value,
            ]);
        }

        // خصومات المجموعة
        foreach ($group->discounts->filter($isActiveDiscount) as $discount) {
            $autoDiscounts->push([
                'source' => __('Group'),
                'reason' => $discount->reason ?? __('Group discount'),
                'type' => $getDiscountType($discount->type),
                'value' => (float) $discount->value,
            ]);
        }

        // 5. حساب إجمالي الخصومات التلقائية
        // ✅ كل خصم يُحسب على السعر الأصلي ثم يُجمعوا
        $autoDiscountTotal = $autoDiscounts->sum(function ($d) use ($basePrice) {
            if ($d['type'] === 'percentage') {
                return round($basePrice * ($d['value'] / 100), 2);
            }
            return (float) $d['value'];
        });
        // ✅ التأكد من أن الخصم لا يتجاوز السعر الأساسي
        $autoDiscountTotal = min($autoDiscountTotal, $basePrice);
    @endphp

    <form action="{{ route('dashboard.groups.members.store', $group) }}" method="POST" enctype="multipart/form-data" id="enroll-form">
        @csrf

        <div class="row row-cards">
            <div class="col-lg-8">

                <!-- Student & group details -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('Student & Course Details') }}</h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label required">{{ __('Student') }}</label>
                            <select name="student_id" class="form-select @error('student_id') is-invalid @enderror" required>
                                <option value="">{{ __('Select a student...') }}</option>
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
                                    {{ __('No eligible students found. Make sure the student is active and not already enrolled in this group.') }}
                                </div>
                            @endif
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">{{ __('Course') }}</label>
                                <input type="text" class="form-control" value="{{ $group->course->title }}" disabled>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">{{ __('Group Code') }}</label>
                                <input type="text" class="form-control" value="{{ $group->code }}" disabled>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">{{ __('Delivery Mode') }}</label>
                                <input type="text" class="form-control" value="{{ ucfirst($group->delivery_mode) }}" disabled>
                            </div>
                        </div>

                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <label class="form-label required">{{ __('Joined Date') }}</label>
                                <input type="date" name="joined_at"
                                    class="form-control @error('joined_at') is-invalid @enderror"
                                    value="{{ old('joined_at', now()->format('Y-m-d')) }}" required>
                                @error('joined_at')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">{{ __('Notes') }}</label>
                                <input type="text" name="notes" class="form-control" value="{{ old('notes') }}">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pricing & discounts -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('Pricing & Discounts') }}</h3>
                    </div>
                    <div class="card-body">
                        <table class="table table-vcenter card-table">
                            <tbody>
                                <tr>
                                    <td>
                                        {{ __('Base Price') }}
                                        <span class="text-muted">({{ ucfirst($group->delivery_mode) }})</span>
                                    </td>
                                    <td class="text-end fw-bold">{{ number_format($basePrice, 2) }}</td>
                                </tr>

                                @forelse($autoDiscounts as $discount)
                                    <tr>
                                        <td>
                                            <span class="badge bg-success-lt me-1">{{ $discount['source'] }}</span>
                                            {{ $discount['reason'] }}
                                            <span class="text-muted">
                                                
                                                ({{ $discount['type'] === 'percentage' ? $discount['value'] . '%' : number_format($discount['value'], 2) . ' ' . __('Fixed') }})
                                            </span>
                                        </td>
                                        <td class="text-end text-success">
                                            -{{ number_format($discount['type'] === 'percentage' ? round($basePrice * ($discount['value'] / 100), 2) : $discount['value'], 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-muted">{{ __('No automatic discounts applied.') }}</td>
                                    </tr>
                                @endforelse

                                <tr>
                                    <td>
                                        {{ __('Extra Discount') }}
                                        <div class="form-hint">{{ __('Optional additional discount added at enrollment') }}</div>
                                    </td>
                                    <td class="text-end" style="max-width:160px; margin-inline-start:auto;">
                                        <input type="number" min="0" step="0.01" id="manual-discount" name="manual_discount_amount"
                                            class="form-control text-end" value="{{ old('manual_discount_amount', 0) }}">
                                    </td>
                                </tr>
                                <tr class="border-top">
                                    <td class="fw-bold">{{ __('Total Discount') }}</td>
                                    <td class="text-end fw-bold text-danger" data-total-discount>0.00</td>
                                </tr>
                                <tr>
                                    <td class="fs-3 fw-bold">{{ __('Final Total') }}</td>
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
                        <h3 class="card-title">{{ __('Payment Plan') }}</h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label required">{{ __('Payment Method') }}</label>
                            <div class="form-selectgroup">
                                <label class="form-selectgroup-item">
                                    <input type="radio" name="payment_method" value="full"
                                        class="form-selectgroup-input" id="pm-full"
                                        {{ old('payment_method', 'full') === 'full' ? 'checked' : '' }}>
                                    <span class="form-selectgroup-label">{{ __('Pay in Full') }}</span>
                                </label>
                                <label class="form-selectgroup-item">
                                    <input type="radio" name="payment_method" value="installments"
                                        class="form-selectgroup-input" id="pm-installments"
                                        {{ old('payment_method') === 'installments' ? 'checked' : '' }}>
                                    <span class="form-selectgroup-label">{{ __('Installments') }}</span>
                                </label>
                            </div>
                            @error('payment_method')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div id="installments-section" class="d-none">
                            <div class="row g-3 align-items-end mb-3">
                                <div class="col-md-4">
                                    <label class="form-label">{{ __('Number of Installments') }}</label>
                                    <input type="number" min="1" max="36" id="installments-count" class="form-control" name="installments_count"
                                        value="{{ old('installments_count', $installmentsDefault) }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">{{ __('First Due Date') }}</label>
                                    <input type="date" id="first-due-date" class="form-control"
                                        value="{{ old('first_due_date', now()->addMonth()->format('Y-m-d')) }}">
                                </div>
                                <div class="col-md-4">
                                    <button type="button" class="btn btn-outline-primary w-100" id="generate-schedule-btn">
                                        {{ __('Generate Schedule') }}
                                    </button>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-vcenter">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>{{ __('Due Date') }}</th>
                                            <th>{{ __('Amount') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody id="installments-tbody">
                                        <tr>
                                            <td colspan="3" class="text-muted text-center">
                                                {{ __('Click "Generate Schedule" to build the installment plan') }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            @error('installments')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>

                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="record-payment-toggle">
                            <label class="form-check-label" for="record-payment-toggle">
                                {{ __('Record a payment received now') }}
                            </label>
                        </div>

                        <div id="payment-fields" class="d-none">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">{{ __('Amount Paid') }}</label>
                                    <div class="input-group">
                                        <input type="number" min="0" step="0.01" name="payment[amount]"
                                            id="payment-amount" class="form-control">
                                        <button type="button" class="btn btn-outline-secondary" id="pay-full-btn">
                                            {{ __('Full Amount') }}
                                        </button>
                                    </div>
                                    <div class="form-hint" id="remaining-hint"></div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">{{ __('Payment Date') }}</label>
                                    <input type="date" name="payment[payment_date]" class="form-control"
                                        value="{{ now()->format('Y-m-d') }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">{{ __('Payment Method') }}</label>
                                    <select name="payment[payment_method]" class="form-select">
                                        <option value="cash">{{ __('Cash') }}</option>
                                        <option value="bank_transfer">{{ __('Bank Transfer') }}</option>
                                        <option value="instapay">{{ __('InstaPay') }}</option>
                                        <option value="card">{{ __('Card') }}</option>
                                        <option value="other">{{ __('Other') }}</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('Transaction ID') }}</label>
                                    <input type="text" name="payment[transaction_id]" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('Receipt Image') }}</label>
                                    <input type="file" name="payment[receipt_image]" id="receipt-image"
                                        accept="image/*" class="form-control">
                                </div>
                                <div class="col-12">
                                    <img id="receipt-preview" class="img-thumbnail mt-2 d-none" style="max-height:150px;">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">{{ __('Payment Notes') }}</label>
                                    <textarea name="payment[notes]" rows="2" class="form-control"></textarea>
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
                        <h3 class="card-title">{{ __('Summary') }}</h3>
                    </div>
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">{{ __('Base Price') }}</span>
                            <span>{{ number_format($basePrice, 2) }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">{{ __('Discount') }}</span>
                            <span class="text-danger" data-summary-discount>-0.00</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between fs-4 fw-bold">
                            <span>{{ __('Total') }}</span>
                            <span class="text-primary" data-summary-total>{{ number_format($basePrice, 2) }}</span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary w-100">
                            {{ __('Enroll Student') }}
                        </button>
                        <a href="{{ route('dashboard.groups.members.index', $group) }}" class="btn btn-link w-100 mt-1">
                            {{ __('Cancel') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const basePrice = {{ $basePrice }};
            const autoDiscountTotal = {{ $autoDiscountTotal }};

            const manualDiscountInput = document.getElementById('manual-discount');
            const discountAmountInput = document.getElementById('discount_amount_input');
            const totalCostInput = document.getElementById('total_cost_input');

            function fmt(n) {
                return n.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            }

            function recalc() {
                // 1. الحصول على الخصم اليدوي (Extra Discount)
                let manual = parseFloat(manualDiscountInput.value) || 0;
                if (manual < 0) manual = 0;

                // 2. حساب إجمالي الخصومات (تلقائي + يدوي)
                let totalDiscount = autoDiscountTotal + manual;
                
                // 3. التأكد من أن الخصم لا يتجاوز السعر الأساسي
                if (totalDiscount > basePrice) {
                    totalDiscount = basePrice;
                    // تنبيه المستخدم إذا حاول إدخال خصم أكبر من السعر
                    if (manual > 0) {
                        manualDiscountInput.value = (basePrice - autoDiscountTotal).toFixed(2);
                    }
                }

                // 4. حساب السعر النهائي
                const finalTotal = basePrice - totalDiscount;

                // 5. تحديث الواجهة
                document.querySelector('[data-total-discount]').textContent = fmt(totalDiscount);
                document.querySelector('[data-final-total]').textContent = fmt(finalTotal);
                document.querySelector('[data-summary-discount]').textContent = '-' + fmt(totalDiscount);
                document.querySelector('[data-summary-total]').textContent = fmt(finalTotal);

                // 6. تحديث الحقول المخفية لإرسالها للخادم
                discountAmountInput.value = totalDiscount.toFixed(2);
                totalCostInput.value = finalTotal.toFixed(2);

                // 7. تحديثHint المبلغ المتبقي
                updateRemainingHint();
            }

            manualDiscountInput.addEventListener('input', recalc);

            // Toggle installments section
            const installmentsSection = document.getElementById('installments-section');
            document.querySelectorAll('input[name="payment_method"]').forEach(function (radio) {
                radio.addEventListener('change', function () {
                    installmentsSection.classList.toggle('d-none', this.value !== 'installments');
                });
            });
            installmentsSection.classList.toggle('d-none', !document.getElementById('pm-installments').checked);

            // Generate installments schedule
            document.getElementById('generate-schedule-btn').addEventListener('click', function () {
                const count = parseInt(document.getElementById('installments-count').value) || 1;
                const firstDate = document.getElementById('first-due-date').value;
                const total = parseFloat(totalCostInput.value) || 0;

                if (!firstDate) {
                    alert("{{ __('Please choose the first due date') }}");
                    return;
                }

                const base = Math.floor((total / count) * 100) / 100;
                const remainder = +(total - base * count).toFixed(2);

                const tbody = document.getElementById('installments-tbody');
                tbody.innerHTML = '';

                let date = new Date(firstDate);

                for (let i = 1; i <= count; i++) {
                    const amount = i === count ? +(base + remainder).toFixed(2) : base;
                    const dateStr = date.toISOString().slice(0, 10);

                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${i}<input type="hidden" name="installments[${i - 1}][installment_number]" value="${i}"></td>
                        <td><input type="date" name="installments[${i - 1}][due_date]" class="form-control form-control-sm" value="${dateStr}"></td>
                        <td><input type="number" step="0.01" name="installments[${i - 1}][amount]" class="form-control form-control-sm" value="${amount.toFixed(2)}"></td>
                    `;
                    tbody.appendChild(row);

                    date.setMonth(date.getMonth() + 1);
                }
            });

            // Record payment toggle
            // const recordToggle = document.getElementById('record-payment-toggle');
            // const paymentFields = document.getElementById('payment-fields');
            // recordToggle.addEventListener('change', function () {
            //     paymentFields.classList.toggle('d-none', !this.checked);
            // });
            // Record payment toggle
            const recordToggle = document.getElementById('record-payment-toggle');
            const paymentFields = document.getElementById('payment-fields');
            const paymentInputs = paymentFields.querySelectorAll('input, select, textarea');

            recordToggle.addEventListener('change', function () {
                paymentFields.classList.toggle('d-none', !this.checked);
                paymentInputs.forEach(input => {
                    input.disabled = !this.checked;
                });
            });

            // نفّذ الحالة الابتدائية عند تحميل الصفحة (الحقول تبدأ معطّلة لأن الـ toggle مش مفعّل بالـ default)
            paymentInputs.forEach(input => {
                input.disabled = !recordToggle.checked;
            });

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
                    ? "{{ __('Remaining') }}: " + fmt(remaining)
                    : "{{ __('Fully Paid') }}";
                hint.className = 'form-hint ' + (remaining > 0 ? 'text-warning' : 'text-success');
            }

            // Receipt preview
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

            // Optional: searchable student select if Tom Select is loaded in the project
            if (window.TomSelect) {
                new TomSelect('select[name="student_id"]', { create: false, sortField: 'text' });
            }

            recalc();
        });
    </script>
@endpush