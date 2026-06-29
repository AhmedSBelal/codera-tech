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

            <!-- Filters -->
            <x-table-filter
                :action="route('dashboard.leads.index')"
                :search-placeholder="__('dashboard.leads.index.search_leads')"
            >
                <div class="col-md-2">
                    <label for="status" class="form-label">{{ __('dashboard.leads.index.status') }}</label>
                    <select name="status" class="form-select me-2" onchange="this.form.submit()">
                        <option value="">{{ __('dashboard.leads.index.all_status') }}</option>
                        @foreach(App\Enums\LeadStatus::labels() as $value => $label)
                            <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            
                <div class="col-md-2">
                    <label for="source" class="form-label">{{ __('dashboard.leads.index.source') }}</label>
                    <select name="source" class="form-select me-2" onchange="this.form.submit()">
                        <option value="">{{ __('dashboard.leads.index.all_sources') }}</option>
                        @foreach(App\Enums\LeadSource::labels() as $value => $label)
                            <option value="{{ $value }}" {{ request('source') == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </x-table-filter>

            <!-- ════════════════════════════════════════════════════
                 DATA TABLE
                 · id              → used by JS to target this table
                 · show-checkboxes → false (no bulk actions needed)
                 · has-rows        → false triggers the empty state
                 · empty-colspan   → must equal total column count (6)
            ════════════════════════════════════════════════════ -->
            <x-data-table
                id="leads-table"
                :show-checkboxes="false"
                :has-rows="$leads->isNotEmpty()"
                :empty-title="__('dashboard.leads.index.no_leads_found')"
                :empty-colspan="6"
            >
                <!-- ── Header ──────────────────────────────────── -->
                <x-slot:header>
                    <th>{{ __('dashboard.leads.index.full_name') }}</th>
                    <th>{{ __('dashboard.leads.index.email') }}</th>
                    <th>{{ __('dashboard.leads.index.phone') }}</th>
                    <th>{{ __('dashboard.leads.index.source') }}</th>
                    <th>{{ __('dashboard.leads.index.status') }}</th>
                    <th class="w-1">{{ __('dashboard.leads.index.actions') }}</th>
                </x-slot:header>

                <!-- ── Empty-state icon ────────────────────────── -->
                <x-slot:emptyIcon>
                    <i class="ti ti-user-plus display-4 text-muted"></i>
                </x-slot:emptyIcon>

                <!-- ── Empty-state action ──────────────────────── -->
                <x-slot:emptyAction>
                    <a href="{{ route('dashboard.leads.create') }}" class="btn btn-primary">
                        <i class="ti ti-plus me-2"></i>{{ __('dashboard.leads.index.add_first_lead') }}
                    </a>
                </x-slot:emptyAction>

                <!-- ── Rows ────────────────────────────────────── -->
                @foreach($leads as $lead)
                    <tr>
                        <td>
                            <a href="{{ route('dashboard.leads.show', $lead) }}" class="text-reset text-decoration-none">
                                <strong>{{ $lead->full_name }}</strong>
                            </a>
                        </td>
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
                                    <a href="{{ route('dashboard.leads.show', $lead) }}">
                                        <i class="ti ti-eye"></i> {{ __('dashboard.leads.index.view') }}
                                    </a>
                                    <a href="{{ route('dashboard.leads.edit', $lead) }}">
                                        <i class="ti ti-edit"></i> {{ __('dashboard.leads.index.edit') }}
                                    </a>
                                    
                                    {{-- Show convert option only if not already enrolled --}}
                                    @if($lead->status !== \App\Enums\LeadStatus::Enrolled->value && !$lead->student)
                                        <form action="{{ route('dashboard.leads.convert', $lead) }}" method="POST" class="convert-form" data-name="{{ $lead->full_name }}">
                                            @csrf
                                            <button type="submit" class="success" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer; padding: 10px 16px; font-size: 14px;">
                                                <i class="ti ti-user-plus"></i> {{ __('dashboard.leads.index.convert_to_student') }}
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('dashboard.students.show', $lead->student->id) }}" class="success">
                                            <i class="ti ti-user-check"></i> {{ __('dashboard.leads.index.view_student') }}
                                        </a>
                                    @endif
                                    
                                    <form action="{{ route('dashboard.leads.destroy', $lead) }}" method="POST" class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="danger" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer; padding: 10px 16px; font-size: 14px;">
                                            <i class="ti ti-trash"></i> {{ __('dashboard.leads.index.delete') }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-data-table>

            <x-pagination :paginator="$leads" />
            
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Delete confirmation with SweetAlert2
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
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
                    form.submit();
                }
            });
        });
    });

    // Convert confirmation with SweetAlert2
    document.querySelectorAll('.convert-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const leadName = form.dataset.name;
            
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
                    form.submit();
                }
            });
        });
    });
});
</script>
@endpush