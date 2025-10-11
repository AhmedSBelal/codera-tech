{{-- resources/views/dashboard/partners/index.blade.php --}}
{{-- @extends('layouts.app')

@section('page-title', __('dashboard.partners.index.title'))
@section('page-pretitle', __('dashboard.partners.index.management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.partners.create') }}" class="btn btn-primary">
        <i class="ti ti-plus me-2"></i>{{ __('dashboard.partners.index.add_new') }}
    </a>
@endsection

@section('content')
<div class="row row-deck row-cards">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.partners.index.list') }}</h3>
                
                <!-- FILTER FORM -->
                <div class="card-actions">
                    <form method="GET" action="{{ route('dashboard.partners.index') }}" class="d-flex">
                        <div class="input-icon me-2">
                            <span class="input-icon-addon">
                                <i class="ti ti-search"></i>
                            </span>
                            <input type="text" 
                                   name="search" 
                                   value="{{ request('search') }}" 
                                   class="form-control" 
                                   placeholder="{{ __('dashboard.partners.index.search_name') }}">
                        </div>

                        <select name="type" class="form-select me-2" onchange="this.form.submit()">
                            <option value="">{{ __('dashboard.partners.index.all_types') }}</option>
                            @foreach(\App\Enums\PartnerType::labels() as $value => $label)
                                <option value="{{ $value }}" {{ request('type') == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        
                        <select name="is_active" class="form-select me-2" onchange="this.form.submit()">
                            <option value="">{{ __('dashboard.partners.index.all_status') }}</option>
                            <option value="1" {{ request('is_active') == '1' ? 'selected' : '' }}>
                                {{ __('dashboard.partners.index.active') }}
                            </option>
                            <option value="0" {{ request('is_active') == '0' ? 'selected' : '' }}>
                                {{ __('dashboard.partners.index.inactive') }}
                            </option>
                        </select>

                        <a href="{{ route('dashboard.partners.index') }}" class="btn btn-outline-secondary">
                            {{ __('dashboard.partners.index.reset') }}
                        </a>
                    </form>
                </div>
            </div>
            
            <!-- Success Message -->
            @if (session('success'))
                <div class="alert alert-success m-3" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap datatable">
                    <thead>
                        <tr>
                            <th>{{ __('dashboard.partners.index.name') }}</th>
                            <th>{{ __('dashboard.partners.index.type') }}</th>
                            <th>{{ __('dashboard.partners.index.email') }}</th>
                            <th>{{ __('dashboard.partners.index.phone') }}</th>
                            <th>{{ __('dashboard.partners.index.status') }}</th>
                            <th class="w-1"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($partners as $partner)
                            <tr>
                                <td>
                                    <a href="{{ route('dashboard.partners.show', $partner) }}" class="text-reset">
                                        {{ $partner->name }}
                                    </a>
                                </td>
                                <td>{{ \App\Enums\PartnerType::labels()[$partner->type] ?? $partner->type }}</td>
                                <td>{{ $partner->email ?? '-' }}</td>
                                <td>{{ $partner->phone ?? '-' }}</td>
                                <td>
                                    @if($partner->is_active)
                                        <span class="badge bg-green">{{ __('dashboard.partners.index.active') }}</span>
                                    @else
                                        <span class="badge bg-red">{{ __('dashboard.partners.index.inactive') }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-list flex-nowrap">
                                        <a href="{{ route('dashboard.partners.show', $partner) }}" class="btn btn-sm btn-outline-primary" title="{{ __('dashboard.partners.index.view') }}">
                                            <i class="ti ti-eye"></i>
                                        </a>
                                        <a href="{{ route('dashboard.partners.edit', $partner) }}" class="btn btn-sm btn-outline-secondary" title="{{ __('dashboard.partners.index.edit') }}">
                                            <i class="ti ti-edit"></i>
                                        </a>
                                        <form action="{{ route('dashboard.partners.destroy', $partner) }}" method="POST" class="d-inline" id="delete-form-{{ $partner->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-sm btn-outline-danger" title="{{ __('dashboard.partners.index.delete') }}" onclick="confirmDelete(event, '{{ $partner->id }}')">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <i class="ti ti-users display-4 text-muted"></i>
                                    <p class="mt-2 text-muted">{{ __('dashboard.partners.index.no_partners_found') }}</p>
                                    <a href="{{ route('dashboard.partners.create') }}" class="btn btn-primary">
                                        <i class="ti ti-plus me-2"></i>{{ __('dashboard.partners.index.add_first_partner') }}
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer d-flex align-items-center">
                <p class="m-0 text-muted">{{ __('dashboard.partners.index.showing', ['from' => $partners->firstItem(), 'to' => $partners->lastItem(), 'total' => $partners->total()]) }}</p>
                <ul class="pagination m-0 ms-auto">
                    {{ $partners->links() }}
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
function confirmDelete(event, partnerId) {
    event.preventDefault();
    Swal.fire({
        title: '{{ __("dashboard.partners.index.delete_confirm_title") }}',
        text: '{{ __("dashboard.partners.index.delete_confirm") }}',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: '{{ __("dashboard.partners.index.delete_confirm_button") }}',
        cancelButtonText: '{{ __("dashboard.partners.index.cancel") }}'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + partnerId).submit();
        }
    });
}
</script>
@endpush --}}


{{-- resources/views/dashboard/partners/index.blade.php --}}
@extends('layouts.app')

@push('css')
<style>
    /* --- Custom Styles for a Better UX --- */
    .page-actions .btn-primary {
        background-color: #4f46e5;
        border-color: #4f46e5;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        text-decoration: none;
        transition: background-color 0.2s, border-color 0.2s;
    }
    .page-actions .btn-primary:hover {
        background-color: #4338ca;
        border-color: #4338ca;
        color: white;
    }

    .action-dropdown {
        position: relative;
    }
    .action-dropdown-btn {
        background: #f3f4f6;
        border: 1px solid #d1d5db;
        color: #374151;
        padding: 6px 12px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        transition: background-color 0.2s;
    }
    .action-dropdown-btn:hover {
        background-color: #e5e7eb;
    }
    .action-dropdown-menu {
        display: none;
        position: absolute;
        right: 0;
        top: 100%;
        background-color: white;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        z-index: 50;
        min-width: 150px;
        overflow: hidden;
    }
    .action-dropdown:hover .action-dropdown-menu {
        display: block;
    }
    .action-dropdown-menu a {
        display: block;
        padding: 10px 16px;
        color: #374151;
        text-decoration: none;
        font-size: 14px;
        transition: background-color 0.2s;
    }
    .action-dropdown-menu a:hover {
        background-color: #f9fafb;
        color: #4f46e5;
    }
    .action-dropdown-menu a i {
        margin-right: 8px;
    }
    .action-dropdown-menu .danger {
        color: #dc2626;
    }
    .action-dropdown-menu .danger:hover {
        background-color: #fef2f2;
        color: #b91c1c;
    }
</style>
@endpush

@section('page-title', __('dashboard.partners.index.title'))
@section('page-pretitle', __('dashboard.partners.index.management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <div class="page-actions">
        <a href="{{ route('dashboard.partners.create') }}" class="btn-primary">
            <i class="ti ti-plus me-2"></i>{{ __('dashboard.partners.index.add_new') }}
        </a>
    </div>
@endsection

@section('content')
<div class="row row-deck row-cards">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.partners.index.list') }}</h3>
                
                <!-- FILTER FORM -->
                <div class="card-actions">
                    <form method="GET" action="{{ route('dashboard.partners.index') }}" class="d-flex">
                        <div class="input-icon me-2">
                            <span class="input-icon-addon">
                                <i class="ti ti-search"></i>
                            </span>
                            <input type="text" 
                                   name="search" 
                                   value="{{ request('search') }}" 
                                   class="form-control" 
                                   placeholder="{{ __('dashboard.partners.index.search_name') }}">
                        </div>

                        <select name="type" class="form-select me-2" onchange="this.form.submit()">
                            <option value="">{{ __('dashboard.partners.index.all_types') }}</option>
                            @foreach(\App\Enums\PartnerType::labels() as $value => $label)
                                <option value="{{ $value }}" {{ request('type') == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        
                        <select name="is_active" class="form-select me-2" onchange="this.form.submit()">
                            <option value="">{{ __('dashboard.partners.index.all_status') }}</option>
                            <option value="1" {{ request('is_active') == '1' ? 'selected' : '' }}>
                                {{ __('dashboard.partners.index.active') }}
                            </option>
                            <option value="0" {{ request('is_active') == '0' ? 'selected' : '' }}>
                                {{ __('dashboard.partners.index.inactive') }}
                            </option>
                        </select>

                        <a href="{{ route('dashboard.partners.index') }}" class="btn btn-outline-secondary">
                            {{ __('dashboard.partners.index.reset') }}
                        </a>
                    </form>
                </div>
            </div>
            
            @if (session('success'))
                <div class="alert alert-success m-3" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap datatable">
                    <thead>
                        <tr>
                            <th>{{ __('dashboard.partners.index.name') }}</th>
                            <th>{{ __('dashboard.partners.index.type') }}</th>
                            <th>{{ __('dashboard.partners.index.email') }}</th>
                            <th>{{ __('dashboard.partners.index.phone') }}</th>
                            <th>{{ __('dashboard.partners.index.status') }}</th>
                            <th class="w-1"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($partners as $partner)
                            <tr>
                                <td>
                                    <a href="{{ route('dashboard.partners.show', $partner) }}" class="text-reset text-decoration-none">
                                        <strong>{{ $partner->name }}</strong>
                                    </a>
                                </td>
                                <td>{{ \App\Enums\PartnerType::labels()[$partner->type] ?? $partner->type }}</td>
                                <td>{{ $partner->email ?? '-' }}</td>
                                <td>{{ $partner->phone ?? '-' }}</td>
                                <td>
                                    @if($partner->is_active)
                                        <span class="badge bg-success">{{ __('dashboard.partners.index.active') }}</span>
                                    @else
                                        <span class="badge bg-danger">{{ __('dashboard.partners.index.inactive') }}</span>
                                    @endif
                                </td>
                                <td>
                                    <!-- NEW: Clean Actions Dropdown -->
                                    <div class="action-dropdown">
                                        <button class="action-dropdown-btn">
                                            Actions <i class="ti ti-chevron-down"></i>
                                        </button>
                                        <div class="action-dropdown-menu">
                                            <a href="{{ route('dashboard.partners.show', $partner) }}">
                                                <i class="ti ti-eye"></i> {{ __('dashboard.partners.index.view') }}
                                            </a>
                                            <a href="{{ route('dashboard.partners.edit', $partner) }}">
                                                <i class="ti ti-edit"></i> {{ __('dashboard.partners.index.edit') }}
                                            </a>
                                            <form action="{{ route('dashboard.partners.destroy', $partner) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="danger" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer; padding: 10px 16px; font-size: 14px;" onclick="confirmDelete(event, '{{ $partner->id }}')">
                                                    <i class="ti ti-trash"></i> {{ __('dashboard.partners.index.delete') }}
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <i class="ti ti-users display-4 text-muted"></i>
                                    <p class="mt-2 text-muted">{{ __('dashboard.partners.index.no_partners_found') }}</p>
                                    <a href="{{ route('dashboard.partners.create') }}" class="btn btn-primary">
                                        <i class="ti ti-plus me-2"></i>{{ __('dashboard.partners.index.add_first_partner') }}
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer d-flex align-items-center">
                <p class="m-0 text-muted">{{ __('dashboard.partners.index.showing', ['from' => $partners->firstItem(), 'to' => $partners->lastItem(), 'total' => $partners->total()]) }}</p>
                <ul class="pagination m-0 ms-auto">
                    {{ $partners->links() }}
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmDelete(event, partnerId) {
    event.preventDefault();
    Swal.fire({
        title: '{{ __("dashboard.partners.index.delete_confirm_title") }}',
        text: '{{ __("dashboard.partners.index.delete_confirm") }}',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '{{ __("dashboard.partners.index.delete_confirm_button") }}',
        cancelButtonText: '{{ __("dashboard.partners.index.cancel") }}'
    }).then((result) => {
        if (result.isConfirmed) {
            event.target.closest('form').submit();
        }
    });
}
</script>
@endpush