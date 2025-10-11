{{-- resources/views/dashboard/partners/show.blade.php --}}
@extends('layouts.app')

@section('page-title', $partner->name)
@section('page-pretitle', __('dashboard.partners.show.management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.partners.edit', $partner) }}" class="btn btn-primary">
        <i class="ti ti-edit me-2"></i>{{ __('dashboard.partners.show.edit') }}
    </a>
    <form action="{{ route('dashboard.partners.destroy', $partner) }}" method="POST" class="d-inline" id="delete-form-{{ $partner->id }}">
        @csrf
        @method('DELETE')
        <button type="button" class="btn btn-danger ms-2" title="{{ __('dashboard.partners.show.delete') }}" onclick="confirmDelete(event, '{{ $partner->id }}')">
            <i class="ti ti-trash me-2"></i>{{ __('dashboard.partners.show.delete') }}
        </button>
    </form>
@endsection

@section('content')
<div class="page-body">
    <div class="container-xl">
        <div class="row row-deck row-cards">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('dashboard.partners.show.basic_info') }}</h3>
                    </div>
                    <div class="card-body">
                        <div class="datagrid">
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.partners.show.name') }}</div>
                                <div class="datagrid-content">{{ $partner->name }}</div>
                            </div>
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.partners.show.type') }}</div>
                                <div class="datagrid-content">{{ \App\Enums\PartnerType::labels()[$partner->type] ?? $partner->type }}</div>
                            </div>
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.partners.show.email') }}</div>
                                <div class="datagrid-content">{{ $partner->email ?? '-' }}</div>
                            </div>
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.partners.show.phone') }}</div>
                                <div class="datagrid-content">{{ $partner->phone ?? '-' }}</div>
                            </div>
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.partners.show.status') }}</div>
                                <div class="datagrid-content">
                                    @if($partner->is_active)
                                        <span class="badge bg-green">{{ __('dashboard.partners.show.active') }}</span>
                                    @else
                                        <span class="badge bg-red">{{ __('dashboard.partners.show.inactive') }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.partners.show.notes') }}</div>
                                <div class="datagrid-content">{{ $partner->notes ?: '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('dashboard.partners.show.social_media') }}</h3>
                    </div>
                    <div class="card-body">
                        <div class="datagrid">
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.partners.show.website_url') }}</div>
                                <div class="datagrid-content">
                                    @if($partner->website_url)
                                        <a href="{{ $partner->website_url }}" target="_blank">{{ $partner->website_url }}</a>
                                    @else
                                        -
                                    @endif
                                </div>
                            </div>
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.partners.show.facebook_url') }}</div>
                                <div class="datagrid-content">
                                    @if($partner->facebook_url)
                                        <a href="{{ $partner->facebook_url }}" target="_blank">{{ $partner->facebook_url }}</a>
                                    @else
                                        -
                                    @endif
                                </div>
                            </div>
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.partners.show.instagram_url') }}</div>
                                <div class="datagrid-content">
                                    @if($partner->instagram_url)
                                        <a href="{{ $partner->instagram_url }}" target="_blank">{{ $partner->instagram_url }}</a>
                                    @else
                                        -
                                    @endif
                                </div>
                            </div>
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.partners.show.linkedin_url') }}</div>
                                <div class="datagrid-content">
                                    @if($partner->linkedin_url)
                                        <a href="{{ $partner->linkedin_url }}" target="_blank">{{ $partner->linkedin_url }}</a>
                                    @else
                                        -
                                    @endif
                                </div>
                            </div>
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
function confirmDelete(event, partnerId) {
    event.preventDefault();
    Swal.fire({
        title: '{{ __("dashboard.partners.show.delete_confirm_title") }}',
        text: '{{ __("dashboard.partners.show.delete_confirm") }}',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: '{{ __("dashboard.partners.show.delete_confirm_button") }}',
        cancelButtonText: '{{ __("dashboard.partners.show.cancel") }}'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + partnerId).submit();
        }
    });
}
</script>
@endpush