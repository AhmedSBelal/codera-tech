{{-- resources/views/dashboard/installments/partials/_modals_and_scripts.blade.php --}}

{{-- <!-- ════════════════════════════════════════════════════
      View Installment Modal
════════════════════════════════════════════════════ -->
@can(\App\Enums\Permission::VIEW_INSTALLMENTS->value)
    <div class="modal modal-blur fade" id="view-installment-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <x-icon name="eye" class="icon me-2" />
                        {{ __('dashboard.installment.index.installment_details') ?? 'Installment Details' }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Student Info -->
                    <div class="d-flex align-items-center mb-4 p-3 bg-light-lt rounded">
                        <div class="avatar avatar-lg me-3 bg-primary-lt text-primary">
                            <x-icon name="user" class="icon" />
                        </div>
                        <div>
                            <h5 class="mb-1" id="view-student-name">-</h5>
                            <div class="text-muted" id="view-student-email">-</div>
                            <span class="badge bg-azure-lt text-azure mt-1" id="view-group-name">-</span>
                        </div>
                    </div>

                    <!-- Amounts -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <div class="p-3 bg-light-lt rounded">
                                <div class="text-muted small mb-1">{{ __('dashboard.installment.index.due_amount') }}</div>
                                <div class="fw-bold" id="view-due-amount">0</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 bg-light-lt rounded">
                                <div class="text-muted small mb-1">
                                    {{ __('dashboard.installment.index.paid_amount') ?? 'Paid' }}</div>
                                <div class="fw-bold text-success" id="view-paid-amount">0</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 bg-light-lt rounded">
                                <div class="text-muted small mb-1">
                                    {{ __('dashboard.installment.index.remaining_amount') ?? 'Remaining' }}</div>
                                <div class="fw-bold text-danger" id="view-remaining-amount">0</div>
                            </div>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="mb-4">
                        <div class="text-muted small mb-2">{{ __('dashboard.installment.index.status') }}</div>
                        <div id="view-status"></div>
                    </div>

                    <!-- Payments History -->
                    <div class="mb-4">
                        <div class="text-muted small mb-2">
                            {{ __('dashboard.installment.index.payments_history') ?? 'Payments History' }}
                        </div>
                        <div class="table-responsive">
                            <table class="table table-sm table-vcenter">
                                <thead>
                                    <tr>
                                        <th>{{ __('dashboard.installment.index.paid_date') }}</th>
                                        <th>{{ __('dashboard.installment.index.due_amount') }}</th>
                                        <th>{{ __('dashboard.installment.index.payment_log') }}</th>
                                        <th>{{ __('dashboard.installment.index.notes') }}</th>
                                        <th>إجراء</th>
                                    </tr>
                                </thead>
                                <tbody id="view-payments-body">
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">-</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Dates -->
                    <div class="row border-top pt-3">
                        <!-- الاستحقاق (المحاضرة) -->
                        <div class="col-md-4">
                            <div class="text-muted small">
                                {{ __('dashboard.installment.index.due_lecture') ?? 'الاستحقاق (المحاضرة)' }}</div>
                            <div class="fw-bold text-primary" id="view-due-lecture">-</div>
                        </div>

                        <!-- تاريخ الاستحقاق -->
                        <div class="col-md-4">
                            <div class="text-muted small">{{ __('dashboard.installment.index.due_date') }}</div>
                            <div class="fw-bold" id="view-due-date">-</div>
                        </div>

                        <!-- تاريخ الدفع -->
                        <div class="col-md-4">
                            <div class="text-muted small">{{ __('dashboard.installment.index.paid_date') }}</div>
                            <div class="fw-bold text-success" id="view-paid-date">-</div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary ms-auto" id="btn-edit-installment">
                        <x-icon name="edit" class="icon me-1" /> تعديل التواريخ
                    </button>
                    <button type="button" class="btn btn-ghost-secondary" data-bs-dismiss="modal">
                        {{ __('dashboard.installment.index.close') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
@endcan

<!-- ════════════════════════════════════════════════════
      Add Payment Modal
════════════════════════════════════════════════════ -->
@can(\App\Enums\Permission::EDIT_INSTALLMENTS->value)
    <div class="modal modal-blur fade" id="add-payment-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form id="add-payment-form" method="POST" action="#">
                    @csrf
                    @method('PATCH')

                    <div class="modal-header">
                        <h5 class="modal-title">
                            <x-icon name="wallet" class="icon me-2" />
                            {{ __('dashboard.installment.index.pay_from_wallet') }}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <input type="hidden" id="paymentInstallmentId" name="installment_id">

                        <!-- تنبيه -->
                        <div class="alert alert-warning" role="alert">
                            <x-icon name="alert-triangle" class="icon me-1" />
                            {{ __('dashboard.installment.index.wallet_deduction_warning') }}
                        </div>

                        <!-- معلومات الرصيد والقسط -->
                        <div class="row mb-4">
                            <div class="col-6">
                                <div class="p-3 bg-light-lt rounded text-center">
                                    <div class="text-muted small mb-1">
                                        {{ __('dashboard.installment.index.wallet_balance') }}</div>
                                    <div class="fw-bold fs-3 text-success" id="walletBalanceLabel">0.00</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 bg-light-lt rounded text-center">
                                    <div class="text-muted small mb-1">
                                        {{ __('dashboard.installment.index.remaining_installment') }}</div>
                                    <div class="fw-bold fs-3 text-danger" id="remainingAmountLabel">0.00</div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="amount" class="form-label required">
                                {{ __('dashboard.installment.index.amount_to_pay') }}
                            </label>
                            <input type="number" step="0.01" min="1" class="form-control form-control-lg"
                                id="amount" name="amount" required>
                            <div class="form-text text-muted mt-1" id="maxAmountHint">
                                {{ __('dashboard.installment.index.max_payment') }}: 0.00</div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="payment_date"
                                    class="form-label required">{{ __('dashboard.installment.index.payment_date') }}</label>
                                <input type="date" class="form-control" id="payment_date" name="payment_date"
                                    required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="payment_notes"
                                class="form-label">{{ __('dashboard.installment.index.notes') }}</label>
                            <textarea class="form-control" id="payment_notes" name="notes" rows="2"></textarea>
                        </div>

                        <div class="text-muted small text-center">
                            {{ __('dashboard.installment.index.recorded_by_notice') }}
                            <strong>{{ auth()->user()->name }}</strong>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-ghost-secondary" data-bs-dismiss="modal">
                            {{ __('dashboard.installment.index.cancel') }}
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <x-icon name="check" class="icon me-2" />
                            {{ __('dashboard.installment.index.save_payment') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endcan


<div class="modal modal-blur fade" id="edit-installment-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <form id="edit-installment-form">
                @csrf
                @method('PATCH')
                <div class="modal-header">
                    <h5 class="modal-title">تعديل استحقاق القسط</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="edit-installment-id">
                    <div class="mb-3">
                        <label class="form-label">تاريخ الاستحقاق</label>
                        <input type="date" class="form-control" id="edit-due-date" name="due_date">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">رقم المحاضرة</label>
                        <input type="number" class="form-control" id="edit-lecture-number"
                            name="due_on_lecture_number">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-ghost-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Hidden trigger buttons -->
@can(\App\Enums\Permission::VIEW_INSTALLMENTS->value)
    <button type="button" class="d-none" id="viewInstallmentModalTrigger" data-bs-toggle="modal"
        data-bs-target="#view-installment-modal"></button>
@endcan

@can(\App\Enums\Permission::EDIT_INSTALLMENTS->value)
    <button type="button" class="d-none" id="addPaymentModalTrigger" data-bs-toggle="modal"
        data-bs-target="#add-payment-modal"></button>
@endcan

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const statusColors = {
                pending: 'warning',
                paid: 'success',
                overdue: 'danger',
                partially_paid: 'info',
            };
            const statusLabels = {
                pending: '{{ __('dashboard.installment.index.pending') }}',
                paid: '{{ __('dashboard.installment.index.paid') }}',
                overdue: '{{ __('dashboard.installment.index.overdue') }}',
                partially_paid: '{{ __('dashboard.installment.index.partially_paid') }}',
            };

            // ════════════════════════════════════════════════════
            // View Installment Modal logic
            // ════════════════════════════════════════════════════
            document.querySelectorAll('.view-installment-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.getElementById('view-student-name').textContent = this.dataset
                        .studentName;
                    document.getElementById('view-student-email').textContent = this.dataset
                        .studentEmail;
                    document.getElementById('view-group-name').textContent = this.dataset.groupName;

                    document.getElementById('view-due-amount').textContent =
                        `${this.dataset.dueAmount} EGP`;
                    document.getElementById('view-paid-amount').textContent =
                        `${this.dataset.paidAmount} EGP`;
                    document.getElementById('view-remaining-amount').textContent =
                        `${this.dataset.remainingAmount} EGP`;

                    const status = this.dataset.status;
                    const color = statusColors[status] || 'secondary';
                    const label = statusLabels[status] || status;
                    document.getElementById('view-status').innerHTML =
                        `<span class="badge bg-${color}-lt text-${color}">${label}</span>`;

                    document.getElementById('view-due-date').textContent = this.dataset.dueDate ||
                        '-';
                    document.getElementById('view-paid-date').textContent = this.dataset.paidDate ||
                        '-';
                    document.getElementById('view-due-lecture').textContent = this.dataset
                        .dueLecture || '-';

                    // ✅ تخزين بيانات القسط عشان زرار التعديل يستخدمها
                    document.getElementById('btn-edit-installment').dataset.installmentId = this
                        .dataset.installmentId;
                    document.getElementById('btn-edit-installment').dataset.dueDate = this.dataset
                        .dueDateRaw || ''; // هنحتاج نبعت التاريخ الخام
                    document.getElementById('btn-edit-installment').dataset.dueLecture = this
                        .dataset.dueLectureRaw || ''; // هنحتاج نبعت رقم المحاضرة الخام

                    let payments = [];
                    try {
                        payments = JSON.parse(this.dataset.payments || '[]');
                    } catch (e) {
                        payments = [];
                    }

                    const tbody = document.getElementById('view-payments-body');
                    if (payments.length === 0) {
                        tbody.innerHTML =
                            '<tr><td colspan="5" class="text-center text-muted">-</td></tr>';
                    } else {
                        tbody.innerHTML = payments.map(p => `
              <tr class="${p.is_reversed ? 'opacity-75' : ''}">
                <td class="text-nowrap">${p.date || '-'}</td>
                <td class="fw-bold text-nowrap ${p.is_reversed ? 'text-decoration-line-through text-danger' : ''}">${p.amount} EGP</td>
                <td><span class="badge bg-purple-lt">${p.recorded_by || '-'}</span></td>
                <td class="text-muted small">${p.notes || '-'}</td>
                <td>
                    ${p.is_reversed 
                      ? `
                            <div class="d-flex flex-column gap-1">
                                <span class="badge bg-danger-lt text-danger" style="width: fit-content;">
                                  <i class="ti ti-arrow-back-up icon icon-sm me-1"></i> ملغية
                                </span>
                                <small class="text-muted" style="font-size: 0.7rem; line-height: 1.2;">
                                  بواسطة: ${p.reversed_by_name || 'غير معروف'} <br>
                                  ${p.reversed_at ? p.reversed_at.split(' ')[0] : ''}
                                </small>
                            </div>
                          ` 
                      : (p.payment_id ? `
                            <button type="button" class="btn btn-sm btn-ghost-danger reverse-payment-btn" 
                                data-payment-id="${p.payment_id}" 
                                data-installment-id="${p.installment_id}"
                                title="تراجع">
                                تراجع
                            </button>
                          ` : '-')
                    }
                </td>
              </tr>
            `).join('');
                    }
                    document.getElementById('viewInstallmentModalTrigger').click();
                });
            });

            // ════════════════════════════════════════════════════
            // Add Payment Modal logic
            // ════════════════════════════════════════════════════
            const addPaymentForm = document.getElementById('add-payment-form');
            const amountInput = document.getElementById('amount');

            document.querySelectorAll('.add-payment-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const installmentId = this.dataset.id;
                    const remaining = parseFloat(this.dataset.remainingAmount);
                    const walletBalance = parseFloat(this.dataset.walletBalance || 0);

                    const maxPayable = Math.min(remaining, walletBalance);

                    document.getElementById('paymentInstallmentId').value = installmentId;
                    document.getElementById('walletBalanceLabel').textContent = walletBalance
                        .toFixed(2) + ' EGP';
                    document.getElementById('remainingAmountLabel').textContent = remaining.toFixed(
                        2) + ' EGP';

                    const maxAmountText = "{{ __('dashboard.installment.index.max_payment') }}";
                    document.getElementById('maxAmountHint').textContent =
                        `${maxAmountText}: ${maxPayable.toFixed(2)} EGP`;

                    amountInput.max = maxPayable;
                    amountInput.value = maxPayable > 0 ? maxPayable : '';

                    document.getElementById('payment_notes').value = '';
                    document.getElementById('payment_date').value = new Date().toISOString().split(
                        'T')[0];

                    addPaymentForm.action =
                        `{{ route('dashboard.installments.add-payment', ':id') }}`.replace(':id',
                            installmentId);
                    document.getElementById('addPaymentModalTrigger').click();
                });
            });

            addPaymentForm?.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);

                fetch(this.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content'),
                            'X-HTTP-Method-Override': 'PATCH',
                            'Accept': 'application/json',
                        },
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            window.showToast('success',
                                '{{ __('dashboard.common.success') ?? 'تم بنجاح' }}', data.message);
                            setTimeout(() => {
                                location.reload();
                            }, 1500);
                        } else {
                            window.showToast('error', '{{ __('dashboard.common.error') ?? 'خطأ' }}',
                                data.message);
                        }
                    })
                    .catch(() => {
                        window.showToast('error', '{{ __('dashboard.common.error') ?? 'خطأ' }}',
                            '{{ __('dashboard.installment.index.something_went_wrong') ?? 'حدث خطأ ما.' }}'
                            );
                    });
            });

            // ════════════════════════════════════════════════════
            // Reverse Payment Logic
            // ════════════════════════════════════════════════════
            document.addEventListener('click', function(e) {
                if (e.target && e.target.classList.contains('reverse-payment-btn')) {
                    const btn = e.target;
                    const paymentId = btn.dataset.paymentId;
                    const installmentId = btn.dataset.installmentId;

                    Swal.fire({
                        title: 'هل أنت متأكد؟',
                        text: "سيتم إلغاء هذه الدفعة وإرجاع المبلغ إلى محفظة الطالب.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'نعم، تراجع',
                        cancelButtonText: 'إلغاء'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // ✅ استخدام كلمات مميزة بدل النقطتين عشان نمنع مشاكل الـ URL
                            let url =
                                `{{ route('dashboard.installments.reverse-payment', ['installment' => '__INST__', 'paymentId' => '__PAY__']) }}`
                                .replace('__INST__', installmentId)
                                .replace('__PAY__', paymentId);

                            fetch(url, {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': document.querySelector(
                                            'meta[name="csrf-token"]').getAttribute(
                                            'content'),
                                        'Accept': 'application/json',
                                    }
                                })
                                .then(response => response.json())
                                .then(data => {
                                    if (data.success) {
                                        window.showToast('success', 'تم التراجع',
                                            'تم إلغاء الدفعة بنجاح');
                                        setTimeout(() => location.reload(), 1500);
                                    } else {
                                        window.showToast('error', 'خطأ', data.message ||
                                            'حدث خطأ');
                                    }
                                })
                                .catch(() => {
                                    window.showToast('error', 'خطأ',
                                        'مشكلة في الاتصال بالسيرفر');
                                });
                        }
                    });
                }
            });

            // ════════════════════════════════════════════════════
            // Edit Installment Logic
            // ════════════════════════════════════════════════════
            document.getElementById('btn-edit-installment')?.addEventListener('click', function() {
                // ✅ بنجيب الـ ID والتواريخ من الزرار اللي فتح المودال
                const instId = this.dataset.installmentId;
                document.getElementById('edit-installment-id').value = instId;

                // ✅ نعبي الفورم بالبيانات القديمة
                document.getElementById('edit-due-date').value = this.dataset.dueDate;
                document.getElementById('edit-lecture-number').value = this.dataset.dueLecture;

                // إخفاء مودال العرض وفتح مودال التعديل
                bootstrap.Modal.getInstance(document.getElementById('view-installment-modal')).hide();
                new bootstrap.Modal(document.getElementById('edit-installment-modal')).show();
            });

            document.getElementById('edit-installment-form')?.addEventListener('submit', function(e) {
                e.preventDefault();
                const instId = document.getElementById('edit-installment-id').value;
                const formData = new FormData(this);

                let url = `{{ route('dashboard.installments.update', '__ID__') }}`.replace('__ID__',
                    instId);

                fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                            .getAttribute('content'),
                        'X-HTTP-Method-Override': 'PATCH',
                        'Accept': 'application/json',
                    },
                    body: formData
                }).then(res => res.json()).then(data => {
                    if (data.success) {
                        window.showToast('success', 'تم التعديل', data.message);
                        setTimeout(() => location.reload(), 1500);
                    }
                });
            });
        });
    </script>
@endpush

 --}}







{{-- resources/views/dashboard/installments/partials/_modals_and_scripts.blade.php --}}

<!-- ════════════════════════════════════════════════════
      View Installment Modal
════════════════════════════════════════════════════ -->
@can(\App\Enums\Permission::VIEW_INSTALLMENTS->value)
    <div class="modal modal-blur fade" id="view-installment-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <x-icon name="eye" class="icon me-2" />
                        {{ __('dashboard.installment.index.installment_details') ?? 'Installment Details' }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Student Info -->
                    <div class="d-flex align-items-center mb-4 p-3 bg-light-lt rounded">
                        <div class="avatar avatar-lg me-3 bg-primary-lt text-primary">
                            <x-icon name="user" class="icon" />
                        </div>
                        <div>
                            <h5 class="mb-1" id="view-student-name">-</h5>
                            <div class="text-muted" id="view-student-email">-</div>
                            <span class="badge bg-azure-lt text-azure mt-1" id="view-group-name">-</span>
                        </div>
                    </div>

                    <!-- Amounts -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <div class="p-3 bg-light-lt rounded">
                                <div class="text-muted small mb-1">{{ __('dashboard.installment.index.due_amount') }}</div>
                                <div class="fw-bold" id="view-due-amount">0</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 bg-light-lt rounded">
                                <div class="text-muted small mb-1">
                                    {{ __('dashboard.installment.index.paid_amount') ?? 'Paid' }}</div>
                                <div class="fw-bold text-success" id="view-paid-amount">0</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 bg-light-lt rounded">
                                <div class="text-muted small mb-1">
                                    {{ __('dashboard.installment.index.remaining_amount') ?? 'Remaining' }}</div>
                                <div class="fw-bold text-danger" id="view-remaining-amount">0</div>
                            </div>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="mb-4">
                        <div class="text-muted small mb-2">{{ __('dashboard.installment.index.status') }}</div>
                        <div id="view-status"></div>
                    </div>

                    <!-- Payments History -->
                    <div class="mb-4">
                        <div class="text-muted small mb-2">
                            {{ __('dashboard.installment.index.payments_history') ?? 'Payments History' }}
                        </div>
                        <div class="table-responsive">
                            <table class="table table-sm table-vcenter">
                                <thead>
                                    <tr>
                                        <th>{{ __('dashboard.installment.index.paid_date') }}</th>
                                        <th>{{ __('dashboard.installment.index.due_amount') }}</th>
                                        <th>{{ __('dashboard.installment.index.payment_log') }}</th>
                                        <th>{{ __('dashboard.installment.index.notes') }}</th>
                                        <th>{{ __('dashboard.installment.index.action') }}</th>
                                    </tr>
                                </thead>
                                <tbody id="view-payments-body">
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">-</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Dates -->
                    <div class="row border-top pt-3">
                        <!-- الاستحقاق (المحاضرة) -->
                        <div class="col-md-4">
                            <div class="text-muted small">
                                {{ __('dashboard.installment.index.due_lecture') ?? 'الاستحقاق (المحاضرة)' }}</div>
                            <div class="fw-bold text-primary" id="view-due-lecture">-</div>
                        </div>

                        <!-- تاريخ الاستحقاق -->
                        <div class="col-md-4">
                            <div class="text-muted small">{{ __('dashboard.installment.index.due_date') }}</div>
                            <div class="fw-bold" id="view-due-date">-</div>
                        </div>

                        <!-- تاريخ الدفع -->
                        <div class="col-md-4">
                            <div class="text-muted small">{{ __('dashboard.installment.index.paid_date') }}</div>
                            <div class="fw-bold text-success" id="view-paid-date">-</div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary ms-auto" id="btn-edit-installment">
                        <x-icon name="edit" class="icon me-1" /> {{ __('dashboard.installment.index.edit_dates') }}
                    </button>
                    <button type="button" class="btn btn-ghost-secondary" data-bs-dismiss="modal">
                        {{ __('dashboard.installment.index.close') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
@endcan

<!-- ════════════════════════════════════════════════════
      Add Payment Modal
════════════════════════════════════════════════════ -->
@can(\App\Enums\Permission::EDIT_INSTALLMENTS->value)
    <div class="modal modal-blur fade" id="add-payment-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form id="add-payment-form" method="POST" action="#">
                    @csrf
                    @method('PATCH')

                    <div class="modal-header">
                        <h5 class="modal-title">
                            <x-icon name="wallet" class="icon me-2" />
                            {{ __('dashboard.installment.index.pay_from_wallet') }}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <input type="hidden" id="paymentInstallmentId" name="installment_id">

                        <!-- تنبيه -->
                        <div class="alert alert-warning" role="alert">
                            <x-icon name="alert-triangle" class="icon me-1" />
                            {{ __('dashboard.installment.index.wallet_deduction_warning') }}
                        </div>

                        <!-- معلومات الرصيد والقسط -->
                        <div class="row mb-4">
                            <div class="col-6">
                                <div class="p-3 bg-light-lt rounded text-center">
                                    <div class="text-muted small mb-1">
                                        {{ __('dashboard.installment.index.wallet_balance') }}</div>
                                    <div class="fw-bold fs-3 text-success" id="walletBalanceLabel">0.00</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 bg-light-lt rounded text-center">
                                    <div class="text-muted small mb-1">
                                        {{ __('dashboard.installment.index.remaining_installment') }}</div>
                                    <div class="fw-bold fs-3 text-danger" id="remainingAmountLabel">0.00</div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="amount" class="form-label required">
                                {{ __('dashboard.installment.index.amount_to_pay') }}
                            </label>
                            <input type="number" step="0.01" min="1" class="form-control form-control-lg"
                                id="amount" name="amount" required>
                            <div class="form-text text-muted mt-1" id="maxAmountHint">
                                {{ __('dashboard.installment.index.max_payment') }}: 0.00</div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="payment_date"
                                    class="form-label required">{{ __('dashboard.installment.index.payment_date') }}</label>
                                <input type="date" class="form-control" id="payment_date" name="payment_date"
                                    required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="payment_notes"
                                class="form-label">{{ __('dashboard.installment.index.notes') }}</label>
                            <textarea class="form-control" id="payment_notes" name="notes" rows="2"></textarea>
                        </div>

                        <div class="text-muted small text-center">
                            {{ __('dashboard.installment.index.recorded_by_notice') }}
                            <strong>{{ auth()->user()->name }}</strong>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-ghost-secondary" data-bs-dismiss="modal">
                            {{ __('dashboard.installment.index.cancel') }}
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <x-icon name="check" class="icon me-2" />
                            {{ __('dashboard.installment.index.save_payment') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endcan

<!-- Hidden trigger buttons -->
@can(\App\Enums\Permission::VIEW_INSTALLMENTS->value)
    <button type="button" class="d-none" id="viewInstallmentModalTrigger" data-bs-toggle="modal"
        data-bs-target="#view-installment-modal"></button>
@endcan

@can(\App\Enums\Permission::EDIT_INSTALLMENTS->value)
    <button type="button" class="d-none" id="addPaymentModalTrigger" data-bs-toggle="modal"
        data-bs-target="#add-payment-modal"></button>
@endcan

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // ✅ تمرير التراجم للـ JS بأمان تام
            const trans = {
                success: @json(__('dashboard.common.success')),
                error: @json(__('dashboard.common.error')),
                errorMsg: @json(__('dashboard.installment.index.something_went_wrong')),
                reversed: @json(__('dashboard.installment.index.reversed')),
                reversedBy: @json(__('dashboard.installment.index.reversed_by')),
                unknown: @json(__('dashboard.installment.index.unknown')),
                reverse: @json(__('dashboard.installment.index.reverse')),
                areYouSure: @json(__('dashboard.installment.index.are_you_sure')),
                reverseWarning: @json(__('dashboard.installment.index.reverse_warning')),
                yesReverse: @json(__('dashboard.installment.index.yes_reverse')),
                cancel: @json(__('dashboard.installment.index.cancel')),
                reversedSuccess: @json(__('dashboard.installment.index.reversed_success')),
                reversedSuccessMsg: @json(__('dashboard.installment.index.reversed_success_message')),
                errorOccurred: @json(__('dashboard.installment.index.error_occurred')),
                serverError: @json(__('dashboard.installment.index.server_error')),
                updatedSuccess: @json(__('dashboard.installment.index.updated_success') ?? 'تم التعديل'),
            };

            const statusColors = {
                pending: 'warning',
                paid: 'success',
                overdue: 'danger',
                partially_paid: 'info',
            };
            const statusLabels = {
                pending: @json(__('dashboard.installment.index.pending')),
                paid: @json(__('dashboard.installment.index.paid')),
                overdue: @json(__('dashboard.installment.index.overdue')),
                partially_paid: @json(__('dashboard.installment.index.partially_paid')),
            };

            // ════════════════════════════════════════════════════
            // View Installment Modal logic
            // ════════════════════════════════════════════════════
            document.querySelectorAll('.view-installment-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.getElementById('view-student-name').textContent = this.dataset.studentName;
                    document.getElementById('view-student-email').textContent = this.dataset.studentEmail;
                    document.getElementById('view-group-name').textContent = this.dataset.groupName;

                    document.getElementById('view-due-amount').textContent = `${this.dataset.dueAmount} EGP`;
                    document.getElementById('view-paid-amount').textContent = `${this.dataset.paidAmount} EGP`;
                    document.getElementById('view-remaining-amount').textContent = `${this.dataset.remainingAmount} EGP`;

                    const status = this.dataset.status;
                    const color = statusColors[status] || 'secondary';
                    const label = statusLabels[status] || status;
                    document.getElementById('view-status').innerHTML = `<span class="badge bg-${color}-lt text-${color}">${label}</span>`;

                    document.getElementById('view-due-date').textContent = this.dataset.dueDate || '-';
                    document.getElementById('view-paid-date').textContent = this.dataset.paidDate || '-';
                    document.getElementById('view-due-lecture').textContent = this.dataset.dueLecture || '-';

                    // ✅ تمرير البيانات لزرار التعديل
                    document.getElementById('btn-edit-installment').dataset.installmentId = this.dataset.installmentId;
                    document.getElementById('btn-edit-installment').dataset.dueDate = this.dataset.dueDateRaw || ''; 
                    document.getElementById('btn-edit-installment').dataset.dueLecture = this.dataset.dueLectureRaw || ''; 

                    let payments = [];
                    try {
                        payments = JSON.parse(this.dataset.payments || '[]');
                    } catch (e) {
                        payments = [];
                    }

                    const tbody = document.getElementById('view-payments-body');
                    if (payments.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">-</td></tr>';
                    } else {
                        tbody.innerHTML = payments.map(p => `
                          <tr class="${p.is_reversed ? 'opacity-75' : ''}">
                            <td class="text-nowrap">${p.date || '-'}</td>
                            <td class="fw-bold text-nowrap ${p.is_reversed ? 'text-decoration-line-through text-danger' : ''}">${p.amount} EGP</td>
                            <td><span class="badge bg-purple-lt">${p.recorded_by || '-'}</span></td>
                            <td class="text-muted small">${p.notes || '-'}</td>
                            <td>
                                ${p.is_reversed 
                                  ? `
                                        <div class="d-flex flex-column gap-1">
                                            <span class="badge bg-danger-lt text-danger" style="width: fit-content;">
                                              <i class="ti ti-arrow-back-up icon icon-sm me-1"></i> ${trans.reversed}
                                            </span>
                                            <small class="text-muted" style="font-size: 0.7rem; line-height: 1.2;">
                                              ${trans.reversedBy} ${p.reversed_by_name || trans.unknown} <br>
                                              ${p.reversed_at ? p.reversed_at.split(' ')[0] : ''}
                                            </small>
                                        </div>
                                      ` 
                                  : (p.payment_id ? `
                                        <button type="button" class="btn btn-sm btn-ghost-danger reverse-payment-btn" 
                                            data-payment-id="${p.payment_id}" 
                                            data-installment-id="${p.installment_id}"
                                            title="${trans.reverse}">
                                            ${trans.reverse}
                                        </button>
                                      ` : '-')
                                }
                            </td>
                          </tr>
                        `).join('');
                    }
                    document.getElementById('viewInstallmentModalTrigger').click();
                });
            });

            // ════════════════════════════════════════════════════
            // Add Payment Modal logic
            // ════════════════════════════════════════════════════
            const addPaymentForm = document.getElementById('add-payment-form');
            const amountInput = document.getElementById('amount');

            document.querySelectorAll('.add-payment-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const installmentId = this.dataset.id;
                    const remaining = parseFloat(this.dataset.remainingAmount);
                    const walletBalance = parseFloat(this.dataset.walletBalance || 0);

                    const maxPayable = Math.min(remaining, walletBalance);

                    document.getElementById('paymentInstallmentId').value = installmentId;
                    document.getElementById('walletBalanceLabel').textContent = walletBalance.toFixed(2) + ' EGP';
                    document.getElementById('remainingAmountLabel').textContent = remaining.toFixed(2) + ' EGP';

                    const maxAmountText = @json(__('dashboard.installment.index.max_payment'));
                    document.getElementById('maxAmountHint').textContent = `${maxAmountText}: ${maxPayable.toFixed(2)} EGP`;

                    amountInput.max = maxPayable;
                    amountInput.value = maxPayable > 0 ? maxPayable : '';

                    document.getElementById('payment_notes').value = '';
                    document.getElementById('payment_date').value = new Date().toISOString().split('T')[0];

                    addPaymentForm.action = `{{ route('dashboard.installments.add-payment', ':id') }}`.replace(':id', installmentId);
                    document.getElementById('addPaymentModalTrigger').click();
                });
            });

            addPaymentForm?.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);

                fetch(this.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'X-HTTP-Method-Override': 'PATCH',
                            'Accept': 'application/json',
                        },
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            window.showToast('success', trans.success, data.message);
                            setTimeout(() => { location.reload(); }, 1500);
                        } else {
                            window.showToast('error', trans.error, data.message);
                        }
                    })
                    .catch(() => {
                        window.showToast('error', trans.error, trans.errorMsg);
                    });
            });

            // ════════════════════════════════════════════════════
            // Reverse Payment Logic
            // ════════════════════════════════════════════════════
            document.addEventListener('click', function(e) {
                if (e.target && e.target.classList.contains('reverse-payment-btn')) {
                    const btn = e.target;
                    const paymentId = btn.dataset.paymentId;
                    const installmentId = btn.dataset.installmentId;

                    Swal.fire({
                        title: trans.areYouSure,
                        text: trans.reverseWarning,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: trans.yesReverse,
                        cancelButtonText: trans.cancel
                    }).then((result) => {
                        if (result.isConfirmed) {
                            let url = `{{ route('dashboard.installments.reverse-payment', ['installment' => '__INST__', 'paymentId' => '__PAY__']) }}`
                                .replace('__INST__', installmentId)
                                .replace('__PAY__', paymentId);

                            fetch(url, {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                        'Accept': 'application/json',
                                    }
                                })
                                .then(response => response.json())
                                .then(data => {
                                    if (data.success) {
                                        window.showToast('success', trans.reversedSuccess, trans.reversedSuccessMsg);
                                        setTimeout(() => location.reload(), 1500);
                                    } else {
                                        window.showToast('error', trans.error, data.message || trans.errorOccurred);
                                    }
                                })
                                .catch(() => {
                                    window.showToast('error', trans.error, trans.serverError);
                                });
                        }
                    });
                }
            });

            // ════════════════════════════════════════════════════
            // Edit Installment Logic (Using SweetAlert2)
            // ════════════════════════════════════════════════════
            // document.getElementById('btn-edit-installment')?.addEventListener('click', function() {
            //     const instId = this.dataset.installmentId;
            //     // ✅ حماية لو التاريخ أو المحاضرة فاضيين
            //     const dueDate = this.dataset.dueDate || '';
            //     const dueLecture = this.dataset.dueLecture || '';

            //     // إخفاء المودال الأساسي (بتاع العرض) الأول عشان ميتعارضش مع الـ Swal
            //     const viewModalEl = document.getElementById('view-installment-modal');
            //     const viewModal = bootstrap.Modal.getInstance(viewModalEl);
            //     if (viewModal) viewModal.hide();

            //     // فتح SweetAlert كفورم
            //     Swal.fire({
            //         title: @json(__('dashboard.installment.index.edit_installment_due')),
            //         html: `
            //             <div class="mb-3 text-start">
            //                 <label class="form-label">@json(__('dashboard.installment.index.due_date'))</label>
            //                 <input type="date" id="swal-due-date" class="form-control" value="${dueDate}">
            //             </div>
            //             <div class="mb-3 text-start">
            //                 <label class="form-label">@json(__('dashboard.installment.index.lecture_number'))</label>
            //                 <input type="number" id="swal-lecture-number" class="form-control" value="${dueLecture}" min="1">
            //             </div>
            //         `,
            //         showCancelButton: true,
            //         confirmButtonText: @json(__('dashboard.installment.index.save_changes')),
            //         cancelButtonText: @json(__('dashboard.installment.index.cancel')),
            //         confirmButtonColor: '#206bc4',
            //         cancelButtonColor: '#6c757d',
            //         focusConfirm: false,
            //         didOpen: () => {
            //             document.getElementById('swal-due-date').classList.add('form-control');
            //             document.getElementById('swal-lecture-number').classList.add('form-control');
            //         },
            //         preConfirm: async () => {
            //             const newDueDate = document.getElementById('swal-due-date').value;
            //             const newLectureNumber = document.getElementById('swal-lecture-number').value;

            //             const formData = new FormData();
            //             formData.append('_method', 'PATCH');
            //             formData.append('due_date', newDueDate);
            //             formData.append('due_on_lecture_number', newLectureNumber);

            //             let url = `{{ route('dashboard.installments.update', '__ID__') }}`.replace('__ID__', instId);

            //             try {
            //                 const response = await fetch(url, {
            //                     method: 'POST',
            //                     headers: {
            //                         'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            //                         'Accept': 'application/json',
            //                     },
            //                     body: formData
            //                 });

            //                 const data = await response.json();

            //                 if (!response.ok) {
            //                     throw new Error(data.message || 'حدث خطأ أثناء التحديث');
            //                 }

            //                 return data;

            //             } catch (error) {
            //                 Swal.showValidationMessage(error.message);
            //                 return false;
            //             }
            //         }
            //     }).then((result) => {
            //         if (result.isConfirmed) {
            //             window.showToast('success', trans.updatedSuccess, result.value.message);
            //             setTimeout(() => location.reload(), 1500);
            //         }
            //     });
            // });
        
        

              document.getElementById('btn-edit-installment')?.addEventListener('click', function () {
    const instId      = this.dataset.installmentId;
    const dueDate     = this.dataset.dueDate || '';
    const dueLecture  = this.dataset.dueLecture || '';
    const maxLectures = parseInt(this.dataset.maxLectures) || null;

    const labels = {
        title:   @json(__('dashboard.installment.index.edit_installment_due')),
        dueDate: @json(__('dashboard.installment.index.due_date')),
        lecture: @json(__('dashboard.installment.index.lecture_number')),
        save:    @json(__('dashboard.installment.index.save_changes')),
        cancel:  @json(__('dashboard.installment.index.cancel')),
    };

    Swal.fire({
        target: document.getElementById('view-installment-modal'), // ✅ يفتح جوه المودال
        heightAuto: false,
        title: labels.title,
        html: `
            <div class="mb-3 text-start">
                <label class="form-label">${labels.dueDate}</label>
                <input type="date" id="swal-due-date" class="form-control" value="${dueDate}">
            </div>
            <div class="mb-3 text-start">
                <label class="form-label">${labels.lecture}${maxLectures ? ` (1 - ${maxLectures})` : ''}</label>
                <input type="number" id="swal-lecture-number" class="form-control"
                       value="${dueLecture}" min="1" ${maxLectures ? `max="${maxLectures}"` : ''} step="1">
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: labels.save,
        cancelButtonText: labels.cancel,
        confirmButtonColor: '#206bc4',
        cancelButtonColor: '#6c757d',
        focusConfirm: false,
        preConfirm: async () => {
            const newDueDate = document.getElementById('swal-due-date').value;
            const lectureRaw = document.getElementById('swal-lecture-number').value.trim();

            // ✅ تحقق من رقم المحاضرة
            if (lectureRaw !== '') {
                const lecture = Number(lectureRaw);
                if (!Number.isInteger(lecture) || lecture < 1) {
                    Swal.showValidationMessage('رقم المحاضرة لازم يكون 1 أو أكبر');
                    return false;
                }
                if (maxLectures && lecture > maxLectures) {
                    Swal.showValidationMessage(`رقم المحاضرة لا يمكن أن يتجاوز عدد محاضرات الكورس (${maxLectures})`);
                    return false;
                }
            }

            const formData = new FormData();
            formData.append('_method', 'PATCH');
            formData.append('due_date', newDueDate);
            formData.append('due_on_lecture_number', lectureRaw);

            const url = `{{ route('dashboard.installments.update', '__ID__') }}`.replace('__ID__', instId);

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                    },
                    body: formData
                });
                const data = await response.json();
                if (!response.ok) throw new Error(data.message || 'حدث خطأ أثناء التحديث');
                return data;
            } catch (error) {
                Swal.showValidationMessage(error.message);
                return false;
            }
        }
    }).then((result) => {
        if (result.isConfirmed) {
            window.showToast('success', trans.updatedSuccess, result.value.message);
            setTimeout(() => location.reload(), 1500);
        }
    });
});
            

        
          });
    </script>
@endpush