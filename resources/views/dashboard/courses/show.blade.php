{{-- dashboard.courses.show --}}
{{-- @extends('layouts.app')

@section('page-title', $course->title)
@section('page-pretitle', __('dashboard.courses.show.courses'))
@section('page-title', $course->title)

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.courses.edit', $course->id) }}" class="btn btn-primary">
        <i class="ti ti-edit me-2"></i>{{ __('dashboard.courses.show.edit_course') }}
    </a>
    <div class="dropdown">
        <button class="btn dropdown-toggle align-text-top" data-bs-toggle="dropdown">{{ __('dashboard.courses.show.actions') }}</button>
        <div class="dropdown-menu">
            <form action="{{ route('dashboard.courses.toggle-status', $course->id) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="dropdown-item">
                    <i class="ti ti-toggle-{{ $course->is_active ? 'off' : 'on' }} me-2"></i>
                    {{ $course->is_active ? __('dashboard.courses.show.deactivate') : __('dashboard.courses.show.activate') }}
                </button>
            </form>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item text-danger" href="#" onclick="confirmDelete('{{ route('dashboard.courses.destroy', $course->id) }}')">
                <i class="ti ti-trash me-2"></i>{{ __('dashboard.courses.show.delete_course') }}
            </a>
        </div>
    </div>
    <a href="{{ route('dashboard.courses.index') }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.courses.show.back_to_courses') }}
    </a>
@endsection

@section('content')
<div class="row row-deck row-cards">
    <!-- Course Overview Card -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.courses.show.course_overview') }}</h3>
                <div class="card-actions">
                    @if($course->is_active)
                        <span class="badge bg-success">{{ __('dashboard.courses.show.active') }}</span>
                    @else
                        <span class="badge bg-secondary">{{ __('dashboard.courses.show.inactive') }}</span>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <!-- Course Image/Placeholder -->
                <div class="mb-4">
                    <img src="{{ asset('defaults/images/course-placeholder.jpg') }}" alt="{{ $course->title }}" class="img-fluid rounded">
                </div>
                
                <!-- Course Title and Description -->
                <div class="mb-4">
                    <h2>{{ $course->title }}</h2>
                    <p class="text-muted">{{ $course->description }}</p>
                </div>
                
                <!-- Course Content -->
                @if($course->content)
                    <div class="mb-4">
                        <h4>{{ __('dashboard.courses.show.course_content') }}</h4>
                        <div class="prose">
                            {!! $course->content !!}
                        </div>
                    </div>
                @endif
                
                <!-- Delivery Modes -->
                <div class="mb-4">
                    <h4>{{ __('dashboard.courses.show.delivery_modes') }}</h4>
                    <div class="d-flex gap-2">
                        @foreach($course->delivery_modes as $mode)
                            <span class="badge 
                                @if($mode == 'online') bg-blue @elseif($mode == 'offline') bg-orange @else bg-purple @endif">
                                <i class="ti ti-{{ $mode == 'online' ? 'world' : ($mode == 'offline' ? 'building' : 'device-laptop') }} me-1"></i>
                                {{ __('dashboard.courses.show.' . $mode) }}
                            </span>
                        @endforeach
                    </div>
                </div>
                
                <!-- Course Details Grid -->
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <div class="text-muted">{{ __('dashboard.courses.show.slug') }}</div>
                                        <div class="fw-bold">{{ $course->slug }}</div>
                                    </div>
                                    <i class="ti ti-link text-muted"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <div class="text-muted">{{ __('dashboard.courses.show.default_price') }}</div>
                                        <div class="fw-bold">${{ number_format($course->default_price, 2) }}</div>
                                    </div>
                                    <i class="ti ti-currency-dollar text-muted"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <div class="text-muted">{{ __('dashboard.courses.show.created_at') }}</div>
                                        <div class="fw-bold">{{ $course->created_at->format('Y-m-d H:i') }}</div>
                                    </div>
                                    <i class="ti ti-calendar-plus text-muted"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <div class="text-muted">{{ __('dashboard.courses.show.updated_at') }}</div>
                                        <div class="fw-bold">{{ $course->updated_at->format('Y-m-d H:i') }}</div>
                                    </div>
                                    <i class="ti ti-calendar-check text-muted"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Statistics Card -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.courses.show.statistics') }}</h3>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="text-center">
                            <div class="h1 mb-1">{{ $course->groups_count ?? 0 }}</div>
                            <div class="text-muted">{{ __('dashboard.courses.show.groups') }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <div class="h1 mb-1">{{ $course->leads_count ?? 0 }}</div>
                            <div class="text-muted">{{ __('dashboard.courses.show.leads') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions Card -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.courses.show.quick_actions') }}</h3>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('dashboard.courses.edit', $course->id) }}" class="btn btn-primary">
                        <i class="ti ti-edit me-2"></i>{{ __('dashboard.courses.show.edit_course') }}
                    </a>
                    <form action="{{ route('dashboard.courses.toggle-status', $course->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary w-100">
                            <i class="ti ti-toggle-{{ $course->is_active ? 'off' : 'on' }} me-2"></i>
                            {{ $course->is_active ? __('dashboard.courses.show.deactivate') : __('dashboard.courses.show.activate') }}
                        </button>
                    </form>
                    <button type="button" class="btn btn-outline-secondary w-100" onclick="duplicateCourse()">
                        <i class="ti ti-copy me-2"></i>{{ __('dashboard.courses.show.duplicate_course') }}
                    </button>
                    <button type="button" class="btn btn-outline-danger w-100" onclick="confirmDelete('{{ route('dashboard.courses.destroy', $course->id) }}')">
                        <i class="ti ti-trash me-2"></i>{{ __('dashboard.courses.show.delete_course') }}
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Translations Card -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.courses.show.translations') }}</h3>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    @foreach($course->translations->groupBy('language') as $language => $translations)
                        <div class="list-group-item">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <div class="fw-bold">{{ __('dashboard.courses.show.' . $language) }}</div>
                                    <div class="text-muted">{{ $translations->count() }} {{ __('dashboard.courses.show.fields') }}</div>
                                </div>
                                <i class="ti ti-{{ $language == 'ar' ? 'world-ar' : 'world' }}"></i>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Related Data Section -->
@if($course->groups_count > 0 || $course->leads_count > 0)
<div class="row row-deck row-cards mt-3">
    @if($course->groups_count > 0)
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.courses.show.related_groups') }}</h3>
                    <a href="#" class="btn btn-sm btn-primary">{{ __('dashboard.courses.show.view_all_groups') }}</a>
                </div>
                <div class="card-body">
                    <div class="text-center py-4">
                        <i class="ti ti-users display-4 text-muted"></i>
                        <p class="mt-2 text-muted">{{ $course->groups_count }} {{ __('dashboard.courses.show.groups_found') }}</p>
                    </div>
                </div>
            </div>
        </div>
    @endif
    
    @if($course->leads_count > 0)
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.courses.show.related_leads') }}</h3>
                    <a href="#" class="btn btn-sm btn-primary">{{ __('dashboard.courses.show.view_all_leads') }}</a>
                </div>
                <div class="card-body">
                    <div class="text-center py-4">
                        <i class="ti ti-user-star display-4 text-muted"></i>
                        <p class="mt-2 text-muted">{{ $course->leads_count }} {{ __('dashboard.courses.show.leads_found') }}</p>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endif
@endsection

@push('js')
<script>
// Delete confirmation
function confirmDelete(url) {
    Swal.fire({
        title: '{{ __("dashboard.courses.show.are_you_sure") }}',
        text: "{{ __("dashboard.courses.show.delete_course_warning") }}",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: '{{ __("dashboard.courses.show.yes_delete") }}',
        cancelButtonText: '{{ __("dashboard.courses.show.cancel") }}'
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
}

// Duplicate course (placeholder function)
function duplicateCourse() {
    Swal.fire({
        icon: 'info',
        title: '{{ __("dashboard.courses.show.coming_soon") }}',
        text: '{{ __("dashboard.courses.show.duplicate_course_feature") }}',
        confirmButtonText: '{{ __("dashboard.courses.show.ok") }}'
    });
}

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endpush --}}


{{-- dashboard.courses.show --}}
@extends('layouts.app')

@section('page-title', $course->getTranslation('title', app()->getLocale()))
@section('page-pretitle', __('dashboard.courses.show.courses'))
@section('page-title', $course->getTranslation('title', app()->getLocale()))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.courses.edit', $course->id) }}" class="btn btn-primary">
        <i class="ti ti-edit me-2"></i>{{ __('dashboard.courses.show.edit_course') }}
    </a>
    <div class="dropdown">
        <button class="btn dropdown-toggle align-text-top" data-bs-toggle="dropdown">{{ __('dashboard.courses.show.actions') }}</button>
        <div class="dropdown-menu">
            <form action="{{ route('dashboard.courses.toggle-status', $course->id) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="dropdown-item">
                    <i class="ti ti-toggle-{{ $course->is_active ? 'off' : 'on' }} me-2"></i>
                    {{ $course->is_active ? __('dashboard.courses.show.deactivate') : __('dashboard.courses.show.activate') }}
                </button>
            </form>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item text-danger" href="#" onclick="confirmDelete('{{ route('dashboard.courses.destroy', $course->id) }}')">
                <i class="ti ti-trash me-2"></i>{{ __('dashboard.courses.show.delete_course') }}
            </a>
        </div>
    </div>
    <a href="{{ route('dashboard.courses.index') }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.courses.show.back_to_courses') }}
    </a>
@endsection

@section('content')
<!-- Course Header -->
<div class="card mb-3">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="d-flex align-items-center mb-3">
                    <div class="me-3">
                        <img src="{{ asset('defaults/images/course-placeholder.jpg') }}" alt="{{ $course->getTranslation('title', app()->getLocale()) }}" class="rounded" style="width: 100px; height: 100px; object-fit: cover;">
                    </div>
                    <div>
                        <h2 class="mb-1">{{ $course->getTranslation('title', app()->getLocale()) }}</h2>
                        <p class="text-muted mb-2">{{ $course->getTranslation('short_description', app()->getLocale()) }}</p>
                        <div class="d-flex gap-2">
                            @if($course->is_active)
                                <span class="badge bg-success">{{ __('dashboard.courses.show.active') }}</span>
                            @else
                                <span class="badge bg-secondary">{{ __('dashboard.courses.show.inactive') }}</span>
                            @endif
                            @foreach(json_decode($course->delivery_modes) as $mode)
                                <span class="badge 
                                    @if($mode == 'online') bg-blue @elseif($mode == 'offline') bg-orange @else bg-purple @endif">
                                    <i class="ti ti-{{ $mode == 'online' ? 'world' : ($mode == 'offline' ? 'building' : 'device-laptop') }} me-1"></i>
                                    {{ __('dashboard.courses.show.' . $mode) }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="d-flex flex-column align-items-md-end">
                    <div class="display-4 fw-bold text-primary">${{ number_format($course->default_price, 2) }}</div>
                    <div class="text-muted">{{ __('dashboard.courses.show.default_price') }}</div>
                    <div class="mt-3">
                        <a href="{{ route('dashboard.courses.edit', $course->id) }}" class="btn btn-primary">
                            <i class="ti ti-edit me-2"></i>{{ __('dashboard.courses.show.edit_course') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Course Details Tabs -->
<div class="card mb-3">
    <div class="card-header">
        <ul class="nav nav-tabs card-header-tabs" data-bs-toggle="tabs">
            <li class="nav-item">
                <a href="#overview-tab" class="nav-link active" data-bs-toggle="tab">
                    <i class="ti ti-info-circle me-2"></i>{{ __('dashboard.courses.show.overview') }}
                </a>
            </li>
            <li class="nav-item">
                <a href="#content-tab" class="nav-link" data-bs-toggle="tab">
                    <i class="ti ti-file-text me-2"></i>{{ __('dashboard.courses.show.content') }}
                </a>
            </li>
            <li class="nav-item">
                <a href="#outline-tab" class="nav-link" data-bs-toggle="tab">
                    <i class="ti ti-list me-2"></i>{{ __('dashboard.courses.show.outline') }}
                </a>
            </li>
            <li class="nav-item">
                <a href="#pricing-tab" class="nav-link" data-bs-toggle="tab">
                    <i class="ti ti-currency-dollar me-2"></i>{{ __('dashboard.courses.show.pricing') }}
                </a>
            </li>
            <li class="nav-item">
                <a href="#details-tab" class="nav-link" data-bs-toggle="tab">
                    <i class="ti ti-settings me-2"></i>{{ __('dashboard.courses.show.details') }}
                </a>
            </li>
        </ul>
    </div>
    <div class="card-body">
        <div class="tab-content">
            <!-- Overview Tab -->
            <div class="tab-pane active show" id="overview-tab">
                <div class="row">
                    <div class="col-md-8">
                        <h4 class="mb-3">{{ __('dashboard.courses.show.description') }}</h4>
                        <p>{{ $course->getTranslation('description', app()->getLocale()) }}</p>
                        
                        @if($course->getTranslation('final_output', app()->getLocale()))
                            <h4 class="mb-3 mt-4">{{ __('dashboard.courses.show.final_output') }}</h4>
                            <div class="alert alert-info">
                                <i class="ti ti-award me-2"></i>
                                {{ $course->getTranslation('final_output', app()->getLocale()) }}
                            </div>
                        @endif
                        
                        @if($course->getTranslation('course_goals', app()->getLocale()))
                            <h4 class="mb-3 mt-4">{{ __('dashboard.courses.show.course_goals') }}</h4>
                            <div class="row">
                                @foreach(json_decode($course->getTranslation('course_goals', app()->getLocale())) as $goal)
                                    <div class="col-md-6 mb-3">
                                        <div class="d-flex">
                                            <i class="ti ti-circle-check text-success me-2 mt-1"></i>
                                            <span>{{ $goal }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">{{ __('dashboard.courses.show.statistics') }}</h4>
                            </div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <div class="text-muted">{{ __('dashboard.courses.show.groups') }}</div>
                                        <div class="h3 mb-0">{{ $course->groups_count ?? 0 }}</div>
                                    </div>
                                    <i class="ti ti-users display-4 text-muted"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-muted">{{ __('dashboard.courses.show.leads') }}</div>
                                        <div class="h3 mb-0">{{ $course->leads_count ?? 0 }}</div>
                                    </div>
                                    <i class="ti ti-user-star display-4 text-muted"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card mt-3">
                            <div class="card-header">
                                <h4 class="card-title">{{ __('dashboard.courses.show.quick_actions') }}</h4>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <a href="{{ route('dashboard.courses.edit', $course->id) }}" class="btn btn-primary">
                                        <i class="ti ti-edit me-2"></i>{{ __('dashboard.courses.show.edit_course') }}
                                    </a>
                                    <form action="{{ route('dashboard.courses.toggle-status', $course->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-primary w-100">
                                            <i class="ti ti-toggle-{{ $course->is_active ? 'off' : 'on' }} me-2"></i>
                                            {{ $course->is_active ? __('dashboard.courses.show.deactivate') : __('dashboard.courses.show.activate') }}
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-outline-secondary w-100" onclick="duplicateCourse()">
                                        <i class="ti ti-copy me-2"></i>{{ __('dashboard.courses.show.duplicate_course') }}
                                    </button>
                                    <button type="button" class="btn btn-outline-danger w-100" onclick="confirmDelete('{{ route('dashboard.courses.destroy', $course->id) }}')">
                                        <i class="ti ti-trash me-2"></i>{{ __('dashboard.courses.show.delete_course') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Content Tab -->
            <div class="tab-pane" id="content-tab">
                @if($course->getTranslation('content', app()->getLocale()))
                    <div class="prose">
                        {!! $course->getTranslation('content', app()->getLocale()) !!}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="ti ti-file-off display-4 text-muted"></i>
                        <p class="mt-2 text-muted">{{ __('dashboard.courses.show.no_content_available') }}</p>
                    </div>
                @endif
            </div>
            
            <!-- Outline Tab -->
            <div class="tab-pane" id="outline-tab">
                @if($course->getTranslation('course_outline', app()->getLocale()))
                    <div class="timeline timeline-simplify">
                        @foreach(json_decode($course->getTranslation('course_outline', app()->getLocale())) as $index => $outline)
                            <div class="timeline-item">
                                <div class="timeline-point timeline-point-{{ $index % 2 == 0 ? 'primary' : 'info' }}"></div>
                                <div class="timeline-content">
                                    <div class="timeline-time">{{ __('dashboard.courses.show.module') }} {{ $index + 1 }}</div>
                                    <div class="timeline-title">{{ $outline }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="ti ti-list-off display-4 text-muted"></i>
                        <p class="mt-2 text-muted">{{ __('dashboard.courses.show.no_outline_available') }}</p>
                    </div>
                @endif
            </div>
            
            <!-- Pricing Tab -->
            <div class="tab-pane" id="pricing-tab">
                <div class="row">
                    @if(in_array('online', json_decode($course->delivery_modes)))
                        <div class="col-md-4 mb-3">
                            <div class="card">
                                <div class="card-header bg-blue text-white">
                                    <h4 class="card-title">{{ __('dashboard.courses.show.online') }}</h4>
                                </div>
                                <div class="card-body text-center">
                                    <div class="display-4 fw-bold">${{ number_format($course->default_price, 2) }}</div>
                                    <div class="text-muted mb-3">{{ __('dashboard.courses.show.default_price') }}</div>
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><i class="ti ti-check text-success me-2"></i>{{ __('dashboard.courses.show.online_benefit_1') }}</li>
                                        <li class="mb-2"><i class="ti ti-check text-success me-2"></i>{{ __('dashboard.courses.show.online_benefit_2') }}</li>
                                        <li class="mb-2"><i class="ti ti-check text-success me-2"></i>{{ __('dashboard.courses.show.online_benefit_3') }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    @if(in_array('offline', json_decode($course->delivery_modes)))
                        <div class="col-md-4 mb-3">
                            <div class="card">
                                <div class="card-header bg-orange text-white">
                                    <h4 class="card-title">{{ __('dashboard.courses.show.offline') }}</h4>
                                </div>
                                <div class="card-body text-center">
                                    <div class="display-4 fw-bold">${{ number_format($course->default_price * 1.33, 2) }}</div>
                                    <div class="text-muted mb-3">{{ __('dashboard.courses.show.offline_price') }}</div>
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><i class="ti ti-check text-success me-2"></i>{{ __('dashboard.courses.show.offline_benefit_1') }}</li>
                                        <li class="mb-2"><i class="ti ti-check text-success me-2"></i>{{ __('dashboard.courses.show.offline_benefit_2') }}</li>
                                        <li class="mb-2"><i class="ti ti-check text-success me-2"></i>{{ __('dashboard.courses.show.offline_benefit_3') }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    @if(in_array('hybrid', json_decode($course->delivery_modes)))
                        <div class="col-md-4 mb-3">
                            <div class="card">
                                <div class="card-header bg-purple text-white">
                                    <h4 class="card-title">{{ __('dashboard.courses.show.hybrid') }}</h4>
                                </div>
                                <div class="card-body text-center">
                                    <div class="display-4 fw-bold">${{ number_format($course->default_price * 1.17, 2) }}</div>
                                    <div class="text-muted mb-3">{{ __('dashboard.courses.show.hybrid_price') }}</div>
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><i class="ti ti-check text-success me-2"></i>{{ __('dashboard.courses.show.hybrid_benefit_1') }}</li>
                                        <li class="mb-2"><i class="ti ti-check text-success me-2"></i>{{ __('dashboard.courses.show.hybrid_benefit_2') }}</li>
                                        <li class="mb-2"><i class="ti ti-check text-success me-2"></i>{{ __('dashboard.courses.show.hybrid_benefit_3') }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Details Tab -->
            <div class="tab-pane" id="details-tab">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <div class="text-muted">{{ __('dashboard.courses.show.slug') }}</div>
                                        <div class="fw-bold">{{ $course->slug }}</div>
                                    </div>
                                    <i class="ti ti-link text-muted"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <div class="text-muted">{{ __('dashboard.courses.show.default_price') }}</div>
                                        <div class="fw-bold">${{ number_format($course->default_price, 2) }}</div>
                                    </div>
                                    <i class="ti ti-currency-dollar text-muted"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <div class="text-muted">{{ __('dashboard.courses.show.created_at') }}</div>
                                        <div class="fw-bold">{{ $course->created_at->format('Y-m-d H:i') }}</div>
                                    </div>
                                    <i class="ti ti-calendar-plus text-muted"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <div class="text-muted">{{ __('dashboard.courses.show.updated_at') }}</div>
                                        <div class="fw-bold">{{ $course->updated_at->format('Y-m-d H:i') }}</div>
                                    </div>
                                    <i class="ti ti-calendar-check text-muted"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card mt-3">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('dashboard.courses.show.translations') }}</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="fw-bold">{{ __('dashboard.courses.show.arabic') }}</div>
                                                <div class="text-muted">{{ __('dashboard.courses.show.available') }}</div>
                                            </div>
                                            <i class="ti ti-world-ar"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="fw-bold">{{ __('dashboard.courses.show.english') }}</div>
                                                <div class="text-muted">{{ __('dashboard.courses.show.available') }}</div>
                                            </div>
                                            <i class="ti ti-world"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Related Data Section -->
@if($course->groups_count > 0 || $course->leads_count > 0)
<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ __('dashboard.courses.show.related_data') }}</h3>
    </div>
    <div class="card-body">
        <div class="row">
            @if($course->groups_count > 0)
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">{{ __('dashboard.courses.show.related_groups') }}</h4>
                            <a href="#" class="btn btn-sm btn-primary">{{ __('dashboard.courses.show.view_all_groups') }}</a>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <div class="h1 mb-1">{{ $course->groups_count }}</div>
                                    <div class="text-muted">{{ __('dashboard.courses.show.groups_found') }}</div>
                                </div>
                                <i class="ti ti-users display-4 text-muted"></i>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            
            @if($course->leads_count > 0)
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">{{ __('dashboard.courses.show.related_leads') }}</h4>
                            <a href="#" class="btn btn-sm btn-primary">{{ __('dashboard.courses.show.view_all_leads') }}</a>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <div class="h1 mb-1">{{ $course->leads_count }}</div>
                                    <div class="text-muted">{{ __('dashboard.courses.show.leads_found') }}</div>
                                </div>
                                <i class="ti ti-user-star display-4 text-muted"></i>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endif
@endsection

@push('js')
<script>
// Delete confirmation
function confirmDelete(url) {
    Swal.fire({
        title: '{{ __("dashboard.courses.show.are_you_sure") }}',
        text: "{{ __("dashboard.courses.show.delete_course_warning") }}",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: '{{ __("dashboard.courses.show.yes_delete") }}',
        cancelButtonText: '{{ __("dashboard.courses.show.cancel") }}'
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
}

// Duplicate course (placeholder function)
function duplicateCourse() {
    Swal.fire({
        icon: 'info',
        title: '{{ __("dashboard.courses.show.coming_soon") }}',
        text: '{{ __("dashboard.courses.show.duplicate_course_feature") }}',
        confirmButtonText: '{{ __("dashboard.courses.show.ok") }}'
    });
}

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endpush