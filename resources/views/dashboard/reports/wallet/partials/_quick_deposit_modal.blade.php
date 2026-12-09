<!-- Quick Deposit Modal -->
<div class="modal modal-blur fade" id="quickDepositModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content">
      <form id="quickDepositForm" enctype="multipart/form-data">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">{{ __('dashboard.reports.wallet.quick_deposit') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label required">{{ __('dashboard.reports.wallet.student') }}</label>
              <select name="student_id" class="form-select" data-control="tom-select"
                      data-placeholder="{{ __('dashboard.reports.wallet.select_student') }}" required>
                <option value="">{{ __('dashboard.reports.wallet.select_student') }}</option>
                @foreach($students as $student)
                  <option value="{{ $student->id }}">
                    {{ $student->name }}
                    @if($student->phone) ({{ $student->phone }}) @endif
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label required">{{ __('dashboard.reports.wallet.amount') }}</label>
              <div class="input-group">
                <input type="number" step="0.01" min="0.01" name="amount" class="form-control" required>
                <span class="input-group-text">EGP</span>
              </div>
            </div>
            <div class="col-md-6">
              <label class="form-label required">{{ __('dashboard.reports.wallet.payment_method') }}</label>
              <select name="payment_method" class="form-select" required>
                <option value="">{{ __('dashboard.reports.wallet.select_payment_method') }}</option>
                @foreach(\App\Enums\WalletDepositMethod::cases() as $method)
                  <option value="{{ $method->value }}">{{ $method->label() }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">{{ __('dashboard.reports.wallet.transaction_id') }}</label>
              <input type="text" name="transaction_id" class="form-control" placeholder="REF-123456">
            </div>
            <div class="col-md-6">
              <label class="form-label">{{ __('dashboard.reports.wallet.receipt_image') }}</label>
              <input type="file" name="receipt_image" class="form-control" accept="image/*,.pdf">
            </div>
            <div class="col-12">
              <label class="form-label">{{ __('dashboard.reports.wallet.notes') }}</label>
              <textarea name="notes" class="form-control" rows="3"></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            {{ __('dashboard.common.cancel') }}
          </button>
          <button type="submit" class="btn btn-primary" id="depositSubmitBtn">
            <x-icon name="check" class="icon me-2" />
            {{ __('dashboard.reports.wallet.confirm_deposit') }}
          </button>
        </div>
      </form>
    </div>
  </div>
</div>