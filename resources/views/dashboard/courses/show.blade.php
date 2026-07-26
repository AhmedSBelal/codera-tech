{{-- resources/views/dashboard/courses/show.blade.php --}}
@extends('layouts.app')

@section('page-title', $course->title)
@section('page-pretitle', __('dashboard.courses.show.courses'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.courses.edit', $course->id) }}" class="btn btn-primary">
        <x-icon name="edit" class="icon me-2" />
        {{ __('dashboard.courses.show.edit_course') }}
    </a>
    <a href="{{ route('dashboard.courses.index') }}" class="btn btn-ghost-secondary">
        <x-icon name="arrow-left" class="icon me-2" />
        {{ __('dashboard.courses.show.back_to_courses') }}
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
                        <div class="avatar avatar-lg bg-primary-lt text-primary">
                            <x-icon name="book" class="icon" />
                        </div>
                    </div>
                    <div>
                        <h2 class="mb-1">{{ $course->title }}</h2>
                        <p class="text-muted mb-2">{{ $course->short_description }}</p>
                        <div class="d-flex gap-2 flex-wrap">
                            @if($course->is_active)
                                <span class="badge bg-green-lt text-green">
                                    <x-icon name="circle-check" class="icon icon-sm me-1" />
                                    {{ __('dashboard.courses.show.active') }}
                                </span>
                            @else
                                <span class="badge bg-secondary-lt text-secondary">
                                    <x-icon name="circle-x" class="icon icon-sm me-1" />
                                    {{ __('dashboard.courses.show.inactive') }}
                                </span>
                            @endif
                            @foreach($course->deliveryModes as $deliveryMode)
                                @php
                                    $badgeClass = match($deliveryMode->mode) {
                                        'online' => 'bg-info-lt text-info',
                                        'offline' => 'bg-warning-lt text-warning',
                                        'hybrid' => 'bg-purple-lt text-purple',
                                        'workshop' => 'bg-teal-lt text-teal',
                                        default => 'bg-secondary-lt text-secondary',
                                    };
                                    $icon = match($deliveryMode->mode) {
                                        'online' => 'world',
                                        'offline' => 'building',
                                        'hybrid' => 'device-laptop',
                                        'workshop' => 'calendar-event',
                                        default => 'circle',
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}">
                                    <x-icon name="{{ $icon }}" class="icon icon-sm me-1" />
                                    {{ __('dashboard.courses.show.' . $deliveryMode->mode) }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="d-flex flex-column align-items-md-end">
                    <div class="display-4 fw-bold text-primary">{{ number_format($course->default_price, 2) }} <small class="text-muted fs-6">EGP</small></div>
                    <div class="text-muted">{{ __('dashboard.courses.show.default_price') }}</div>
                    @if($course->lectures_count)
                        <div class="mt-2">
                            <span class="badge bg-primary-lt text-primary">
                                <x-icon name="book" class="icon icon-sm me-1" />
                                {{ $course->lectures_count }} {{ __('dashboard.courses.show.lectures') }}
                            </span>
                        </div>
                    @endif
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
                    <x-icon name="info-circle" class="icon me-2" />
                    {{ __('dashboard.courses.show.overview') }}
                </a>
            </li>
            <li class="nav-item">
                <a href="#content-tab" class="nav-link" data-bs-toggle="tab">
                    <x-icon name="file-text" class="icon me-2" />
                    {{ __('dashboard.courses.show.content') }}
                </a>
            </li>
            <li class="nav-item">
                <a href="#outline-tab" class="nav-link" data-bs-toggle="tab">
                    <x-icon name="list" class="icon me-2" />
                    {{ __('dashboard.courses.show.outline') }}
                </a>
            </li>
            <li class="nav-item">
                <a href="#pricing-tab" class="nav-link" data-bs-toggle="tab">
                    <x-icon name="currency-dollar" class="icon me-2" />
                    {{ __('dashboard.courses.show.pricing') }}
                </a>
            </li>
            <li class="nav-item">
                <a href="#additional-info-tab" class="nav-link" data-bs-toggle="tab">
                    <x-icon name="info-square" class="icon me-2" />
                    {{ __('dashboard.courses.show.additional_info') }}
                </a>
            </li>
            <li class="nav-item">
                <a href="#details-tab" class="nav-link" data-bs-toggle="tab">
                    <x-icon name="settings" class="icon me-2" />
                    {{ __('dashboard.courses.show.details') }}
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
                        <p>{{ $course->description }}</p>
                        
                        @if($course->final_output)
                            <h4 class="mb-3 mt-4">{{ __('dashboard.courses.show.final_output') }}</h4>
                            <div class="alert alert-info">
                                <x-icon name="award" class="icon me-2" />
                                {{ $course->final_output }}
                            </div>
                        @endif
                        
                        @if($course->course_goals)
                            <h4 class="mb-3 mt-4">{{ __('dashboard.courses.show.course_goals') }}</h4>
                            <div class="row">
                                @foreach($course->course_goals as $goal)
                                    <div class="col-md-6 mb-3">
                                        <div class="d-flex">
                                            <x-icon name="circle-check" class="icon text-success me-2 mt-1" />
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
                                        <div class="text-muted small">{{ __('dashboard.courses.show.groups') }}</div>
                                        <div class="h3 mb-0 text-primary">{{ $course->groups_count ?? 0 }}</div>
                                    </div>
                                    <div class="avatar avatar-md bg-primary-lt text-primary">
                                        <x-icon name="users" class="icon" />
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-muted small">{{ __('dashboard.courses.show.leads') }}</div>
                                        <div class="h3 mb-0 text-info">{{ $course->leads_count ?? 0 }}</div>
                                    </div>
                                    <div class="avatar avatar-md bg-info-lt text-info">
                                        <x-icon name="user-star" class="icon" />
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card mt-3">
                            <div class="card-header">
                                <h4 class="card-title">{{ __('dashboard.courses.show.quick_actions') }}</h4>
                            </div>
                            <div class="list-group list-group-flush">
                                <a href="{{ route('dashboard.courses.edit', $course->id) }}" class="list-group-item list-group-item-action">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm bg-primary-lt text-primary me-3">
                                            <x-icon name="edit" class="icon" />
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="fw-medium">{{ __('dashboard.courses.show.edit_course') }}</div>
                                            <div class="text-muted small">{{ __('dashboard.courses.show.update_course_info') }}</div>
                                        </div>
                                    </div>
                                </a>
                                <form action="{{ route('dashboard.courses.toggle-status', $course->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="list-group-item list-group-item-action w-100">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm {{ $course->is_active ? 'bg-warning-lt text-warning' : 'bg-success-lt text-success' }} me-3">
                                                @if($course->is_active)
                                                    <x-icon name="toggle-off" class="icon" />
                                                @else
                                                    <x-icon name="toggle-on" class="icon" />
                                                @endif
                                            </div>
                                            <div class="flex-grow-1 text-start">
                                                <div class="fw-medium">
                                                    @if($course->is_active)
                                                        {{ __('dashboard.courses.show.deactivate') }}
                                                    @else
                                                        {{ __('dashboard.courses.show.activate') }}
                                                    @endif
                                                </div>
                                                <div class="text-muted small">{{ __('dashboard.courses.show.change_course_status') }}</div>
                                            </div>
                                        </div>
                                    </button>
                                </form>
                                <button type="button" class="list-group-item list-group-item-action" onclick="duplicateCourse()">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm bg-secondary-lt text-secondary me-3">
                                            <x-icon name="copy" class="icon" />
                                        </div>
                                        <div class="flex-grow-1 text-start">
                                            <div class="fw-medium">{{ __('dashboard.courses.show.duplicate_course') }}</div>
                                            <div class="text-muted small">{{ __('dashboard.courses.show.create_course_copy') }}</div>
                                        </div>
                                    </div>
                                </button>
                                <button type="button" class="list-group-item list-group-item-action delete-btn" data-url="{{ route('dashboard.courses.destroy', $course->id) }}">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm bg-danger-lt text-danger me-3">
                                            <x-icon name="trash" class="icon" />
                                        </div>
                                        <div class="flex-grow-1 text-start">
                                            <div class="fw-medium text-danger">{{ __('dashboard.courses.show.delete_course') }}</div>
                                            <div class="text-muted small">{{ __('dashboard.courses.show.permanently_delete_course') }}</div>
                                        </div>
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Content Tab -->
            <div class="tab-pane" id="content-tab">
                @if($course->content)
                    <div class="prose">
                        {!! nl2br(e($course->content)) !!}
                    </div>
                @else
                    <div class="text-center py-5">
                        <x-icon name="file-off" class="icon icon-4x text-muted" />
                        <p class="mt-2 text-muted">{{ __('dashboard.courses.show.no_content_available') }}</p>
                    </div>
                @endif
            </div>
            
            <!-- Outline Tab -->
            <div class="tab-pane" id="outline-tab">
                @if($course->course_outline)
                    <div class="timeline timeline-simplify">
                        @foreach($course->course_outline as $index => $outline)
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
                        <x-icon name="list-off" class="icon icon-4x text-muted" />
                        <p class="mt-2 text-muted">{{ __('dashboard.courses.show.no_outline_available') }}</p>
                    </div>
                @endif
            </div>
            
            <!-- Pricing Tab -->
            <div class="tab-pane" id="pricing-tab">
                <div class="row">
                    @foreach($course->deliveryModes as $deliveryMode)
                        @php
                            $headerClass = match($deliveryMode->mode) {
                                'online' => 'bg-info-lt',
                                'offline' => 'bg-warning-lt',
                                'hybrid' => 'bg-purple-lt',
                                'workshop' => 'bg-teal-lt',
                                default => 'bg-secondary-lt',
                            };
                            $textClass = match($deliveryMode->mode) {
                                'online' => 'text-info',
                                'offline' => 'text-warning',
                                'hybrid' => 'text-purple',
                                'workshop' => 'text-teal',
                                default => 'text-secondary',
                            };
                            $icon = match($deliveryMode->mode) {
                                'online' => 'world',
                                'offline' => 'building',
                                'hybrid' => 'device-laptop',
                                'workshop' => 'calendar-event',
                                default => 'circle',
                            };
                        @endphp
                        <div class="col-md-4 mb-3">
                            <div class="card">
                                <div class="card-header {{ $headerClass }}">
                                    <h4 class="card-title {{ $textClass }}">
                                        <x-icon name="{{ $icon }}" class="icon me-2" />
                                        {{ __('dashboard.courses.show.' . $deliveryMode->mode) }}
                                    </h4>
                                </div>
                                <div class="card-body text-center">
                                    <div class="display-4 fw-bold {{ $textClass }}">{{ number_format($deliveryMode->price, 2) }} <small class="text-muted fs-6">EGP</small></div>
                                    <div class="text-muted mb-3">{{ __('dashboard.courses.show.price') }}</div>
                                    
                                    @if($deliveryMode->installments_count > 1)
                                        <div class="alert alert-info mb-3">
                                            <x-icon name="credit-card" class="icon me-2" />
                                            {{ __('dashboard.courses.show.installments_available', ['count' => $deliveryMode->installments_count]) }}
                                        </div>
                                    @endif
                                    
                                    @if($deliveryMode->default_discount_type && $deliveryMode->default_discount_value)
                                        <div class="alert alert-success mb-3">
                                            <x-icon name="discount" class="icon me-2" />
                                            @if($deliveryMode->default_discount_type === 'percentage')
                                                {{ __('dashboard.courses.show.built_in_discount_percentage', ['value' => $deliveryMode->default_discount_value]) }}
                                            @else
                                                {{ __('dashboard.courses.show.built_in_discount_fixed', ['value' => number_format($deliveryMode->default_discount_value, 2)]) }}
                                            @endif
                                        </div>
                                    @endif
                                    
                                    <ul class="list-unstyled text-start">
                                        <li class="mb-2">
                                            <x-icon name="check" class="icon text-success me-2" />
                                            {{ __('dashboard.courses.show.' . $deliveryMode->mode . '_benefit_1') }}
                                        </li>
                                        <li class="mb-2">
                                            <x-icon name="check" class="icon text-success me-2" />
                                            {{ __('dashboard.courses.show.' . $deliveryMode->mode . '_benefit_2') }}
                                        </li>
                                        <li class="mb-2">
                                            <x-icon name="check" class="icon text-success me-2" />
                                            {{ __('dashboard.courses.show.' . $deliveryMode->mode . '_benefit_3') }}
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <!-- Promotional Discounts Section -->
                @if($course->discounts->isNotEmpty())
                    <div class="card mt-4">
                        <div class="card-header">
                            <h4 class="card-title">{{ __('dashboard.courses.show.promotional_discounts') }}</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-vcenter">
                                    <thead>
                                        <tr>
                                            <th>{{ __('dashboard.courses.show.discount_type') }}</th>
                                            <th>{{ __('dashboard.courses.show.discount_value') }}</th>
                                            <th>{{ __('dashboard.courses.show.reason') }}</th>
                                            <th>{{ __('dashboard.courses.show.valid_period') }}</th>
                                            <th>{{ __('dashboard.courses.show.status') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($course->discounts as $discount)
                                            <tr>
                                                <td>
                                                    @if($discount->type === 'percentage')
                                                        <span class="badge bg-info-lt text-info">
                                                            <x-icon name="percentage" class="icon icon-sm me-1" />
                                                            {{ __('dashboard.courses.show.percentage') }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-success-lt text-success">
                                                            <x-icon name="cash" class="icon icon-sm me-1" />
                                                            {{ __('dashboard.courses.show.fixed') }}
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="fw-bold">
                                                    @if($discount->type === 'percentage')
                                                        {{ $discount->value }}%
                                                    @else
                                                        {{ number_format($discount->value, 2) }} EGP
                                                    @endif
                                                </td>
                                                <td>{{ $discount->reason ?? '-' }}</td>
                                                <td>
                                                    @if($discount->valid_from && $discount->valid_to)
                                                        <span class="text-muted">{{ $discount->valid_from->format('Y-m-d') }} - {{ $discount->valid_to->format('Y-m-d') }}</span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($discount->is_active)
                                                        <span class="badge bg-green-lt text-green">
                                                            <x-icon name="circle-check" class="icon icon-sm me-1" />
                                                            {{ __('dashboard.courses.show.active') }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary-lt text-secondary">
                                                            <x-icon name="circle-x" class="icon icon-sm me-1" />
                                                            {{ __('dashboard.courses.show.inactive') }}
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
            
            <!-- Additional Info Tab -->
            <div class="tab-pane" id="additional-info-tab">
                <div class="row g-3">
                    @if($course->lectures_count)
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1">
                                            <div class="text-muted small">{{ __('dashboard.courses.show.lectures_count') }}</div>
                                            <div class="h3 mb-0 text-primary">{{ $course->lectures_count }} {{ __('dashboard.courses.show.lectures') }}</div>
                                        </div>
                                        <div class="avatar avatar-md bg-primary-lt text-primary">
                                            <x-icon name="book" class="icon" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    @if($course->duration)
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1">
                                            <div class="text-muted small">{{ __('dashboard.courses.show.duration') }}</div>
                                            <div class="h3 mb-0 text-info">{{ $course->duration }}</div>
                                        </div>
                                        <div class="avatar avatar-md bg-info-lt text-info">
                                            <x-icon name="clock" class="icon" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    @if($course->prerequisites)
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">{{ __('dashboard.courses.show.prerequisites') }}</h4>
                                </div>
                                <div class="card-body">
                                    <p class="mb-0">{!! nl2br(e($course->prerequisites)) !!}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    @if($course->target_audience)
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">{{ __('dashboard.courses.show.target_audience') }}</h4>
                                </div>
                                <div class="card-body">
                                    <p class="mb-0">{!! nl2br(e($course->target_audience)) !!}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    @if($course->certificate)
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">{{ __('dashboard.courses.show.certificate') }}</h4>
                                </div>
                                <div class="card-body">
                                    <div class="alert alert-info mb-0">
                                        <x-icon name="certificate" class="icon me-2" />
                                        {!! nl2br(e($course->certificate)) !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    @if(!$course->lectures_count && !$course->duration && !$course->prerequisites && !$course->target_audience && !$course->certificate)
                        <div class="col-12">
                            <div class="text-center py-5">
                                <x-icon name="info-square-off" class="icon icon-4x text-muted" />
                                <p class="mt-2 text-muted">{{ __('dashboard.courses.show.no_additional_info') }}</p>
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
                                        <div class="text-muted small">{{ __('dashboard.courses.show.slug') }}</div>
                                        <div class="fw-bold"><code class="text-primary">{{ $course->slug }}</code></div>
                                    </div>
                                    <div class="avatar avatar-md bg-secondary-lt text-secondary">
                                        <x-icon name="link" class="icon" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <div class="text-muted small">{{ __('dashboard.courses.show.default_price') }}</div>
                                        <div class="fw-bold">{{ number_format($course->default_price, 2) }} EGP</div>
                                    </div>
                                    <div class="avatar avatar-md bg-success-lt text-success">
                                        <x-icon name="currency-dollar" class="icon" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <div class="text-muted small">{{ __('dashboard.courses.show.created_at') }}</div>
                                        <div class="fw-bold">{{ $course->created_at->format('Y-m-d H:i') }}</div>
                                        <small class="text-muted">{{ $course->created_at->diffForHumans() }}</small>
                                    </div>
                                    <div class="avatar avatar-md bg-purple-lt text-purple">
                                        <x-icon name="calendar-plus" class="icon" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <div class="text-muted small">{{ __('dashboard.courses.show.updated_at') }}</div>
                                        <div class="fw-bold">{{ $course->updated_at->format('Y-m-d H:i') }}</div>
                                        <small class="text-muted">{{ $course->updated_at->diffForHumans() }}</small>
                                    </div>
                                    <div class="avatar avatar-md bg-purple-lt text-purple">
                                        <x-icon name="calendar-check" class="icon" />
                                    </div>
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
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="fw-bold">{{ __('dashboard.courses.show.arabic') }}</div>
                                                <div class="text-muted small">{{ __('dashboard.courses.show.available') }}</div>
                                            </div>
                                            <div class="avatar avatar-md bg-primary-lt text-primary">
                                                <x-icon name="world" class="icon" />
                                            </div>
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
                                                <div class="text-muted small">{{ __('dashboard.courses.show.available') }}</div>
                                            </div>
                                            <div class="avatar avatar-md bg-info-lt text-info">
                                                <x-icon name="world" class="icon" />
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
</div>

<!-- Related Data Section -->
@if($course->groups_count > 0 || $course->leads_count > 0)
<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ __('dashboard.courses.show.related_data') }}</h3>
    </div>
    <div class="card-body">
        <div class="row g-3">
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
                                    <div class="h1 mb-1 text-primary">{{ $course->groups_count }}</div>
                                    <div class="text-muted small">{{ __('dashboard.courses.show.groups_found') }}</div>
                                </div>
                                <div class="avatar avatar-lg bg-primary-lt text-primary">
                                    <x-icon name="users" class="icon" />
                                </div>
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
                                    <div class="h1 mb-1 text-info">{{ $course->leads_count }}</div>
                                    <div class="text-muted small">{{ __('dashboard.courses.show.leads_found') }}</div>
                                </div>
                                <div class="avatar avatar-lg bg-info-lt text-info">
                                    <x-icon name="user-star" class="icon" />
                                </div>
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
// Delete confirmation for all delete buttons
document.querySelectorAll('.delete-btn').forEach(button => {
    button.addEventListener('click', function(e) {
        e.preventDefault();
        const url = this.getAttribute('data-url');
        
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
    });
});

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