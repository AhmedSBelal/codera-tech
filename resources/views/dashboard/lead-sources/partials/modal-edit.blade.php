{{-- resources/views/dashboard/lead-sources/partials/modal-edit.blade.php --}}
<div class="modal modal-blur fade" id="editLeadSourceModal" tabindex="-1" aria-labelledby="editLeadSourceModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editLeadSourceForm">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_source_id">
                <div class="modal-header">
                    <h5 class="modal-title" id="editLeadSourceModalLabel">{{ __('dashboard.lead_sources.edit.modal_title') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('dashboard.lead_sources.edit.close_label') }}"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('dashboard.lead_sources.edit.name_en_label') }}</label>
                            <input type="text" name="name_en" id="edit_name_en" class="form-control" required>
                            <div class="invalid-feedback">{{ __('dashboard.lead_sources.edit.name_en_invalid') }}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('dashboard.lead_sources.edit.name_ar_label') }}</label>
                            <input type="text" name="name_ar" id="edit_name_ar" class="form-control" dir="rtl" required>
                            <div class="invalid-feedback">{{ __('dashboard.lead_sources.edit.name_ar_invalid') }}</div>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label required">{{ __('dashboard.lead_sources.edit.key_label') }}</label>
                            <input type="text" name="key" id="edit_key" class="form-control" required>
                            <div class="invalid-feedback">{{ __('dashboard.lead_sources.edit.key_invalid') }}</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('dashboard.lead_sources.edit.sort_order_label') }}</label>
                            <input type="number" name="sort_order" id="edit_sort_order" class="form-control" min="0">
                        </div>
                        <div class="col-12">
                            <label class="form-check form-switch">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" id="edit_is_active" value="1" class="form-check-input">
                                <span class="form-check-label">{{ __('dashboard.lead_sources.edit.active_label') }}</span>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('dashboard.lead_sources.edit.cancel_button') }}</button>
                    <button type="submit" class="btn btn-primary">
                        <x-icon name="check" class="me-1" />{{ __('dashboard.lead_sources.edit.update_button') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<button type="button" class="d-none" id="editLeadSourceModalTrigger" data-bs-toggle="modal" data-bs-target="#editLeadSourceModal"></button>

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const form = document.getElementById('editLeadSourceForm');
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

    // Load data + open modal
    window.editLeadSource = function (id) {
        fetch('{{ route("dashboard.lead-sources.edit", ":id") }}'.replace(':id', id), {
            headers: { 'Accept': 'application/json' }
        })
        .then(r => r.json().then(data => ({ ok: r.ok, data })))
        .then(({ ok, data }) => {
            if (!ok) throw new Error(data.message || '{{ __("dashboard.lead_sources.edit.failed_load") }}');
            const source = data.source;
            document.getElementById('edit_source_id').value = source.id;
            document.getElementById('edit_name_en').value = source.name_en;
            document.getElementById('edit_name_ar').value = source.name_ar;
            document.getElementById('edit_key').value = source.key;
            document.getElementById('edit_sort_order').value = source.sort_order ?? 0;
            document.getElementById('edit_is_active').checked = !!source.is_active;
            clearErrors();
            document.getElementById('editLeadSourceModalTrigger').click();
        })
        .catch(err => {
            Swal.fire({
                icon: 'error', title: '{{ __("dashboard.lead_sources.edit.error") }}', text: err.message,
                toast: true, position: 'top-end', showConfirmButton: false, timer: 5000, timerProgressBar: true
            });
        });
    };

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        clearErrors();

        const id = document.getElementById('edit_source_id').value;
        const submitBtn = form.querySelector('button[type="submit"]');
        const original = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>{{ __("dashboard.lead_sources.edit.updating") }}';

        fetch('{{ route("dashboard.lead-sources.update", ":id") }}'.replace(':id', id), {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json', 'X-HTTP-Method-Override': 'PUT' },
            body: new FormData(form)
        })
        .then(r => r.json().then(data => ({ status: r.status, ok: r.ok, data })))
        .then(({ status, ok, data }) => {
            if (ok && data.success) {
                document.getElementById('editLeadSourceModal').querySelector('[data-bs-dismiss="modal"]').click();
                Swal.fire({
                    icon: 'success', title: '{{ __("dashboard.lead_sources.edit.success") }}', text: data.message,
                    toast: true, position: 'top-end', showConfirmButton: false, timer: 2000, timerProgressBar: true
                }).then(() => window.location.reload());
            } else if (status === 422 && data.errors) {
                showErrors(data.errors);
            } else {
                throw new Error(data.message || '{{ __("dashboard.lead_sources.edit.failed_update") }}');
            }
        })
        .catch(err => {
            Swal.fire({
                icon: 'error', title: '{{ __("dashboard.lead_sources.edit.error") }}', text: err.message,
                toast: true, position: 'top-end', showConfirmButton: false, timer: 5000, timerProgressBar: true
            });
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = original;
        });
    });

    document.getElementById('editLeadSourceModal').addEventListener('hidden.bs.modal', function () {
        form.reset();
        clearErrors();
    });
});
</script>
@endpush