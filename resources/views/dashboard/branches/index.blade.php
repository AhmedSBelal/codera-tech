{{-- dashboard.branches.index --}}
@extends('layouts.app')

@section('page-title', __('dashboard.branches.index.page_title'))
@section('page-pretitle', __('dashboard.branches.index.page_pretitle'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
  <a href="{{ route('dashboard.branches.create') }}" class="btn btn-primary">
    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
      <path d="M12 5l0 14" />
      <path d="M5 12l14 0" />
    </svg>
    {{ __('dashboard.branches.index.create_branch') }}
  </a>
@endsection

@section('content')
<div class="row row-deck row-cards">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">{{ __('dashboard.branches.index.all_branches') }}</h3>
      </div>

      <x-table-filter
          :action="route('dashboard.branches.index')"
          :search-placeholder="__('dashboard.branches.index.search_branches')"
      >
          <!-- Status -->
          <div class="col-md-2">
              <label for="status" class="form-label">{{ __('dashboard.branches.index.status') }}</label>
              <select name="status" class="form-select">
                  <option value="">{{ __('dashboard.roles.index.all_status') }}</option>
                  <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>{{ __('dashboard.branches.index.active') }}</option>
                  <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>{{ __('dashboard.branches.index.inactive') }}</option>
              </select>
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
          id="branches-table"
          :show-checkboxes="false"
          :has-rows="$branches->isNotEmpty()"
          :empty-title="__('dashboard.branches.index.no_branches_found')"
          :empty-subtitle="__('dashboard.branches.index.try_adjusting_search')"
          :empty-colspan="7"
      >
          <!-- ── Header ──────────────────────────────────── -->
          <x-slot:header>
              <th>{{ __('dashboard.branches.index.number') }}</th>
              <th>{{ __('dashboard.branches.index.name') }}</th>
              <th>{{ __('dashboard.branches.index.address') }}</th>
              <th>{{ __('dashboard.branches.index.phone') }}</th>
              <th>{{ __('dashboard.branches.index.email') }}</th>
              <th>{{ __('dashboard.branches.index.status') }}</th>
              <th class="w-1">{{ __('dashboard.branches.index.actions') }}</th>
          </x-slot:header>

          <!-- ── Empty-state icon ────────────────────────── -->
          <x-slot:emptyIcon>
              <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-4x text-muted" width="128" height="128" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                  <path d="M3 21l18 0" />
                  <path d="M5 21v-16a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v16" />
                  <path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4" />
                  <path d="M10 9l4 0" />
                  <path d="M12 7l0 4" />
              </svg>
          </x-slot:emptyIcon>

          <!-- ── Empty-state action ──────────────────────── -->
          <x-slot:emptyAction>
              <a href="{{ route('dashboard.branches.create') }}" class="btn btn-primary">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                      <path d="M12 5l0 14" />
                      <path d="M5 12l14 0" />
                  </svg>
                  {{ __('dashboard.branches.index.create_first_branch') }}
              </a>
          </x-slot:emptyAction>

          <!-- ── Rows ────────────────────────────────────── -->
          @foreach($branches as $branch)
              <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>
                      <div class="d-flex py-1 align-items-center">
                          <span class="avatar me-2" style="background-image: url({{ asset('defaults/images/branch-icon.png') }})"></span>
                          <div class="flex-fill">
                              <div class="font-weight-medium">{{ $branch->getTranslation('name', 'ar') }}</div>
                              @if($branch->getTranslation('name', 'en'))
                                  <div class="text-muted">{{ $branch->getTranslation('name', 'en') }}</div>
                              @endif
                          </div>
                      </div>
                  </td>
                  <td>
                      <div class="text-muted">
                          {{ Str::limit($branch->getTranslation('address', app()->getLocale()), 50) }}
                      </div>
                  </td>
                  <td>{{ $branch->phone ?? '-' }}</td>
                  <td>{{ $branch->email ?? '-' }}</td>
                  <td>
                      <form action="{{ route('dashboard.branches.toggle-status', $branch) }}" method="POST" class="d-inline">
                          @csrf
                          <button type="submit" class="btn btn-sm btn-ghost-secondary">
                              @if($branch->is_active)
                                  <span class="badge bg-success">{{ __('dashboard.branches.index.active') }}</span>
                              @else
                                  <span class="badge bg-danger">{{ __('dashboard.branches.index.inactive') }}</span>
                              @endif
                          </button>
                      </form>
                  </td>
                  <td>
                      <div class="btn-list flex-nowrap">
                          <a href="{{ route('dashboard.branches.show', $branch) }}" class="btn btn-sm btn-ghost-primary" title="{{ __('dashboard.branches.index.view') }}">
                              <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                  <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                  <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                  <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                              </svg>
                          </a>
                          <a href="{{ route('dashboard.branches.edit', $branch) }}" class="btn btn-sm btn-ghost-warning" title="{{ __('dashboard.branches.index.edit') }}">
                              <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                  <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                  <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                  <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                  <path d="M16 5l3 3" />
                              </svg>
                          </a>
                          <form action="{{ route('dashboard.branches.destroy', $branch) }}" method="POST" class="d-inline delete-form">
                              @csrf
                              @method('DELETE')
                              <button type="submit" class="btn btn-sm btn-ghost-danger delete-btn" title="{{ __('dashboard.branches.index.delete') }}">
                                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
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

      <x-pagination :paginator="$branches" />
    </div>
  </div>
</div>
@endsection

@push('js')
<script>
  // Delete confirmation
  document.querySelectorAll('.delete-btn').forEach(button => {
    button.addEventListener('click', function(e) {
      e.preventDefault();
      const form = this.closest('.delete-form');
      
      Swal.fire({
        title: '{{ __("dashboard.branches.index.are_you_sure") }}',
        text: '{{ __("dashboard.branches.index.cannot_revert") }}',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: '{{ __("dashboard.branches.index.yes_delete") }}',
        cancelButtonText: '{{ __("dashboard.branches.index.cancel") }}'
      }).then((result) => {
        if (result.isConfirmed) {
          form.submit();
        }
      });
    });
  });
</script>
@endpush