{{-- dashboard.students.index --}}
{{-- @extends('layouts.app')

@section('page-title', __('dashboard.students.index.page_title'))
@section('page-pretitle', __('dashboard.students.index.page_pretitle'))

@section('page-header')
  <!-- This ensures the section has content -->
@endsection

@section('page-actions')
  <a href="{{ route('dashboard.students.create') }}" class="btn btn-primary">
    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
      stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
      <path stroke="none" d="M0 0h24v24H0z" fill="none" />
      <path d="M12 5l0 14" />
      <path d="M5 12l14 0" />
    </svg>
    {{ __('dashboard.students.index.add_student') }}
  </a>
@endsection

@section('content')
  <div class="row row-deck row-cards">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">{{ __('dashboard.students.index.students_list') }}</h3>
        </div>

        <x-table-filter
          :action="route('dashboard.students.index')"
          :search-placeholder="__('dashboard.students.index.search_students')"
        >
          <!-- Status -->
          <div class="col-md-2">
            <label for="status" class="form-label">{{ __('dashboard.students.index.status') }}</label>
              <select name="status" class="form-select">
                  <option value="">{{ __('dashboard.students.index.all_status') }}</option>
                  <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>{{ __('dashboard.students.index.active') }}</option>
                  <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>{{ __('dashboard.students.index.inactive') }}</option>
              </select>
          </div>
        </x-table-filter>

        <!-- ════════════════════════════════════════════════════
             DATA TABLE
             · id              → used by JS to target this table
             · show-checkboxes → false (no bulk actions needed)
             · has-rows        → false triggers the empty state
             · empty-colspan   → must equal total column count (8)
        ════════════════════════════════════════════════════ -->
        <x-data-table
            id="students-table"
            :show-checkboxes="false"
            :has-rows="$students->isNotEmpty()"
            :empty-title="__('dashboard.students.index.no_students_found')"
            :empty-subtitle="__('dashboard.students.index.try_adjusting_search')"
            :empty-colspan="8"
        >
            <!-- ── Header ──────────────────────────────────── -->
            <x-slot:header>
                <th>{{ __('dashboard.students.index.id') }}</th>
                <th>{{ __('dashboard.students.index.name') }}</th>
                <th>{{ __('dashboard.students.index.email') }}</th>
                <th>{{ __('dashboard.students.index.phone') }}</th>
                <th>{{ __('dashboard.students.index.branches') }}</th>
                <th>{{ __('dashboard.students.index.status') }}</th>
                <th>{{ __('dashboard.students.index.created_at') }}</th>
                <th class="w-1">{{ __('dashboard.students.index.actions') }}</th>
            </x-slot:header>

            <!-- ── Empty-state icon ────────────────────────── -->
            <x-slot:emptyIcon>
                <img src="{{ asset('tabler/dist/dist/img/undraw_quitting_time_dm8t.svg') }}" height="128" alt="">
            </x-slot:emptyIcon>

            <!-- ── Empty-state action ──────────────────────── -->
            <x-slot:emptyAction>
                <a href="{{ route('dashboard.students.create') }}" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                        stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M12 5l0 14" />
                        <path d="M5 12l14 0" />
                    </svg>
                    {{ __('dashboard.students.index.add_first_student') }}
                </a>
            </x-slot:emptyAction>

            <!-- ── Rows ────────────────────────────────────── -->
            @foreach($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>
                        <div class="d-flex py-1 align-items-center">
                            <span class="avatar me-2">{{ substr($student->name, 0, 2) }}</span>
                            <div class="flex-fill">
                                <div class="font-weight-medium">{{ $student->name }}</div>
                            </div>
                        </div>
                    </td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->phone ?? '-' }}</td>
                    <td>
                        @if ($student->branches->count() > 0)
                            @foreach ($student->branches as $branch)
                                <span class="badge bg-blue-lt">{{ $branch->name }}</span>
                            @endforeach
                        @else
                            <span class="text-muted">{{ __('dashboard.students.index.no_branches') }}</span>
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('dashboard.students.toggle-status', $student) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-ghost-secondary p-0 border-0">
                                @if ($student->is_active)
                                    <span class="badge bg-success">{{ __('dashboard.students.index.active') }}</span>
                                @else
                                    <span class="badge bg-danger">{{ __('dashboard.students.index.inactive') }}</span>
                                @endif
                            </button>
                        </form>
                    </td>
                    <td>{{ $student->created_at->format('Y-m-d') }}</td>
                    <td>
                        <div class="btn-list flex-nowrap">
                            <a href="{{ route('dashboard.students.show', $student) }}"
                                class="btn btn-sm btn-icon btn-ghost-secondary" data-bs-toggle="tooltip"
                                title="{{ __('dashboard.students.index.view') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                                    stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                    <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                </svg>
                            </a>
                            <a href="{{ route('dashboard.students.edit', $student) }}"
                                class="btn btn-sm btn-icon btn-ghost-secondary" data-bs-toggle="tooltip"
                                title="{{ __('dashboard.students.index.edit') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                                    stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                    <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                    <path d="M16 5l3 3" />
                                </svg>
                            </a>
                            <form action="{{ route('dashboard.students.destroy', $student) }}" method="POST"
                                class="d-inline delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-icon btn-ghost-danger" data-bs-toggle="tooltip"
                                    title="{{ __('dashboard.students.index.delete') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                                        stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M4 7l16 0" />
                                        <path d="M10 11l0 6" />
                                        <path d="M14 11l0 6" />
                                        <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                        <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-data-table>

        <x-pagination :paginator="$students" />
        
      </div>
    </div>
  </div>
@endsection

@push('js')
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // Initialize tooltips if Bootstrap is available
      if (typeof bootstrap !== 'undefined') {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
          return new bootstrap.Tooltip(tooltipTriggerEl)
        })
      }
      
      // Handle delete confirmation
      if (typeof Swal !== 'undefined') {
        document.querySelectorAll('.delete-form').forEach(form => {
          form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            Swal.fire({
              title: "{{ __('dashboard.students.index.confirm_delete_title') }}",
              text: "{{ __('dashboard.students.index.confirm_delete') }}",
              icon: 'warning',
              showCancelButton: true,
              confirmButtonText: "{{ __('dashboard.students.index.yes_delete') }}",
              cancelButtonText: "{{ __('dashboard.students.index.cancel') }}",
              reverseButtons: true,
              confirmButtonColor: '#d33',
              cancelButtonColor: '#aaa'
            }).then((result) => {
              if (result.isConfirmed) {
                form.submit();
              }
            });
          });
        });
      }
    });
  </script>
@endpush --}}

{{-- resources/views/dashboard/students/index.blade.php --}}
@extends('layouts.app')

@push('css')
    <style>
        /* --- Custom Styles for a Better UX --- */
        .page-actions .btn-primary {
            background-color: #4f46e5; border-color: #4f46e5; color: white; padding: 10px 20px; border-radius: 8px; font-weight: 500; display: inline-flex; align-items: center; text-decoration: none; transition: background-color 0.2s, border-color 0.2s;
        }
        .page-actions .btn-primary:hover { background-color: #4338ca; border-color: #4338ca; color: white; }

        /* Status toggle badge — clickable but looks like a badge */
        .status-toggle-form { display: inline; }
        .status-toggle-btn {
            background: none; border: none; padding: 0; cursor: pointer;
            display: inline-flex; align-items: center; gap: .25rem;
            transition: opacity .15s;
        }
        .status-toggle-btn:hover { opacity: .8; }
        .status-toggle-btn:focus { outline: none; box-shadow: none; }
    </style>
@endpush

@section('page-title', __('dashboard.students.index.page_title'))
@section('page-pretitle', __('dashboard.students.index.page_pretitle'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <div class="page-actions">
        <a href="{{ route('dashboard.students.create') }}" class="btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M12 5l0 14"/><path d="M5 12l14 0"/>
            </svg>
            {{ __('dashboard.students.index.add_student') }}
        </a>
    </div>
@endsection

@section('content')

<div class="row row-deck row-cards">
    <div class="col-12">
        <div class="card">

            <!-- Filters -->
            <x-table-filter
                :action="route('dashboard.students.index')"
                :search-placeholder="__('dashboard.students.index.search_students')"
            >
                <div class="col-md-2">
                    <label for="status" class="form-label">{{ __('dashboard.students.index.status') }}</label>
                    <select name="status" class="form-select">
                        <option value="">{{ __('dashboard.students.index.all_status') }}</option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>{{ __('dashboard.students.index.active') }}</option>
                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>{{ __('dashboard.students.index.inactive') }}</option>
                    </select>
                </div>
            </x-table-filter>

            <!-- ════════════════════════════════════════════════════
                 DATA TABLE
                 · id              → used by JS to target this table
                 · show-checkboxes → false (no bulk actions needed)
                 · has-rows        → false triggers the empty state
                 · empty-colspan   → must equal total column count (8)
            ════════════════════════════════════════════════════ -->
            <x-data-table
                id="students-table"
                :show-checkboxes="false"
                :has-rows="$students->isNotEmpty()"
                :empty-title="__('dashboard.students.index.no_students_found')"
                :empty-subtitle="__('dashboard.students.index.try_adjusting_search')"
                :empty-colspan="8"
            >
                <!-- ── Header ──────────────────────────────────── -->
                <x-slot:header>
                    <th>{{ __('dashboard.students.index.id') }}</th>
                    <th>{{ __('dashboard.students.index.name') }}</th>
                    <th>{{ __('dashboard.students.index.email') }}</th>
                    <th>{{ __('dashboard.students.index.phone') }}</th>
                    <th>{{ __('dashboard.students.index.branches') }}</th>
                    <th>{{ __('dashboard.students.index.status') }}</th>
                    <th>{{ __('dashboard.students.index.created_at') }}</th>
                    <th class="w-1">{{ __('dashboard.students.index.actions') }}</th>
                </x-slot:header>

                <!-- ── Empty-state icon ────────────────────────── -->
                <x-slot:emptyIcon>
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-4x text-muted" width="128" height="128" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M22 9l-10 -4l-10 4l10 4l10 -4v6"/>
                        <path d="M6 10.5v6c0 1.657 2.686 3 6 3s6 -1.343 6 -3v-6"/>
                    </svg>
                </x-slot:emptyIcon>

                <!-- ── Empty-state action ──────────────────────── -->
                <x-slot:emptyAction>
                    <a href="{{ route('dashboard.students.create') }}" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 5l0 14"/><path d="M5 12l14 0"/>
                        </svg>
                        {{ __('dashboard.students.index.add_first_student') }}
                    </a>
                </x-slot:emptyAction>

                <!-- ── Rows ────────────────────────────────────── -->
                @foreach($students as $student)
                    <tr>
                        <!-- ID -->
                        <td>
                            <span class="text-secondary">#{{ $student->id }}</span>
                        </td>

                        <!-- Name (with avatar) -->
                        <td>
                            <div class="d-flex py-1 align-items-center">
                                <span class="avatar me-2" style="background-image: url(https://ui-avatars.com/api/?name={{ urlencode($student->name) }}&background=random&color=fff)">
                                    {{ substr($student->name, 0, 2) }}
                                </span>
                                <div class="flex-fill">
                                    <a href="{{ route('dashboard.students.show', $student) }}" class="text-reset text-decoration-none">
                                        <div class="font-weight-medium">{{ $student->name }}</div>
                                    </a>
                                </div>
                            </div>
                        </td>

                        <!-- Email -->
                        <td>
                            @if($student->email)
                                <div class="text-secondary">
                                    <a href="mailto:{{ $student->email }}" class="text-reset">{{ $student->email }}</a>
                                </div>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>

                        <!-- Phone -->
                        <td>
                            @if($student->phone)
                                <div class="text-secondary">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2"/>
                                    </svg>
                                    {{ $student->phone }}
                                </div>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>

                        <!-- Branches -->
                        <td>
                            @if($student->branches->count() > 0)
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($student->branches->take(2) as $branch)
                                        <span class="badge bg-blue-lt">{{ $branch->name }}</span>
                                    @endforeach
                                    @if($student->branches->count() > 2)
                                        <span class="badge bg-secondary-lt">+{{ $student->branches->count() - 2 }}</span>
                                    @endif
                                </div>
                            @else
                                <span class="text-muted">{{ __('dashboard.students.index.no_branches') }}</span>
                            @endif
                        </td>

                        <!-- Status (soft badge + clickable toggle, same palette as leads) -->
                        <td>
                            <form action="{{ route('dashboard.students.toggle-status', $student) }}" method="POST" class="status-toggle-form">
                                @csrf
                                <button type="submit"
                                        class="status-toggle-btn"
                                        title="{{ $student->is_active ? __('dashboard.students.index.click_to_deactivate') : __('dashboard.students.index.click_to_activate') }}"
                                        data-bs-toggle="tooltip">
                                    @if($student->is_active)
                                        <span class="badge badge-sm bg-green-lt">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M5 12l5 5l10 -10"/>
                                            </svg>
                                            {{ __('dashboard.students.index.active') }}
                                        </span>
                                    @else
                                        <span class="badge badge-sm bg-red-lt">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M18 6l-12 12"/><path d="M6 6l12 12"/>
                                            </svg>
                                            {{ __('dashboard.students.index.inactive') }}
                                        </span>
                                    @endif
                                </button>
                            </form>
                        </td>

                        <!-- Created -->
                        <td>
                            <div class="text-secondary">{{ $student->created_at->format('M d, Y') }}</div>
                        </td>

                        <!-- Actions (smart inline / dropdown based on count) -->
                        <td>
                            @php
                                /* ── Collect available actions for this student ─── */
                                $actions = [];

                                // 1) View — always available
                                $actions[] = [
                                    'key'  => 'view',
                                    'html' => '<a href="' . e(route('dashboard.students.show', $student)) . '"
                                               class="btn btn-sm btn-icon btn-primary"
                                               title="' . e(__('dashboard.students.index.view')) . '">
                                               <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                   <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                   <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
                                                   <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/>
                                               </svg>
                                           </a>',
                                ];

                                // 2) Edit — always available
                                $actions[] = [
                                    'key'  => 'edit',
                                    'html' => '<a href="' . e(route('dashboard.students.edit', $student)) . '"
                                               class="btn btn-sm btn-icon btn-outline-primary"
                                               title="' . e(__('dashboard.students.index.edit')) . '">
                                               <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                   <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                   <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/>
                                                   <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/>
                                                   <path d="M16 5l3 3"/>
                                               </svg>
                                           </a>',
                                ];

                                // 3) Delete — always available
                                $actions[] = [
                                    'key'  => 'delete',
                                    'html' => '<form action="' . e(route('dashboard.students.destroy', $student)) . '" method="POST" class="delete-form d-inline">
                                               ' . csrf_field() . method_field('DELETE') . '
                                               <button type="submit"
                                                       class="btn btn-sm btn-icon btn-outline-danger"
                                                       title="' . e(__('dashboard.students.index.delete')) . '">
                                                   <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                       <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                       <path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/>
                                                       <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/>
                                                       <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/>
                                                   </svg>
                                               </button>
                                           </form>',
                                ];

                                /* ── Threshold: if total actions > 3 → use dropdown ─ */
                                $threshold   = 3;
                                $total       = count($actions);
                                $useDropdown = $total > $threshold;

                                if ($useDropdown) {
                                    $inlineActions   = array_slice($actions, 0, 2);
                                    $dropdownActions = array_slice($actions, 2);
                                } else {
                                    $inlineActions   = $actions;
                                    $dropdownActions = [];
                                }
                            @endphp

                            <div class="btn-list flex-nowrap">

                                {{-- ── Inline buttons ──────────────────────────── --}}
                                @foreach($inlineActions as $action)
                                    {!! $action['html'] !!}
                                @endforeach

                                {{-- ── Dropdown for remaining actions ──────────── --}}
                                @if($useDropdown)
                                    <div class="dropdown">
                                        <button class="btn btn-outline-secondary btn-sm dropdown-toggle"
                                                data-bs-toggle="dropdown" aria-expanded="false"
                                                title="{{ __('dashboard.students.index.more_actions') }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/>
                                                <path d="M12 19m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/>
                                                <path d="M12 5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/>
                                            </svg>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            @foreach($dropdownActions as $action)
                                                @if($action['key'] === 'view')
                                                    <a class="dropdown-item" href="{{ route('dashboard.students.show', $student) }}">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                            <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
                                                            <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/>
                                                        </svg>
                                                        {{ __('dashboard.students.index.view') }}
                                                    </a>
                                                @elseif($action['key'] === 'edit')
                                                    <a class="dropdown-item" href="{{ route('dashboard.students.edit', $student) }}">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                            <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/>
                                                            <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/>
                                                            <path d="M16 5l3 3"/>
                                                        </svg>
                                                        {{ __('dashboard.students.index.edit') }}
                                                    </a>
                                                @elseif($action['key'] === 'delete')
                                                    <div class="dropdown-divider"></div>
                                                    <form action="{{ route('dashboard.students.destroy', $student) }}" method="POST" class="delete-form d-block">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                                <path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/>
                                                                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/>
                                                                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/>
                                                            </svg>
                                                            {{ __('dashboard.students.index.delete') }}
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

            <x-pagination :paginator="$students" />

        </div>
    </div>
</div>
@endsection

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function() {

    /* ── Initialize tooltips ─────────────────────────────────────── */
    if (typeof bootstrap !== 'undefined') {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (el) { return new bootstrap.Tooltip(el); });
    }

    /* ── Delete confirmation with SweetAlert2 ────────────────────── */
    if (typeof Swal !== 'undefined') {
        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                Swal.fire({
                    title:              "{{ __('dashboard.students.index.confirm_delete_title') }}",
                    text:               "{{ __('dashboard.students.index.confirm_delete') }}",
                    icon:               'warning',
                    showCancelButton:   true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor:  '#6c757d',
                    confirmButtonText:  "{{ __('dashboard.students.index.yes_delete') }}",
                    cancelButtonText:   "{{ __('dashboard.students.index.cancel') }}",
                    reverseButtons:     true,
                }).then((result) => {
                    if (result.isConfirmed) form.submit();
                });
            });
        });
    }

});
</script>
@endpush