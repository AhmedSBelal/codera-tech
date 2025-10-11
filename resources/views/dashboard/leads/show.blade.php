{{-- resources/views/dashboard/leads/show.blade.php --}}
@extends('layouts.app')

@section('page-title', $lead->full_name)
@section('page-pretitle', __('dashboard.leads.show.management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.leads.edit', $lead) }}" class="btn btn-primary"><i class="ti ti-edit me-2"></i>{{ __('dashboard.leads.show.edit') }}</a>
    <form action="{{ route('dashboard.leads.destroy', $lead) }}" method="POST" style="display: inline-block;" id="delete-form-{{ $lead->id }}">
        @csrf @method('DELETE')
        <button type="button" class="btn btn-danger ms-2" title="{{ __('dashboard.leads.show.delete') }}" onclick="confirmDelete(event, '{{ $lead->id }}')"><i class="ti ti-trash me-2"></i>{{ __('dashboard.leads.show.delete') }}</button>
    </form>
@endsection

@section('content')
<div class="page-body">
    <div class="container-xl">
        <div class="row row-deck row-cards">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header"><h3 class="card-title">{{ __('dashboard.leads.show.basic_info') }}</h3></div>
                    <div class="card-body">
                        <div class="datagrid">
                            <div class="datagrid-item"><div class="datagrid-title">{{ __('dashboard.leads.show.full_name') }}</div><div class="datagrid-content">{{ $lead->full_name }}</div></div>
                            <div class="datagrid-item"><div class="datagrid-title">{{ __('dashboard.leads.show.email') }}</div><div class="datagrid-content">{{ $lead->email ?? '-' }}</div></div>
                            <div class="datagrid-item"><div class="datagrid-title">{{ __('dashboard.leads.show.phone') }}</div><div class="datagrid-content">{{ $lead->phone }}</div></div>
                            <div class="datagrid-item"><div class="datagrid-title">{{ __('dashboard.leads.show.source') }}</div><div class="datagrid-content">{{ $lead->source_label }}</div></div>
                            <div class="datagrid-item"><div class="datagrid-title">{{ __('dashboard.leads.show.status') }}</div><div class="datagrid-content"><span class="badge bg-blue">{{ $lead->status_label }}</span></div></div>
                            <div class="datagrid-item"><div class="datagrid-title">{{ __('dashboard.leads.show.message') }}</div><div class="datagrid-content">{{ $lead->message ?: '-' }}</div></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header"><h3 class="card-title">{{ __('dashboard.leads.show.assignment_details') }}</h3></div>
                    <div class="card-body">
                        <div class="datagrid">
                            <div class="datagrid-item"><div class="datagrid-title">{{ __('dashboard.leads.show.branch') }}</div><div class="datagrid-content">{{ $lead->branch->name ?? '-' }}</div></div>
                            <div class="datagrid-item"><div class="datagrid-title">{{ __('dashboard.leads.show.interested_course') }}</div><div class="datagrid-content">{{ $lead->interestedCourse->title ?? '-' }}</div></div>
                            <div class="datagrid-item"><div class="datagrid-title">{{ __('dashboard.leads.show.assigned_to') }}</div><div class="datagrid-content">{{ $lead->assignedStudent->name ?? '-' }}</div></div>
                            <div class="datagrid-item"><div class="datagrid-title">{{ __('dashboard.leads.show.created_by') }}</div><div class="datagrid-content">{{ $lead->creator->name ?? '-' }}</div></div>
                            <div class="datagrid-item"><div class="datagrid-title">{{ __('dashboard.leads.show.updated_by') }}</div><div class="datagrid-content">{{ $lead->editor->name ?? '-' }}</div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
function confirmDelete(event, leadId) {
    event.preventDefault();
    Swal.fire({
        title: '{{ __("dashboard.leads.show.delete_confirm_title") }}', text: '{{ __("dashboard.leads.show.delete_confirm") }}', icon: 'warning', showCancelButton: true,
        confirmButtonColor: '#dc3545', cancelButtonColor: '#6c757d',
        confirmButtonText: '{{ __("dashboard.leads.show.delete_confirm_button") }}', cancelButtonText: '{{ __("dashboard.leads.show.cancel") }}'
    }).then((result) => { if (result.isConfirmed) { document.getElementById('delete-form-' + leadId).submit(); } });
}
</script>
@endpush