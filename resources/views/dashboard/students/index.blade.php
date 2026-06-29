{{-- dashboard.students.index --}}
@extends('layouts.app')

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

        <!-- Search and Filter -->
        {{-- <div class="card-body border-bottom py-3">
          <form action="{{ route('dashboard.students.index') }}" method="GET">
            <div class="row g-2">
              <div class="col-md-4">
                <div class="input-icon">
                  <span class="input-icon-addon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                      stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                      <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                      <path d="M21 21l-6 -6" />
                    </svg>
                  </span>
                  <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                    placeholder="{{ __('dashboard.students.index.search_students') }}">
                </div>
              </div>
              <div class="col-md-3">
                <select name="status" class="form-select">
                  <option value="">{{ __('dashboard.students.index.all_status') }}</option>
                  <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>
                    {{ __('dashboard.students.index.active') }}</option>
                  <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>
                    {{ __('dashboard.students.index.inactive') }}</option>
                </select>
              </div>
              <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                  {{ __('dashboard.students.index.filter') }}
                </button>
              </div>
              <div class="col-md-2">
                <a href="{{ route('dashboard.students.index') }}" class="btn btn-outline-secondary w-100">
                  {{ __('dashboard.students.index.reset') }}
                </a>
              </div>
            </div>
          </form>
        </div> --}}

        <x-table-filter
          :action="route('dashboard.students.index')"
          :search-placeholder="__('dashboard.users.index.search_users')"
        >
          {{-- Status --}}
          <div class="col-md-2">
              <select name="status" class="form-select">
                  <option value="">{{ __('dashboard.users.index.all_status') }}</option>
                  <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>{{ __('dashboard.users.index.active') }}</option>
                  <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>{{ __('dashboard.users.index.inactive') }}</option>
              </select>
          </div>
                
        </x-table-filter>

        <div class="table-responsive">
          <table class="table card-table table-vcenter text-nowrap datatable">
            <thead>
              <tr>
                <th>{{ __('dashboard.students.index.id') }}</th>
                <th>{{ __('dashboard.students.index.name') }}</th>
                <th>{{ __('dashboard.students.index.email') }}</th>
                <th>{{ __('dashboard.students.index.phone') }}</th>
                <th>{{ __('dashboard.students.index.branches') }}</th>
                <th>{{ __('dashboard.students.index.status') }}</th>
                <th>{{ __('dashboard.students.index.created_at') }}</th>
                <th class="w-1">{{ __('dashboard.students.index.actions') }}</th>
              </tr>
            </thead>
            <tbody>
              @forelse($students as $student)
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
              @empty
                <tr>
                  <td colspan="8" class="text-center py-5">
                    <div class="empty">
                      <div class="empty-img"><img src="{{ asset('tabler/dist/dist/img/undraw_quitting_time_dm8t.svg') }}"
                          height="128" alt="">
                      </div>
                      <p class="empty-title">{{ __('dashboard.students.index.no_students_found') }}</p>
                      <p class="empty-subtitle text-muted">
                        {{ __('dashboard.students.index.try_adjusting_search') }}
                      </p>
                      <div class="empty-action">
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
                      </div>
                    </div>
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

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
@endpush