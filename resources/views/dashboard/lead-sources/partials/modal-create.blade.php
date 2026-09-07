{{-- resources/views/dashboard/lead-sources/partials/modal-create.blade.php --}}
<div class="modal modal-blur fade" id="createLeadSourceModal" tabindex="-1" aria-labelledby="createLeadSourceModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="createLeadSourceForm">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="createLeadSourceModalLabel">{{ __('dashboard.lead_sources.create.modal_title') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('dashboard.lead_sources.create.close_label') }}"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('dashboard.lead_sources.create.name_en_label') }}</label>
                            <input type="text" name="name_en" class="form-control" required>
                            <div class="invalid-feedback">{{ __('dashboard.lead_sources.create.name_en_invalid') }}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('dashboard.lead_sources.create.name_ar_label') }}</label>
                            <input type="text" name="name_ar" class="form-control" dir="rtl" required>
                            <div class="invalid-feedback">{{ __('dashboard.lead_sources.create.name_ar_invalid') }}</div>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label required">{{ __('dashboard.lead_sources.create.key_label') }}</label>
                            <input type="text" name="key" class="form-control" placeholder="{{ __('dashboard.lead_sources.create.key_placeholder') }}" required>
                            <small class="form-hint">{{ __('dashboard.lead_sources.create.key_hint') }}</small>
                            <div class="invalid-feedback">{{ __('dashboard.lead_sources.create.key_invalid') }}</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('dashboard.lead_sources.create.sort_order_label') }}</label>
                            <input type="number" name="sort_order" class="form-control" min="0" value="0">
                        </div>
                        <div class="col-12">
                            <label class="form-check form-switch">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" class="form-check-input" s="form-check-input" value="1" checked>
                                <span class="form-check-label">{{ __('dashboard.lead_sources.create.active_label') }}</span>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('dashboard.lead_sources.create.cancel_button') }}</button>
                    <button type="submit" class="btn btn-primary">
                        <x-icon name="plus" class="me-1" />{{ __('dashboard.lead_sources.create.create_button') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const form = document.getElementById('createLeadSourceForm');
    if (!form || !csrfToken) return;

    function clearErrors() {
        form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    }

    function showErrors(errors) {
        Object.keys(errors).forEach(field => {
            const input = form.querySelector(`[name="${field}"]`);
            if (!input) return;
            input.classList.add('is-invalid');
            let feedback = input.nextElementSibling;
            if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                feedback = document.createElement('div');
                feedback.classList.add('invalid-feedback');
                input.parentNode.insertBefore(feedback, input.nextSibling);
            }
            feedback.textContent = Array.isArray(errors[field]) ? errors[field][0] : errors[field];
            feedback.style.display = 'block';
        });
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        clearErrors();

        const submitBtn = form.querySelector('button[type="submit"]');
        const original = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>{{ __("dashboard.lead_sources.create.creating") }}';

        fetch('{{ route("dashboard.lead-sources.store") }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: new FormData(form)
        })
        .then(r => r.json().then(data => ({ status: r.status, ok: r.ok, data })))
        .then(({ status, ok, data }) => {
            if (ok && data.success) {
                document.getElementById('createLeadSourceModal').querySelector('[data-bs-dismiss="modal"]').click();
                Swal.fire({
                    icon: 'success', title: '{{ __("dashboard.lead_sources.create.success") }}', text: data.message,
                    toast: true, position: 'top-end', showConfirmButton: false, timer: 2000, timerProgressBar: true
                }).then(() => window.location.reload());
            } else if (status === 422 && data.errors) {
                showErrors(data.errors);
            } else {
                throw new Error(data.message || '{{ __("dashboard.lead_sources.create.failed_create") }}');
            }
        })
        .catch(err => {
            Swal.fire({
                icon: 'error', title: '{{ __("dashboard.lead_sources.create.error") }}', text: err.message,
                toast: true, position: 'top-end', showConfirmButton: false, timer: 5000, timerProgressBar: true
            });
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = original;
        });
    });

    document.getElementById('createLeadSourceModal').addEventListener('hidden.bs.modal', function () {
        form.reset();
        clearErrors();
    });
});
</script>
@endpush