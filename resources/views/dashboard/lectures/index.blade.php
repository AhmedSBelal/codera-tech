{{-- dashboard.lectures.index --}}
@extends('layouts.app')

@section('page-title', __('dashboard.lectures.index.title'))
@section('page-pretitle', __('dashboard.lectures.index.management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.lectures.create') }}" class="btn btn-primary">
        <i class="ti ti-plus me-2"></i>{{ __('dashboard.lectures.index.add_new') }}
    </a>
@endsection

@section('content')
    <div class="row row-deck row-cards">
        <div class="col-12">
            <div class="card">

                <!-- Filters -->
                <x-table-filter
                    :action="route('dashboard.lectures.index')"
                    :search-placeholder="__('dashboard.lectures.index.search_lectures')"
                >
                    
                    <div class="col-md-2">
                        <label for="group_id" class="form-label">{{ __('dashboard.lectures.index.group') }}</label>
                        <select name="group_id" class="form-select me-2" onchange="this.form.submit()">
                                <option value="">{{ __('dashboard.lectures.index.all_groups') }}</option>
                                @foreach($groups as $group)
                                    <option value="{{ $group->id }}" {{ request('group_id') == $group->id ? 'selected' : '' }}>
                                        {{ $group->name ?: $group->code }}
                                    </option>
                                @endforeach
                            </select>
                    </div>
                
                    
                    <div class="col-md-2">
                        <label for="instructor_id" class="form-label">{{ __('dashboard.lectures.index.instructor') }}</label>
                        <select name="instructor_id" class="form-select me-2" onchange="this.form.submit()">
                        <option value="">{{ __('dashboard.lectures.index.all_instructors') }}</option>
                            @foreach($instructors as $instructor)
                                <option value="{{ $instructor->id }}" {{ request('instructor_id') == $instructor->id ? 'selected' : '' }}>
                                    {{ $instructor->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                

                    <div class="col-md-2">
                        <label for="status" class="form-label">{{ __('dashboard.lectures.index.status') }}</label>
                        <select name="status" class="form-select me-2" onchange="this.form.submit()">
                            <option value="">{{ __('dashboard.lectures.index.all_status') }}</option>
                            <option value="upcoming" {{ request('status') == 'upcoming' ? 'selected' : '' }}>
                                {{ __('dashboard.lectures.index.upcoming') }}
                            </option>
                            <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>
                                {{ __('dashboard.lectures.index.delivered') }}
                            </option>
                            <option value="past" {{ request('status') == 'past' ? 'selected' : '' }}>
                                {{ __('dashboard.lectures.index.past') }}
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label for="date_from" class="form-label">{{ __('dashboard.lectures.index.date_from') }}</label>
                        <input type="date" name="date_from" class="form-control me-2" value="{{ request('date_from') }}"
                        placeholder="{{ __('dashboard.lectures.index.date_from') }}" onchange="this.form.submit()">
                    </div>

                    <div class="col-md-2">
                        <label for="date_to" class="form-label">{{ __('dashboard.lectures.index.date_to') }}</label>
                        <input type="date" name="date_to" class="form-control me-2" value="{{ request('date_to') }}"
                        placeholder="{{ __('dashboard.lectures.index.date_to') }}" onchange="this.form.submit()">
                    </div>

                </x-table-filter>

                <!-- ════════════════════════════════════════════════════
                     DATA TABLE
                     · id              → used by JS to target this table
                     · show-checkboxes → false (no bulk actions needed)
                     · has-rows        → false triggers the empty state
                     · empty-colspan   → must equal total column count (7)
                ════════════════════════════════════════════════════ -->
                <x-data-table
                    id="lectures-table"
                    :show-checkboxes="false"
                    :has-rows="$lectures->isNotEmpty()"
                    :empty-title="__('dashboard.lectures.index.no_lectures_found')"
                    :empty-colspan="7"
                >
                    <!-- ── Header ──────────────────────────────────── -->
                    <x-slot:header>
                        <th>{{ __('dashboard.lectures.index.group') }}</th>
                        <th>{{ __('dashboard.lectures.index.lecture') }}</th>
                        <th>{{ __('dashboard.lectures.index.date') }}</th>
                        <th>{{ __('dashboard.lectures.index.time') }}</th>
                        <th>{{ __('dashboard.lectures.index.instructor') }}</th>
                        <th>{{ __('dashboard.lectures.index.status') }}</th>
                        <th class="w-1">{{ __('dashboard.lectures.index.actions') }}</th>
                    </x-slot:header>

                    <!-- ── Empty-state icon ────────────────────────── -->
                    <x-slot:emptyIcon>
                        <i class="ti ti-calendar-off display-4 text-muted"></i>
                    </x-slot:emptyIcon>

                    <!-- ── Empty-state action ──────────────────────── -->
                    <x-slot:emptyAction>
                        <a href="{{ route('dashboard.lectures.create') }}" class="btn btn-primary">
                            <i class="ti ti-plus me-2"></i>{{ __('dashboard.lectures.index.add_first_lecture') }}
                        </a>
                    </x-slot:emptyAction>

                    <!-- ── Rows ────────────────────────────────────── -->
                    @foreach($lectures as $lecture)
                        <tr>
                            <td>
                                <div>
                                    <div class="font-weight-medium">{{ $lecture->group->name ?: $lecture->group->code }}
                                    </div>
                                    <div class="text-muted">{{ $lecture->group->course->title ?? '' }}</div>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <div class="font-weight-medium">{{ __('dashboard.lectures.index.lecture_number') }}
                                        {{ $lecture->lecture_number }}</div>
                                    @if($lecture->topics_covered)
                                        <div class="text-muted small">{{ Str::limit($lecture->topics_covered, 50) }}</div>
                                    @endif
                                </div>
                            </td>
                            <td>
                                {{ $lecture->date->format('M d, Y') }}
                            </td>
                            <td>
                                {{ $lecture->time_range }}
                                <div class="text-muted small">{{ $lecture->duration_in_minutes }}
                                    {{ __('dashboard.lectures.index.minutes') }}</div>
                            </td>
                            <td>
                                @if($lecture->instructor)
                                    <div class="d-flex align-items-center">
                                        <span class="avatar avatar-sm me-2"
                                            style="background-image: url({{ $lecture->instructor->avatar ?? asset('images/default-avatar.png') }})"></span>
                                        <span>{{ $lecture->instructor->name }}</span>
                                    </div>
                                @else
                                    <span class="text-muted">{{ __('dashboard.lectures.index.not_assigned') }}</span>
                                @endif
                            </td>
                            <td>
                                @if($lecture->delivered)
                                    <span class="badge bg-green">{{ __('dashboard.lectures.index.delivered') }}</span>
                                @elseif($lecture->date->isPast())
                                    <span class="badge bg-red">{{ __('dashboard.lectures.index.missed') }}</span>
                                @else
                                    <span class="badge bg-blue">{{ __('dashboard.lectures.index.upcoming') }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-list flex-nowrap">
                                    <a href="{{ route('dashboard.lectures.show', $lecture->id) }}"
                                        class="btn btn-sm btn-outline-primary"
                                        title="{{ __('dashboard.lectures.index.view') }}">
                                        <i class="ti ti-eye me-1"></i>
                                        <span>{{ __('dashboard.lectures.index.view') }}</span>
                                    </a>
                                    <a href="{{ route('dashboard.lectures.edit', $lecture->id) }}"
                                        class="btn btn-sm btn-outline-secondary"
                                        title="{{ __('dashboard.lectures.index.edit') }}">
                                        <i class="ti ti-edit me-1"></i>
                                        <span>{{ __('dashboard.lectures.index.edit') }}</span>
                                    </a>
                                    @if(!$lecture->delivered)
                                        <form action="{{ route('dashboard.lectures.mark-delivered', $lecture->id) }}"
                                            method="POST" class="d-inline mark-delivered-form">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-success"
                                                title="{{ __('dashboard.lectures.index.mark_delivered') }}">
                                                <i class="ti ti-check me-1"></i>
                                                <span>{{ __('dashboard.lectures.index.mark_delivered') }}</span>
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('dashboard.lectures.destroy', $lecture->id) }}" method="POST"
                                        class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                            title="{{ __('dashboard.lectures.index.delete') }}">
                                            <i class="ti ti-trash me-1"></i>
                                            <span>{{ __('dashboard.lectures.index.delete') }}</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-data-table>

                <x-pagination :paginator="$lectures" />
                
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Check for success/error messages in URL
            const urlParams = new URLSearchParams(window.location.search);

            if (urlParams.get('success')) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: urlParams.get('success'),
                    timer: 3000,
                    showConfirmButton: false
                });
            }

            if (urlParams.get('error')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: urlParams.get('error'),
                    timer: 3000,
                    showConfirmButton: false
                });
            }

            // Delete confirmation with SweetAlert2
            document.querySelectorAll('.delete-form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    Swal.fire({
                        title: '{{ __("dashboard.lectures.index.delete_confirm_title") }}',
                        text: '{{ __("dashboard.lectures.index.delete_confirm") }}',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: '{{ __("dashboard.lectures.index.delete_confirm_button") }}',
                        cancelButtonText: '{{ __("dashboard.lectures.index.cancel") }}'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });

            // Mark as delivered confirmation with SweetAlert2
            document.querySelectorAll('.mark-delivered-form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    Swal.fire({
                        title: '{{ __("dashboard.lectures.index.mark_delivered_confirm") }}',
                        text: '{{ __("dashboard.lectures.index.mark_delivered_confirm") }}',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#28a745',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '{{ __("dashboard.lectures.index.yes_mark_delivered") }}',
                        cancelButtonText: '{{ __("dashboard.lectures.index.cancel") }}'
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