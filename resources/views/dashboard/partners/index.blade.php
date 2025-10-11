{{-- resources/views/dashboard/partners/index.blade.php --}}
@extends('layouts.app')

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
@endpush