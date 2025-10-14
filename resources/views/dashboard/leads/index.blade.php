{{-- resources/views/dashboard/leads/index.blade.php --}}
@extends('layouts.app')

@push('css')
<style>
    /* --- Custom Styles for a Better UX --- */
    .page-actions .btn-primary {
        background-color: #4f46e5; border-color: #4f46e5; color: white; padding: 10px 20px; border-radius: 8px; font-weight: 500; display: inline-flex; align-items: center; text-decoration: none; transition: background-color 0.2s, border-color 0.2s;
    }
    .page-actions .btn-primary:hover { background-color: #4338ca; border-color: #4338ca; color: white; }
    .action-dropdown { position: relative; }
    .action-dropdown-btn { background: #f3f4f6; border: 1px solid #d1d5db; color: #374151; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-size: 14px; transition: background-color 0.2s; }
    .action-dropdown-btn:hover { background-color: #e5e7eb; }
    .action-dropdown-menu { display: none; position: absolute; right: 0; top: 100%; background-color: white; border: 1px solid #d1d5db; border-radius: 6px; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); z-index: 50; min-width: 150px; overflow: hidden; }
    .action-dropdown:hover .action-dropdown-menu { display: block; }
    .action-dropdown-menu a { display: block; padding: 10px 16px; color: #374151; text-decoration: none; font-size: 14px; transition: background-color 0.2s; }
    .action-dropdown-menu a:hover { background-color: #f9fafb; color: #4f46e5; }
    .action-dropdown-menu a i { margin-right: 8px; }
    .action-dropdown-menu .danger { color: #dc2626; }
    .action-dropdown-menu .danger:hover { background-color: #fef2f2; color: #b91c1c; }
    .action-dropdown-menu .success { color: #059669; }
    .action-dropdown-menu .success:hover { background-color: #f0fdf4; color: #047857; }
    .badge-enrolled { background-color: #10b981; }
</style>
@endpush

@section('page-title', __('dashboard.leads.index.title'))
@section('page-pretitle', __('dashboard.leads.index.management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <div class="page-actions">
        <a href="{{ route('dashboard.leads.create') }}" class="btn-primary">
            <i class="ti ti-plus me-2"></i>{{ __('dashboard.leads.index.add_new') }}
        </a>
    </div>
@endsection

@section('content')
<div class="row row-deck row-cards">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.leads.index.list') }}</h3>
                
                <!-- FILTER FORM -->
                <div class="card-actions">
                    <form method="GET" action="{{ route('dashboard.leads.index') }}" class="d-flex">
                        <div class="input-icon me-2">
                            <span class="input-icon-addon"><i class="ti ti-search"></i></span>
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="{{ __('dashboard.leads.index.search_placeholder') }}">
                        </div>
                        <select name="status" class="form-select me-2" onchange="this.form.submit()">
                            <option value="">{{ __('dashboard.leads.index.all_status') }}</option>
                            @foreach(App\Enums\LeadStatus::labels() as $value => $label)
                                <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        <select name="source" class="form-select me-2" onchange="this.form.submit()">
                            <option value="">{{ __('dashboard.leads.index.all_sources') }}</option>
                            @foreach(App\Enums\LeadSource::labels() as $value => $label)
                                <option value="{{ $value }}" {{ request('source') == $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        <a href="{{ route('dashboard.leads.index') }}" class="btn btn-outline-secondary">{{ __('dashboard.leads.index.reset') }}</a>
                    </form>
                </div>
            </div>
            
            @if (session('success'))
                <div class="alert alert-success m-3" role="alert">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger m-3" role="alert">{{ session('error') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap datatable">
                    <thead>
                        <tr>
                            <th>{{ __('dashboard.leads.index.full_name') }}</th>
                            <th>{{ __('dashboard.leads.index.email') }}</th>
                            <th>{{ __('dashboard.leads.index.phone') }}</th>
                            <th>{{ __('dashboard.leads.index.source') }}</th>
                            <th>{{ __('dashboard.leads.index.status') }}</th>
                            <th class="w-1"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($leads as $lead)
                            <tr>
                                <td><a href="{{ route('dashboard.leads.show', $lead) }}" class="text-reset text-decoration-none"><strong>{{ $lead->full_name }}</strong></a></td>
                                <td>{{ $lead->email ?? '-' }}</td>
                                <td>{{ $lead->phone }}</td>
                                <td>{{ $lead->source_label }}</td>
                                <td>
                                    <span class="badge {{ $lead->status === \App\Enums\LeadStatus::Enrolled->value ? 'badge-enrolled' : 'bg-blue' }}">
                                        {{ $lead->status_label }}
                                    </span>
                                </td>
                                <td>
                                    <div class="action-dropdown">
                                        <button class="action-dropdown-btn">Actions <i class="ti ti-chevron-down"></i></button>
                                        <div class="action-dropdown-menu">
                                            <a href="{{ route('dashboard.leads.show', $lead) }}"><i class="ti ti-eye"></i> {{ __('dashboard.leads.index.view') }}</a>
                                            <a href="{{ route('dashboard.leads.edit', $lead) }}"><i class="ti ti-edit"></i> {{ __('dashboard.leads.index.edit') }}</a>
                                            
                                            {{-- Show convert option only if not already enrolled --}}
                                            @if($lead->status !== \App\Enums\LeadStatus::Enrolled->value && !$lead->student)
                                                <form action="{{ route('dashboard.leads.convert', $lead) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    <button type="button" class="success" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer; padding: 10px 16px; font-size: 14px;" onclick="confirmConvert(event, '{{ $lead->id }}', '{{ $lead->full_name }}')">
                                                        <i class="ti ti-user-plus"></i> {{ __('dashboard.leads.index.convert_to_student') }}
                                                    </button>
                                                </form>
                                            @else
                                                <a href="{{ route('dashboard.students.show', $lead->student->id) }}" class="success">
                                                    <i class="ti ti-user-check"></i> {{ __('dashboard.leads.index.view_student') }}
                                                </a>
                                            @endif
                                            
                                            <form action="{{ route('dashboard.leads.destroy', $lead) }}" method="POST" style="display: inline;">
                                                @csrf @method('DELETE')
                                                <button type="button" class="danger" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer; padding: 10px 16px; font-size: 14px;" onclick="confirmDelete(event, '{{ $lead->id }}')">
                                                    <i class="ti ti-trash"></i> {{ __('dashboard.leads.index.delete') }}
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <i class="ti ti-user-plus display-4 text-muted"></i>
                                    <p class="mt-2 text-muted">{{ __('dashboard.leads.index.no_leads_found') }}</p>
                                    <a href="{{ route('dashboard.leads.create') }}" class="btn btn-primary"><i class="ti ti-plus me-2"></i>{{ __('dashboard.leads.index.add_first_lead') }}</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer d-flex align-items-center">
                <p class="m-0 text-muted">{{ __('dashboard.leads.index.showing', ['from' => $leads->firstItem(), 'to' => $leads->lastItem(), 'total' => $leads->total()]) }}</p>
                <ul class="pagination m-0 ms-auto">{{ $leads->links() }}</ul>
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
        title: '{{ __("dashboard.leads.index.delete_confirm_title") }}', 
        text: '{{ __("dashboard.leads.index.delete_confirm") }}', 
        icon: 'warning', 
        showCancelButton: true,
        confirmButtonColor: '#dc3545', 
        cancelButtonColor: '#6c757d',
        confirmButtonText: '{{ __("dashboard.leads.index.delete_confirm_button") }}', 
        cancelButtonText: '{{ __("dashboard.leads.index.cancel") }}'
    }).then((result) => { 
        if (result.isConfirmed) { 
            event.target.closest('form').submit(); 
        } 
    });
}

function confirmConvert(event, leadId, leadName) {
    event.preventDefault();
    Swal.fire({
        title: '{{ __("dashboard.leads.index.convert_confirm_title") }}', 
        text: '{{ __("dashboard.leads.index.convert_confirm") }}'.replace(':name', leadName), 
        icon: 'info', 
        showCancelButton: true,
        confirmButtonColor: '#059669', 
        cancelButtonColor: '#6c757d',
        confirmButtonText: '{{ __("dashboard.leads.index.convert_confirm_button") }}', 
        cancelButtonText: '{{ __("dashboard.leads.index.cancel") }}'
    }).then((result) => { 
        if (result.isConfirmed) { 
            event.target.closest('form').submit(); 
        } 
    });
}
</script>
@endpush