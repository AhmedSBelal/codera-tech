{{-- resources/views/components/installments-table.blade.php --}}
@props(['installments', 'showStudent' => false])

<div class="table-responsive">
    <table class="table table-vcenter card-table table-striped">
        <thead>
            <tr>
                @if ($showStudent)
                    <th>{{ __('dashboard.installment.index.student_name') }}</th>
                @endif
                <th>{{ __('dashboard.installment.index.group') }}</th>
                <th class="text-center">{{ __('dashboard.installment.index.installment_number') }}</th>
                <th>{{ __('dashboard.installment.index.due_amount') }}</th>
                <th>{{ __('dashboard.installment.index.status') }}</th>
                <th>{{ __('dashboard.installment.index.due_date') }}</th>
                <th>{{ __('dashboard.installment.index.paid_date') }}</th>
                <th class="w-1">{{ __('dashboard.installment.index.actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($installments as $installment)
                {{-- @php
                    $installmentStatus =
                        $installment->status instanceof \App\Enums\InstallmentStatus
                            ? $installment->status
                            : \App\Enums\InstallmentStatus::tryFrom(
                                $installment->status->value ?? $installment->status,
                            );

                    $paymentsPayload = collect($installment->installmentPayments ?? [])->map(function ($ip) use (
                        $installment,
                    ) {
                        $txn = $ip->accountTransaction;

                        if (!$txn) {
                            $txn = \App\Models\StudentAccountTransaction::find($ip->account_transaction_id);
                        }

                        // ... جوه الـ map بتاع paymentsPayload
                        // تأكد إنك بتجيب الـ payment بـ with('reversedBy')
                        $payment = \App\Models\Payment::with('reversedBy')
                            ->where('installment_id', $installment->id)
                            ->where('amount', $ip->amount)
                            ->latest()
                            ->first();

                        $paymentId = $payment?->id;

                        return [
                            'payment_id' => $paymentId, // ✅ الـ ID الحقيقي
                            'installment_id' => $installment->id,
                            'amount' => number_format($ip->amount, 2),
                            'method' => $txn?->payment_method ?? '-',
                            'date' => $txn?->posted_at ? \Carbon\Carbon::parse($txn->posted_at)->format('d M Y') : '-',
                            'transaction_id' => $txn?->reference_number ?? '-',
                            'notes' => $txn?->notes ?? '-',
                            'recorded_by' => $txn?->creator?->name ?? 'النظام (تسوية)',
                            'is_reversed' => $payment?->status === 'reversed',
                            'reversed_by_name' => $payment?->reversedBy?->name, // ✅ اسم اللي عمل التراجع
                            'reversed_at' => $payment?->reversed_at
                                ? \Carbon\Carbon::parse($payment->reversed_at)->format('Y-m-d H:i')
                                : null, // ✅ وقت التراجع
                        ];
                    });
                @endphp --}}


                @php
                    $installmentStatus =
                        $installment->status instanceof \App\Enums\InstallmentStatus
                            ? $installment->status
                            : \App\Enums\InstallmentStatus::tryFrom(
                                $installment->status->value ?? $installment->status,
                            );

                    $paymentsPayload = $installment
                        ->payments()
                        ->with(['reversedBy', 'groupMember.student.account.transactions'])
                        ->get()
                        ->map(function ($payment) {
                            // نحاول العثور على حركة المحفظة المرتبطة بهذه الدفعة
                            // (بافتراض أننا سنربطهم مستقبلاً، حالياً نبحث بأقرب تطابق)
                            $txn = $payment->groupMember->student->account
                                ->transactions()
                                ->where('amount', $payment->amount)
                                ->where('type', \App\Enums\TransactionType::InstallmentPayment->value)
                                ->whereDate('posted_at', $payment->payment_date)
                                ->first();

                            return [
                                'payment_id' => $payment->id,
                                'installment_id' => $payment->installment_id,
                                'amount' => number_format($payment->amount, 2),
                                'method' => $payment->payment_method,
                                'date' => $payment->payment_date
                                    ? \Carbon\Carbon::parse($payment->payment_date)->format('d M Y')
                                    : '-',
                                'notes' => $payment->notes ?? '-',
                                'recorded_by' => $payment->receivedByUser?->name ?? 'النظام',
                                'is_reversed' => $payment->status === 'reversed',
                                'reversed_by_name' => $payment->reversedBy?->name,
                                'reversed_at' => $payment->reversed_at
                                    ? \Carbon\Carbon::parse($payment->reversed_at)->format('Y-m-d H:i')
                                    : null,
                            ];
                        });
                @endphp



                <tr>
                    @if ($showStudent)
                        <td>
                            @if ($installment->groupMember?->student)
                                <div class="d-flex align-items-center">
                                    <span class="avatar avatar-sm me-2 bg-secondary-lt text-secondary">
                                        <x-icon name="user" class="icon" />
                                    </span>
                                    <div>
                                        <div class="fw-bold">{{ $installment->groupMember->student->name }}</div>
                                        <small
                                            class="text-muted">{{ $installment->groupMember?->student?->email ?? '' }}</small>
                                    </div>
                                </div>
                            @else
                                <span class="text-muted">{{ __('dashboard.installment.index.student_deleted') }}</span>
                            @endif
                        </td>
                    @endif

                    <td>
                        @if ($installment->groupMember?->group)
                            <span
                                class="badge bg-azure-lt text-azure">{{ $installment->groupMember->group->code }}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>

                    <td class="text-center">
                        <span class="badge bg-primary-lt text-primary">#{{ $installment->installment_number }}</span>
                    </td>

                    <td class="fw-bold">
                        {{ number_format($installment->due_amount, 2) }} <small class="text-muted">EGP</small>
                    </td>

                    <td>
                        @if ($installmentStatus)
                            <span
                                class="badge bg-{{ $installmentStatus->color() }}-lt text-{{ $installmentStatus->color() }}">
                                <x-icon name="{{ $installmentStatus->icon() }}" class="icon icon-sm me-1" />
                                {{ $installmentStatus->label() }}
                            </span>
                            @if ($installmentStatus === \App\Enums\InstallmentStatus::PartiallyPaid)
                                <div class="mt-1">
                                    <small class="text-muted">
                                        {{ number_format($installment->paid_amount, 2) }} /
                                        {{ number_format($installment->due_amount, 2) }}
                                    </small>
                                </div>
                            @endif
                        @else
                            <span class="badge bg-secondary-lt text-secondary">
                                <x-icon name="help-circle" class="icon icon-sm me-1" />
                                {{ ucfirst($installment->status->value ?? $installment->status) }}
                            </span>
                        @endif
                    </td>

                    <td>
                        @if ($installment->due_date)
                            <div class="text-nowrap">
                                <x-icon name="calendar" class="icon icon-sm me-1 text-muted" />
                                {{ $installment->due_date->format('Y-m-d') }}
                            </div>
                            @if ($installment->due_date->isPast() && $installmentStatus !== \App\Enums\InstallmentStatus::PAID)
                                <small class="text-danger">{{ $installment->due_date->diffForHumans() }}</small>
                            @else
                                <small class="text-muted">{{ $installment->due_date->diffForHumans() }}</small>
                            @endif
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>

                    <td>
                        @if ($installment->paid_at)
                            <div class="text-nowrap">
                                <x-icon name="calendar-check" class="icon icon-sm me-1 text-success" />
                                {{ $installment->paid_at->format('Y-m-d') }}
                            </div>
                            <small class="text-muted">{{ $installment->paid_at->diffForHumans() }}</small>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>

                    <td>
                        @php
                            $canView = auth()->user()->can(\App\Enums\Permission::VIEW_INSTALLMENTS->value);
                            $canEdit = auth()->user()->can(\App\Enums\Permission::EDIT_INSTALLMENTS->value);
                            $hasAnyAction = $canView || $canEdit;
                        @endphp

                        <div class="btn-list flex-nowrap">
                            @unless ($hasAnyAction)
                                <span class="text-muted">—</span>
                            @endunless

                            @if ($canView)
                                <button type="button"
                                    class="btn btn-sm btn-icon btn-ghost-secondary view-installment-btn"
                                    data-installment-id="{{ $installment->id }}"
                                    data-due-date-raw="{{ optional($installment->due_date)->format('Y-m-d') }}"
                                    data-due-lecture-raw="{{ $installment->due_on_lecture_number }}"
                                    data-student-name="{{ $installment->groupMember->student->name ?? '-' }}"
                                    data-student-email="{{ $installment->groupMember->student->email ?? '' }}"
                                    data-group-name="{{ $installment->groupMember->group->code ?? '-' }}"
                                    data-installment-number="{{ $installment->installment_number }}"
                                    data-due-amount="{{ number_format($installment->due_amount, 2) }}"
                                    data-paid-amount="{{ number_format($installment->paid_amount, 2) }}"
                                    data-remaining-amount="{{ number_format($installment->remaining_amount, 2) }}"
                                    data-status="{{ $installmentStatus?->value ?? '' }}"
                                    data-due-lecture="{{ $installment->due_on_lecture_number ? 'محاضرة #' . $installment->due_on_lecture_number : '-' }}"
                                    data-due-date="{{ optional($installment->due_date)->format('d M Y') ?? '-' }}"
                                    data-paid-date="{{ optional($installment->paid_at)->format('d M Y - H:i') ?? '-' }}"
                                    data-payments="{{ $paymentsPayload->toJson() }}"
                                    title="{{ __('dashboard.installment.index.view_details') }}">
                                    <x-icon name="eye" class="icon" />
                                </button>
                            @endif

                            @if ($canEdit && $installmentStatus !== \App\Enums\InstallmentStatus::PAID)
                                <button type="button" class="btn btn-sm btn-icon btn-ghost-primary add-payment-btn"
                                    data-id="{{ $installment->id }}"
                                    data-remaining-amount="{{ (float) $installment->remaining_amount }}"
                                    data-remaining-amount-formatted="{{ number_format($installment->remaining_amount, 2) }}"
                                    data-wallet-balance="{{ $installment->groupMember->student->account->balance ?? 0 }}"
                                    title="{{ __('dashboard.installment.index.add_payment') ?? 'Add Payment' }}">
                                    <x-icon name="cash-banknote" class="icon" />
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $showStudent ? 8 : 7 }}" class="text-center text-muted py-3">
                        {{ __('dashboard.students.show.no_installments') }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
