{{-- resources/views/dashboard/leads/index.blade.php --}}
@extends('layouts.app')

@push('css')
    <style>
        /* --- Custom Styles for a Better UX --- */
        .page-actions .btn-primary {
            background-color: #4f46e5; border-color: #4f46e5; color: white; padding: 10px 20px; border-radius: 8px; font-weight: 500; display: inline-flex; align-items: center; text-decoration: none; transition: background-color 0.2s, border-color 0.2s;
        }
        .page-actions .btn-primary:hover { background-color: #4338ca; border-color: #4338ca; color: white; }

        /* Status badges */
        .lead-status-badges {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }
    </style>
@endpush

@section('page-title', __('dashboard.leads.index.title'))
@section('page-pretitle', __('dashboard.leads.index.management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    @can(\App\Enums\Permission::CREATE_LEADS->value)
        <div class="page-actions">
            <a href="{{ route('dashboard.leads.create') }}" class="btn-primary">
                <i class="ti ti-plus me-2"></i>{{ __('dashboard.leads.index.add_new') }}
            </a>
        </div>
    @endcan
@endsection

@section('content')

<!-- ═══════════════════════════════════════════════════════════════════════
     Status → Badge color map (Tabler "soft" palette, same style as users)
═══════════════════════════════════════════════════════════════════════ -->
@php
    $statusColorMap = [
        \App\Enums\LeadStatus::New->value          => 'bg-blue-lt',
        \App\Enums\LeadStatus::Contacted->value    => 'bg-cyan-lt',
        \App\Enums\LeadStatus::Qualified->value    => 'bg-purple-lt',
        \App\Enums\LeadStatus::Proposal->value     => 'bg-indigo-lt',
        \App\Enums\LeadStatus::Negotiation->value  => 'bg-warning-lt',
        \App\Enums\LeadStatus::Enrolled->value     => 'bg-green-lt',
        \App\Enums\LeadStatus::Lost->value         => 'bg-red-lt',
        \App\Enums\LeadStatus::Closed->value       => 'bg-secondary-lt',
    ];
@endphp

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
                    @can(\App\Enums\Permission::CREATE_LEADS->value)
                        <a href="{{ route('dashboard.leads.create') }}" class="btn btn-primary">
                            <i class="ti ti-plus me-2"></i>{{ __('dashboard.leads.index.add_first_lead') }}
                        </a>
                    @endcan
                </x-slot:emptyAction>

                <!-- ── Rows ────────────────────────────────────── -->
                @foreach($leads as $lead)
                    <tr>
                        <!-- Full Name -->
                        <td>
                            @can(\App\Enums\Permission::VIEW_LEADS->value)
                                <a href="{{ route('dashboard.leads.show', $lead) }}" class="text-reset text-decoration-none">
                                    <strong>{{ $lead->full_name }}</strong>
                                </a>
                            @else
                                <strong>{{ $lead->full_name }}</strong>
                            @endcan
                        </td>

                        <!-- Email -->
                        <td>
                            @if($lead->email)
                                <div class="text-secondary">
                                    <a href="mailto:{{ $lead->email }}" class="text-reset">{{ $lead->email }}</a>
                                </div>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>

                        <!-- Phone -->
                        <td>
                            @if($lead->phone)
                                <div class="text-secondary">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2"/>
                                    </svg>
                                    {{ $lead->phone }}
                                </div>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>

                        <!-- Source -->
                        <td>
                            <span class="badge bg-azure-lt">{{ $lead->source_label }}</span>
                        </td>

                        <!-- Status (colored badges like users) -->
                        <td>
                            <div class="lead-status-badges">
                                <span class="badge badge-sm {{ $statusColorMap[$lead->status->value] ?? 'bg-secondary-lt' }}">
                                    {{ $lead->status_label }}
                                </span>

                                {{-- Extra contextual badge: enrolled → show student link --}}
                                @if($lead->status === \App\Enums\LeadStatus::Enrolled->value && $lead->student)
                                    <span class="badge badge-sm bg-green-lt">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M5 12l5 5l10 -10"/>
                                        </svg>
                                        {{ __('dashboard.leads.index.converted') }}
                                    </span>
                                @endif
                            </div>
                        </td>

                        <!-- Actions (smart inline / dropdown based on count) -->
                        <td>
                            @php
                                /* ── Check permissions ──────────────────────────── */
                                $canView = auth()->user()->can(\App\Enums\Permission::VIEW_LEADS->value);
                                $canEdit = auth()->user()->can(\App\Enums\Permission::EDIT_LEADS->value);
                                $canDelete = auth()->user()->can(\App\Enums\Permission::DELETE_LEADS->value);

                                /* ── Collect available actions for this lead ──────── */
                                $actions = [];

                                // 1) View
                                if ($canView) {
                                    $actions[] = [
                                        'key'   => 'view',
                                        'html'  => '<a href="' . e(route('dashboard.leads.show', $lead)) . '"
                                                    class="btn btn-sm btn-icon btn-primary"
                                                    title="' . e(__('dashboard.leads.index.view')) . '">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
                                                        <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/>
                                                    </svg>
                                                </a>',
                                    ];
                                }

                                // 2) Edit — only if not enrolled AND has permission
                                if ($canEdit && $lead->status->value !== \App\Enums\LeadStatus::Enrolled->value) {
                                    $actions[] = [
                                        'key'  => 'edit',
                                        'html' => '<a href="' . e(route('dashboard.leads.edit', $lead)) . '"
                                                class="btn btn-sm btn-icon btn-outline-primary"
                                                title="' . e(__('dashboard.leads.index.edit')) . '">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/>
                                                    <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/>
                                                    <path d="M16 5l3 3"/>
                                                </svg>
                                            </a>',
                                    ];
                                }

                                // 3) Convert OR View Student
                                if ($lead->status->value !== \App\Enums\LeadStatus::Enrolled->value && !$lead->student) {
                                    if ($canEdit) {
                                        $actions[] = [
                                            'key'  => 'convert',
                                            'html' => '<form action="' . e(route('dashboard.leads.convert', $lead)) . '" method="POST" class="convert-form d-inline" data-name="' . e($lead->full_name) . '">
                                                    ' . csrf_field() . '
                                                    <button type="submit"
                                                            class="btn btn-sm btn-icon btn-outline-success"
                                                            title="' . e(__('dashboard.leads.index.convert_to_student')) . '">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                            <path d="M12 5l0 14"/><path d="M5 12l14 0"/>
                                                        </svg>
                                                    </button>
                                                </form>',
                                        ];
                                    }
                                } elseif ($lead->student && $canView) {
                                    $actions[] = [
                                        'key'  => 'view_student',
                                        'html' => '<a href="' . e(route('dashboard.students.show', $lead->student->id)) . '"
                                                class="btn btn-sm btn-icon btn-outline-success"
                                                title="' . e(__('dashboard.leads.index.view_student')) . '">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M5 12l5 5l10 -10"/>
                                                </svg>
                                            </a>',
                                    ];
                                }

                                // 4) Delete
                                if ($canDelete) {
                                    $actions[] = [
                                        'key'  => 'delete',
                                        'html' => '<form action="' . e(route('dashboard.leads.destroy', $lead)) . '" method="POST" class="delete-form d-inline">
                                                ' . csrf_field() . method_field('DELETE') . '
                                                <button type="submit"
                                                        class="btn btn-sm btn-icon btn-outline-danger"
                                                        title="' . e(__('dashboard.leads.index.delete')) . '">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/>
                                                        <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/>
                                                        <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/>
                                                    </svg>
                                                </button>
                                            </form>',
                                    ];
                                }

                                /* ── Threshold: if total actions > 3 → use dropdown ─ */
                                $threshold   = 3;
                                $total       = count($actions);
                                $useDropdown = $total > $threshold;

                                if ($useDropdown) {
                                    $inlineActions = array_slice($actions, 0, 2);
                                    $dropdownActions = array_slice($actions, 2);
                                } else {
                                    $inlineActions   = $actions;
                                    $dropdownActions = [];
                                }
                            @endphp

                            <div class="btn-list flex-nowrap">

                                @if(count($actions) === 0)
                                    <span class="text-muted">—</span>
                                @endif

                                {{-- ── Inline buttons ──────────────────────────── --}}
                                @foreach($inlineActions as $action)
                                    {!! $action['html'] !!}
                                @endforeach

                                {{-- ── Dropdown for remaining actions ──────────── --}}
                                @if($useDropdown)
                                    <div class="dropdown">
                                        <button class="btn btn-outline-secondary btn-sm dropdown-toggle"
                                                data-bs-toggle="dropdown" aria-expanded="false"
                                                title="{{ __('dashboard.leads.index.more_actions') }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/>
                                                <path d="M12 19m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/>
                                                <path d="M12 5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/>
                                            </svg>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            @foreach($dropdownActions as $action)
                                                @if($action['key'] === 'edit')
                                                    <a class="dropdown-item" href="{{ route('dashboard.leads.edit', $lead) }}">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                            <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/>
                                                            <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/>
                                                            <path d="M16 5l3 3"/>
                                                        </svg>
                                                        {{ __('dashboard.leads.index.edit') }}
                                                    </a>
                                                @elseif($action['key'] === 'convert')
                                                    <form action="{{ route('dashboard.leads.convert', $lead) }}" method="POST" class="convert-form d-block" data-name="{{ $lead->full_name }}">
                                                        @csrf
                                                        <button type="submit" class="dropdown-item text-success">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                                <path d="M12 5l0 14"/><path d="M5 12l14 0"/>
                                                            </svg>
                                                            {{ __('dashboard.leads.index.convert_to_student') }}
                                                        </button>
                                                    </form>
                                                @elseif($action['key'] === 'view_student')
                                                    <a class="dropdown-item text-success" href="{{ route('dashboard.students.show', $lead->student->id) }}">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                            <path d="M5 12l5 5l10 -10"/>
                                                        </svg>
                                                        {{ __('dashboard.leads.index.view_student') }}
                                                    </a>
                                                @elseif($action['key'] === 'delete')
                                                    <div class="dropdown-divider"></div>
                                                    <form action="{{ route('dashboard.leads.destroy', $lead) }}" method="POST" class="delete-form d-block">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                                <path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/>
                                                                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/>
                                                                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/>
                                                            </svg>
                                                            {{ __('dashboard.leads.index.delete') }}
                                                        </button>
                                                    </form>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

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

    /* ── Delete confirmation with SweetAlert2 ─────────────────────── */
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            Swal.fire({
                title:              '{{ __("dashboard.leads.index.delete_confirm_title") }}',
                text:               '{{ __("dashboard.leads.index.delete_confirm") }}',
                icon:               'warning',
                showCancelButton:   true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor:  '#6c757d',
                confirmButtonText:  '{{ __("dashboard.leads.index.delete_confirm_button") }}',
                cancelButtonText:   '{{ __("dashboard.leads.index.cancel") }}'
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        });
    });

    /* ── Convert confirmation with SweetAlert2 ────────────────────── */
    document.querySelectorAll('.convert-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const leadName = form.dataset.name;

            Swal.fire({
                title:              '{{ __("dashboard.leads.index.convert_confirm_title") }}',
                text:               '{{ __("dashboard.leads.index.convert_confirm") }}'.replace(':name', leadName),
                icon:               'info',
                showCancelButton:   true,
                confirmButtonColor: '#059669',
                cancelButtonColor:  '#6c757d',
                confirmButtonText:  '{{ __("dashboard.leads.index.convert_confirm_button") }}',
                cancelButtonText:   '{{ __("dashboard.leads.index.cancel") }}'
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        });
    });

});
</script>
@endpush