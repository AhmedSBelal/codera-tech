{{-- resources/views/dashboard/lead-sources/index.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.lead_sources.index.title'))
@section('page-pretitle', __('dashboard.lead_sources.index.management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    @can(\App\Enums\Permission::CREATE_LEAD_SOURCES->value)
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createLeadSourceModal">
            <x-icon name="plus" class="me-2" />{{ __('dashboard.lead_sources.index.add_new') }}
        </button>
    @endcan
@endsection

@section('content')
<div class="page-body">
    <div class="container-xl">
        <div class="row row-deck row-cards">
            <div class="col-12">
                <div class="card">
                    <x-table-filter
                        :action="route('dashboard.lead-sources.index')"
                        :search-placeholder="__('dashboard.lead_sources.index.search')"
                    />

                    <x-data-table
                        id="lead-sources-table"
                        :show-checkboxes="false"
                        :has-rows="$sources->isNotEmpty()"
                        :empty-title="__('dashboard.lead_sources.index.no_sources_found')"
                        :empty-colspan="5"
                    >
                        <x-slot:header>
                            <th>{{ __('dashboard.lead_sources.index.name') }}</th>
                            <th>{{ __('dashboard.lead_sources.index.key') }}</th>
                            <th>{{ __('dashboard.lead_sources.index.leads_count') }}</th>
                            <th>{{ __('dashboard.lead_sources.index.status') }}</th>
                            <th class="w-1">{{ __('dashboard.lead_sources.index.actions') }}</th>
                        </x-slot:header>

                        <x-slot:emptyIcon>
                            <x-icon name="tags" class="display-4 text-muted" />
                        </x-slot:emptyIcon>

                        <x-slot:emptyAction>
                            @can(\App\Enums\Permission::CREATE_LEAD_SOURCES->value)
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createLeadSourceModal">
                                    <x-icon name="plus" class="me-2" />{{ __('dashboard.lead_sources.index.add_new') }}
                                </button>
                            @endcan
                        </x-slot:emptyAction>

                        @foreach($sources as $source)
                            <tr data-source-id="{{ $source->id }}">
                                <td><strong>{{ $source->name }}</strong></td>
                                <td><code>{{ $source->key }}</code></td>
                                <td><span class="badge bg-azure-lt">{{ $source->leads_count }}</span></td>
                                <td>
                                    @if($source->is_active)
                                        <span class="badge badge-sm bg-green-lt">{{ __('dashboard.lead_sources.index.active') }}</span>
                                    @else
                                        <span class="badge badge-sm bg-secondary-lt">{{ __('dashboard.lead_sources.index.inactive') }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-list flex-nowrap">
                                        @can(\App\Enums\Permission::EDIT_LEAD_SOURCES->value)
                                            <button type="button"
                                                    class="btn btn-sm btn-icon btn-outline-primary"
                                                    onclick="editLeadSource({{ $source->id }})"
                                                    title="{{ __('dashboard.lead_sources.index.edit') }}">
                                                <x-icon name="edit" />
                                            </button>
                                            <button type="button"
                                                    class="btn btn-sm btn-icon btn-outline-{{ $source->is_active ? 'secondary' : 'success' }} toggle-btn"
                                                    onclick="toggleLeadSource({{ $source->id }}, this)"
                                                    title="{{ $source->is_active ? __('dashboard.lead_sources.index.deactivate') : __('dashboard.lead_sources.index.activate') }}">
                                                <x-icon :name="$source->is_active ? 'eye-off' : 'eye'" />
                                            </button>
                                        @endcan

                                        @can(\App\Enums\Permission::DELETE_LEAD_SOURCES->value)
                                            @if($source->leads_count === 0)
                                                <button type="button"
                                                        class="btn btn-sm btn-icon btn-outline-danger delete-btn"
                                                        onclick="deleteLeadSource({{ $source->id }}, this)"
                                                        title="{{ __('dashboard.lead_sources.index.delete') }}">
                                                    <x-icon name="trash" />
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-sm btn-icon btn-outline-danger" disabled
                                                        title="{{ __('dashboard.lead_sources.index.cannot_delete_tooltip', ['count' => $source->leads_count]) }}">
                                                    <x-icon name="trash" />
                                                </button>
                                            @endif
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </x-data-table>

                    <x-pagination :paginator="$sources" />
                </div>
            </div>
        </div>
    </div>
</div>

@include('dashboard.lead-sources.partials.modal-create')
@include('dashboard.lead-sources.partials.modal-edit')
@endsection

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    if (!csrfToken) {
        Swal.fire({
            icon: 'error',
            title: '{{ __("dashboard.lead_sources.index.error") }}',
            text: '{{ __("dashboard.lead_sources.index.csrf_token_not_found") }}',
            toast: true, position: 'top-end', showConfirmButton: false, timer: 5000, timerProgressBar: true
        });
        return;
    }

    // ── Toggle active/inactive ─────────────────────────────
    window.toggleLeadSource = function (id, button) {
        Swal.fire({
            title: '{{ __("dashboard.lead_sources.index.toggle_status") }}',
            text: '{{ __("dashboard.lead_sources.index.confirm_toggle_status") }}',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: '{{ __("dashboard.lead_sources.index.yes_toggle_it") }}',
            cancelButtonText: '{{ __("dashboard.lead_sources.index.cancel") }}',
            confirmButtonColor: 'var(--tblr-primary)',
            cancelButtonColor: 'var(--tblr-secondary)'
        }).then((result) => {
            if (!result.isConfirmed) return;

            button.disabled = true;
            const original = button.innerHTML;
            button.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

            fetch('{{ route("dashboard.lead-sources.toggle-active", ":id") }}'.replace(':id', id), {
                method: 'PATCH',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json', 'Content-Type': 'application/json' }
            })
            .then(r => r.json().then(data => ({ ok: r.ok, data })))
            .then(({ ok, data }) => {
                if (!ok || !data.success) throw new Error(data.message || '{{ __("dashboard.lead_sources.index.failed_to_toggle_status") }}');
                Swal.fire({
                    icon: 'success', title: '{{ __("dashboard.lead_sources.index.success") }}', text: data.message,
                    toast: true, position: 'top-end', showConfirmButton: false, timer: 2000, timerProgressBar: true
                }).then(() => window.location.reload());
            })
            .catch(err => {
                button.disabled = false;
                button.innerHTML = original;
                Swal.fire({
                    icon: 'error', title: '{{ __("dashboard.lead_sources.index.error") }}', text: err.message,
                    toast: true, position: 'top-end', showConfirmButton: false, timer: 5000, timerProgressBar: true
                });
            });
        });
    };

    // ── Delete ──────────────────────────────────────────────
    window.deleteLeadSource = function (id, button) {
        Swal.fire({
            title: '{{ __("dashboard.lead_sources.index.delete_confirm_title") }}',
            text: '{{ __("dashboard.lead_sources.index.delete_confirm") }}',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '{{ __("dashboard.lead_sources.index.delete_confirm_button") }}',
            cancelButtonText: '{{ __("dashboard.lead_sources.index.cancel") }}'
        }).then((result) => {
            if (!result.isConfirmed) return;

            button.disabled = true;
            const original = button.innerHTML;
            button.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

            fetch('{{ route("dashboard.lead-sources.destroy", ":id") }}'.replace(':id', id), {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
            })
            .then(r => r.json().then(data => ({ ok: r.ok, data })))
            .then(({ ok, data }) => {
                if (!ok || !data.success) throw new Error(data.message || '{{ __("dashboard.lead_sources.index.failed_to_delete") }}');
                Swal.fire({
                    icon: 'success', title: '{{ __("dashboard.lead_sources.index.deleted") }}', text: data.message,
                    toast: true, position: 'top-end', showConfirmButton: false, timer: 2000, timerProgressBar: true
                }).then(() => window.location.reload());
            })
            .catch(err => {
                button.disabled = false;
                button.innerHTML = original;
                Swal.fire({
                    icon: 'error', title: '{{ __("dashboard.lead_sources.index.error") }}', text: err.message,
                    toast: true, position: 'top-end', showConfirmButton: false, timer: 5000, timerProgressBar: true
                });
            });
        });
    };
});
</script>
@endpush