{{-- resources/views/dashboard/partners/show.blade.php --}}
@extends('layouts.app')

@section('page-title', $partner->name)
@section('page-pretitle', __('dashboard.partners.show.management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.partners.edit', $partner) }}" class="btn btn-primary">
        <x-icon name="edit" class="icon me-2" />{{ __('dashboard.partners.show.edit') }}
    </a>
    <a href="{{ route('dashboard.partners.index') }}" class="btn btn-ghost-secondary">
        <x-icon name="arrow-left" class="icon me-2" />{{ __('dashboard.partners.show.back_to_list') }}
    </a>
@endsection

@section('content')
<div class="row row-deck row-cards">
    {{-- ════════════════════════════════════════════════════
         Partner Header Card
    ════════════════════════════════════════════════════ --}}
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <div class="avatar avatar-lg bg-primary-lt text-primary">
                            <x-icon name="handshake" class="icon" />
                        </div>
                    </div>
                    <div class="col">
                        <div class="d-flex align-items-center mb-2">
                            <h2 class="page-title mb-0">{{ $partner->name }}</h2>
                            <div class="ms-3">
                                @php
                                    $typeColors = [
                                        'supplier' => 'bg-blue-lt text-blue',
                                        'distributor' => 'bg-purple-lt text-purple',
                                        'affiliate' => 'bg-green-lt text-green',
                                        'reseller' => 'bg-orange-lt text-orange',
                                        'other' => 'bg-secondary-lt text-secondary',
                                    ];
                                    $typeIcons = [
                                        'supplier' => 'truck',
                                        'distributor' => 'store',
                                        'affiliate' => 'link',
                                        'reseller' => 'shopping-cart',
                                        'other' => 'circle',
                                    ];
                                    $typeColor = $typeColors[$partner->type] ?? 'bg-secondary-lt text-secondary';
                                    $typeIcon = $typeIcons[$partner->type] ?? 'circle';
                                @endphp
                                <span class="badge {{ $typeColor }}">
                                    <x-icon :name="$typeIcon" class="icon icon-sm me-1" />
                                    {{ \App\Enums\PartnerType::labels()[$partner->type] ?? $partner->type }}
                                </span>
                            </div>
                            <div class="ms-2">
                                @if($partner->is_active)
                                    <span class="badge bg-green-lt text-green">
                                        <x-icon name="circle-check" class="icon icon-sm me-1" />
                                        {{ __('dashboard.partners.show.active') }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary-lt text-secondary">
                                        <x-icon name="circle-x" class="icon icon-sm me-1" />
                                        {{ __('dashboard.partners.show.inactive') }}
                                    </span>
                                @endif
                            </div>
                        </div>
                        @if($partner->email || $partner->phone)
                            <div class="text-muted">
                                @if($partner->email)
                                    <a href="mailto:{{ $partner->email }}" class="text-reset">
                                        <x-icon name="mail" class="icon icon-sm me-1" />{{ $partner->email }}
                                    </a>
                                @endif
                                @if($partner->email && $partner->phone)
                                    <span class="mx-2">•</span>
                                @endif
                                @if($partner->phone)
                                    <a href="tel:{{ $partner->phone }}" class="text-reset">
                                        <x-icon name="phone" class="icon icon-sm me-1" />{{ $partner->phone }}
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ════════════════════════════════════════════════════
         Basic Information Card (نص الشاشة)
    ════════════════════════════════════════════════════ --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">
                <h3 class="card-title">
                    <x-icon name="user" class="icon me-2" />
                    {{ __('dashboard.partners.show.basic_info') }}
                </h3>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="d-flex align-items-start p-3 bg-primary-lt rounded">
                            <div class="avatar avatar-md bg-primary-lt text-primary me-3 flex-shrink-0">
                                <x-icon name="user" class="icon" />
                            </div>
                            <div class="flex-grow-1" style="min-width: 0;">
                                <div class="text-muted small text-uppercase fw-bold">{{ __('dashboard.partners.show.name') }}</div>
                                <div class="fw-bold mt-1 text-truncate">{{ $partner->name }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start p-3 bg-primary-lt rounded">
                            <div class="avatar avatar-md bg-secondary-lt text-secondary me-3 flex-shrink-0">
                                <x-icon name="tag" class="icon" />
                            </div>
                            <div class="flex-grow-1" style="min-width: 0;">
                                <div class="text-muted small text-uppercase fw-bold">{{ __('dashboard.partners.show.type') }}</div>
                                <div class="fw-bold mt-1">
                                    <span class="badge {{ $typeColor }}">
                                        <x-icon :name="$typeIcon" class="icon icon-sm me-1" />
                                        {{ \App\Enums\PartnerType::labels()[$partner->type] ?? $partner->type }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start p-3 bg-primary-lt rounded">
                            <div class="avatar avatar-md bg-info-lt text-info me-3 flex-shrink-0">
                                <x-icon name="mail" class="icon" />
                            </div>
                            <div class="flex-grow-1" style="min-width: 0;">
                                <div class="text-muted small text-uppercase fw-bold">{{ __('dashboard.partners.show.email') }}</div>
                                <div class="fw-bold mt-1 text-truncate">
                                    @if($partner->email)
                                        <a href="mailto:{{ $partner->email }}" class="text-decoration-none">{{ $partner->email }}</a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start p-3 bg-primary-lt rounded">
                            <div class="avatar avatar-md bg-success-lt text-success me-3 flex-shrink-0">
                                <x-icon name="phone" class="icon" />
                            </div>
                            <div class="flex-grow-1" style="min-width: 0;">
                                <div class="text-muted small text-uppercase fw-bold">{{ __('dashboard.partners.show.phone') }}</div>
                                <div class="fw-bold mt-1 text-truncate">
                                    @if($partner->phone)
                                        <a href="tel:{{ $partner->phone }}" class="text-decoration-none">{{ $partner->phone }}</a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @if($partner->notes)
                        <div class="col-12">
                            <div class="d-flex align-items-start p-3 bg-primary-lt rounded">
                                <div class="avatar avatar-md bg-warning-lt text-warning me-3 flex-shrink-0">
                                    <x-icon name="note" class="icon" />
                                </div>
                                <div class="flex-grow-1" style="min-width: 0;">
                                    <div class="text-muted small text-uppercase fw-bold">{{ __('dashboard.partners.show.notes') }}</div>
                                    <div class="fw-bold mt-1">{{ $partner->notes }}</div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ════════════════════════════════════════════════════
         Social Media Card (نص الشاشة، جنب المعلومات الأساسية)
    ════════════════════════════════════════════════════ --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">
                <h3 class="card-title">
                    <x-icon name="share" class="icon me-2" />
                    {{ __('dashboard.partners.show.social_media') }}
                </h3>
            </div>
            <div class="card-body">
                @if($partner->website_url || $partner->facebook_url || $partner->instagram_url || $partner->linkedin_url)
                    <div class="row g-3">
                        @if($partner->website_url)
                            <div class="col-12">
                                <div class="d-flex align-items-start p-3 bg-primary-lt rounded">
                                    <div class="avatar avatar-md bg-primary-lt text-primary me-3 flex-shrink-0">
                                        <x-icon name="world" class="icon" />
                                    </div>
                                    <div class="flex-grow-1" style="min-width: 0;">
                                        <div class="text-muted small text-uppercase fw-bold">{{ __('dashboard.partners.show.website_url') }}</div>
                                        <div class="mt-1">
                                            <a href="{{ $partner->website_url }}" target="_blank" class="text-decoration-none text-truncate d-block">
                                                {{ $partner->website_url }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if($partner->facebook_url)
                            <div class="col-12">
                                <div class="d-flex align-items-start p-3 bg-primary-lt rounded">
                                    <div class="avatar avatar-md bg-blue-lt text-blue me-3 flex-shrink-0">
                                        <x-icon name="brand-facebook" class="icon" />
                                    </div>
                                    <div class="flex-grow-1" style="min-width: 0;">
                                        <div class="text-muted small text-uppercase fw-bold">{{ __('dashboard.partners.show.facebook_url') }}</div>
                                        <div class="mt-1">
                                            <a href="{{ $partner->facebook_url }}" target="_blank" class="text-decoration-none text-truncate d-block">
                                                {{ $partner->facebook_url }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if($partner->instagram_url)
                            <div class="col-12">
                                <div class="d-flex align-items-start p-3 bg-primary-lt rounded">
                                    <div class="avatar avatar-md bg-pink-lt text-pink me-3 flex-shrink-0">
                                        <x-icon name="brand-instagram" class="icon" />
                                    </div>
                                    <div class="flex-grow-1" style="min-width: 0;">
                                        <div class="text-muted small text-uppercase fw-bold">{{ __('dashboard.partners.show.instagram_url') }}</div>
                                        <div class="mt-1">
                                            <a href="{{ $partner->instagram_url }}" target="_blank" class="text-decoration-none text-truncate d-block">
                                                {{ $partner->instagram_url }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if($partner->linkedin_url)
                            <div class="col-12">
                                <div class="d-flex align-items-start p-3 bg-primary-lt rounded">
                                    <div class="avatar avatar-md bg-indigo-lt text-indigo me-3 flex-shrink-0">
                                        <x-icon name="brand-linkedin" class="icon" />
                                    </div>
                                    <div class="flex-grow-1" style="min-width: 0;">
                                        <div class="text-muted small text-uppercase fw-bold">{{ __('dashboard.partners.show.linkedin_url') }}</div>
                                        <div class="mt-1">
                                            <a href="{{ $partner->linkedin_url }}" target="_blank" class="text-decoration-none text-truncate d-block">
                                                {{ $partner->linkedin_url }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="text-center text-muted py-4">
                        <x-icon name="share-off" class="icon icon-lg d-block mx-auto mb-2" />
                        {{ __('dashboard.partners.show.no_social_media') }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ════════════════════════════════════════════════════
         Quick Actions Card (تحت الاتنين، عرض كامل)
    ════════════════════════════════════════════════════ --}}
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <x-icon name="bolt" class="icon me-2" />
                    {{ __('dashboard.partners.show.quick_actions') }}
                </h3>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <a href="{{ route('dashboard.partners.edit', $partner) }}" class="d-flex align-items-center p-3 bg-primary-lt rounded text-decoration-none">
                            <div class="avatar avatar-sm bg-primary-lt text-primary me-3 flex-shrink-0">
                                <x-icon name="edit" class="icon icon-sm" />
                            </div>
                            <div class="flex-grow-1" style="min-width: 0;">
                                <div class="fw-medium text-body">{{ __('dashboard.partners.show.edit') }}</div>
                                <div class="text-muted small">{{ __('dashboard.partners.show.update_partner_info') }}</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="mailto:{{ $partner->email }}" class="d-flex align-items-center p-3 bg-primary-lt rounded text-decoration-none">
                            <div class="avatar avatar-sm bg-info-lt text-info me-3 flex-shrink-0">
                                <x-icon name="mail" class="icon icon-sm" />
                            </div>
                            <div class="flex-grow-1" style="min-width: 0;">
                                <div class="fw-medium text-body">{{ __('dashboard.partners.show.send_email') }}</div>
                                <div class="text-muted small">{{ __('dashboard.partners.show.contact_partner') }}</div>
                            </div>
                        </a>
                    </div>
                    @if($partner->phone)
                        <div class="col-md-3">
                            <a href="tel:{{ $partner->phone }}" class="d-flex align-items-center p-3 bg-primary-lt rounded text-decoration-none">
                                <div class="avatar avatar-sm bg-success-lt text-success me-3 flex-shrink-0">
                                    <x-icon name="phone" class="icon icon-sm" />
                                </div>
                                <div class="flex-grow-1" style="min-width: 0;">
                                    <div class="fw-medium text-body">{{ __('dashboard.partners.show.call') }}</div>
                                    <div class="text-muted small text-truncate">{{ $partner->phone }}</div>
                                </div>
                            </a>
                        </div>
                    @endif
                    <div class="col-md-3">
                        <button type="button" class="delete-btn d-flex align-items-center p-3 bg-danger-lt rounded text-decoration-none border-0 w-100 text-start" data-url="{{ route('dashboard.partners.destroy', $partner) }}">
                            <div class="avatar avatar-sm bg-danger-lt text-danger me-3 flex-shrink-0">
                                <x-icon name="trash" class="icon icon-sm" />
                            </div>
                            <div class="flex-grow-1" style="min-width: 0;">
                                <div class="fw-medium text-danger">{{ __('dashboard.partners.show.delete') }}</div>
                                <div class="text-muted small">{{ __('dashboard.partners.show.permanently_delete_partner') }}</div>
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
document.querySelectorAll('.delete-btn').forEach(button => {
    button.addEventListener('click', function(e) {
        e.preventDefault();
        const url = this.getAttribute('data-url');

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
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = url;

                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = csrfToken;

                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';

                form.appendChild(csrfInput);
                form.appendChild(methodInput);
                document.body.appendChild(form);
                form.submit();
            }
        });
    });
});
</script>
@endpush