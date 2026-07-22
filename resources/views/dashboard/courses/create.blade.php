{{-- dashboard.courses.create --}}
@extends('layouts.app')

@section('page-title', __('dashboard.courses.create.create_course'))
@section('page-pretitle', __('dashboard.courses.create.courses'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.courses.index') }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.courses.create.back_to_courses') }}
    </a>
@endsection

@section('content')
<div class="row row-deck row-cards">
    <div class="col-12">
        <form method="POST" action="{{ route('dashboard.courses.store') }}" id="course-form">
            @csrf
            <!-- Basic Information Card -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.courses.create.course_information') }}</h3>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="slug" class="form-label">{{ __('dashboard.courses.create.slug') }} <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="slug" name="slug" 
                                       value="{{ old('slug') }}" required>
                                <button type="button" class="btn" onclick="generateSlug()">
                                    <i class="ti ti-refresh"></i>
                                </button>
                            </div>
                            @error('slug')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="default_price" class="form-label">{{ __('dashboard.courses.create.default_price') }} <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control" id="default_price" name="default_price" 
                                       value="{{ old('default_price') }}" step="0.01" min="0" required>
                            </div>
                            <small class="text-muted">{{ __('dashboard.courses.create.default_price_hint') ?? 'This is the base price. Actual prices are set per delivery mode below.' }}</small>
                            @error('default_price')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">{{ __('dashboard.courses.create.delivery_modes') }} <span class="text-danger">*</span></label>
                            <div class="form-selectgroup">
                                <label class="form-selectgroup-item flex-fill">
                                    <input type="checkbox" name="delivery_modes[]" value="online" class="form-selectgroup-input delivery-mode-checkbox" {{ in_array('online', old('delivery_modes', ['online'])) ? 'checked' : '' }}>
                                    <span class="form-selectgroup-label">
                                        <i class="ti ti-world me-2"></i>{{ __('dashboard.courses.create.online') }}
                                    </span>
                                </label>
                                <label class="form-selectgroup-item flex-fill">
                                    <input type="checkbox" name="delivery_modes[]" value="offline" class="form-selectgroup-input delivery-mode-checkbox" {{ in_array('offline', old('delivery_modes', [])) ? 'checked' : '' }}>
                                    <span class="form-selectgroup-label">
                                        <i class="ti ti-building me-2"></i>{{ __('dashboard.courses.create.offline') }}
                                    </span>
                                </label>
                                <label class="form-selectgroup-item flex-fill">
                                    <input type="checkbox" name="delivery_modes[]" value="hybrid" class="form-selectgroup-input delivery-mode-checkbox" {{ in_array('hybrid', old('delivery_modes', [])) ? 'checked' : '' }}>
                                    <span class="form-selectgroup-label">
                                        <i class="ti ti-device-laptop me-2"></i>{{ __('dashboard.courses.create.hybrid') }}
                                    </span>
                                </label>
                            </div>
                            @error('delivery_modes')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">{{ __('dashboard.courses.create.status') }}</label>
                            <div class="form-selectgroup">
                                <label class="form-selectgroup-item flex-fill">
                                    <input type="radio" name="is_active" value="1" class="form-selectgroup-input" {{ old('is_active', 1) == 1 ? 'checked' : '' }}>
                                    <span class="form-selectgroup-label">
                                        <i class="ti ti-check me-2"></i>{{ __('dashboard.courses.create.active') }}
                                    </span>
                                </label>
                                <label class="form-selectgroup-item flex-fill">
                                    <input type="radio" name="is_active" value="0" class="form-selectgroup-input" {{ old('is_active', 1) == 0 ? 'checked' : '' }}>
                                    <span class="form-selectgroup-label">
                                        <i class="ti ti-x me-2"></i>{{ __('dashboard.courses.create.inactive') }}
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pricing Card (Dynamic based on delivery modes) -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.courses.create.pricing') }}</h3>
                    <small class="text-muted ms-2">{{ __('dashboard.courses.create.pricing_hint') ?? 'Set prices for each selected delivery mode. At least one price is required.' }}</small>
                </div>
                <div class="card-body">
                    <div class="row g-3" id="pricing-container">
                        <!-- Online Price -->
                        <div class="col-md-4 pricing-field" data-mode="online">
                            <label for="pricing_online" class="form-label">{{ __('dashboard.courses.create.online_price') }} <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control" id="pricing_online" name="pricing[online]" 
                                       value="{{ old('pricing.online') }}" step="0.01" min="0">
                            </div>
                            @error('pricing.online')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Offline Price -->
                        <div class="col-md-4 pricing-field" data-mode="offline">
                            <label for="pricing_offline" class="form-label">{{ __('dashboard.courses.create.offline_price') }}</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control" id="pricing_offline" name="pricing[offline]" 
                                       value="{{ old('pricing.offline') }}" step="0.01" min="0">
                            </div>
                            @error('pricing.offline')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Hybrid Price -->
                        <div class="col-md-4 pricing-field" data-mode="hybrid">
                            <label for="pricing_hybrid" class="form-label">{{ __('dashboard.courses.create.hybrid_price') }}</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control" id="pricing_hybrid" name="pricing[hybrid]" 
                                       value="{{ old('pricing.hybrid') }}" step="0.01" min="0">
                            </div>
                            @error('pricing.hybrid')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div id="pricing-warning" class="alert alert-warning mt-3 d-none">
                        <i class="ti ti-alert-triangle me-2"></i>{{ __('dashboard.courses.create.please_enter_at_least_one_price') ?? 'Please enter at least one price for a selected delivery mode.' }}
                    </div>
                </div>
            </div>

            <!-- Promotional Discounts Card (NEW) -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.courses.create.promotional_discounts') ?? 'Promotional Discounts' }}</h3>
                    <small class="text-muted ms-2">{{ __('dashboard.courses.create.discounts_hint') ?? 'Optional promotional campaigns. These are separate from built-in delivery mode discounts.' }}</small>
                </div>
                <div class="card-body">
                    <div id="discounts-container">
                        @foreach(old('discounts', []) as $index => $discount)
                            <div class="discount-item border rounded p-3 mb-3">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label">{{ __('dashboard.courses.create.discount_type') ?? 'Type' }}</label>
                                        <select name="discounts[{{ $index }}][type]" class="form-select">
                                            <option value="percentage" {{ $discount['type'] ?? '' == 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                                            <option value="fixed" {{ $discount['type'] ?? '' == 'fixed' ? 'selected' : '' }}>Fixed Amount ($)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">{{ __('dashboard.courses.create.discount_value') ?? 'Value' }}</label>
                                        <input type="number" name="discounts[{{ $index }}][value]" class="form-control" value="{{ $discount['value'] ?? '' }}" step="0.01" min="0">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('dashboard.courses.create.discount_reason') ?? 'Reason' }}</label>
                                        <input type="text" name="discounts[{{ $index }}][reason]" class="form-control" value="{{ $discount['reason'] ?? '' }}" placeholder="e.g., Summer Campaign">
                                    </div>
                                    <div class="col-md-5">
                                        <label class="form-label">{{ __('dashboard.courses.create.valid_from') ?? 'Valid From' }}</label>
                                        <input type="datetime-local" name="discounts[{{ $index }}][valid_from]" class="form-control" value="{{ $discount['valid_from'] ?? '' }}">
                                    </div>
                                    <div class="col-md-5">
                                        <label class="form-label">{{ __('dashboard.courses.create.valid_to') ?? 'Valid To' }}</label>
                                        <input type="datetime-local" name="discounts[{{ $index }}][valid_to]" class="form-control" value="{{ $discount['valid_to'] ?? '' }}">
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end">
                                        <button type="button" class="btn btn-outline-danger w-100" onclick="removeDiscount(this)">
                                            <i class="ti ti-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" class="btn btn-outline-primary" onclick="addDiscount()">
                        <i class="ti ti-plus me-1"></i>{{ __('dashboard.courses.create.add_discount') ?? 'Add Discount' }}
                    </button>
                </div>
            </div>

            <!-- Course Duration & Additional Info Card -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.courses.create.course_details') ?? 'Course Details' }}</h3>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <!-- Lectures Count -->
                        <div class="col-md-6">
                            <label for="lectures_count" class="form-label">{{ __('dashboard.courses.create.lectures_count') ?? 'Lectures Count' }}</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="lectures_count" name="lectures_count" 
                                    value="{{ old('lectures_count') }}" min="1" step="1">
                                <span class="input-group-text">{{ __('dashboard.courses.create.lectures') ?? 'lectures' }}</span>
                            </div>
                            @error('lectures_count')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Translatable Course Details Card -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.courses.create.course_details_translatable') ?? 'Course Details (Translatable)' }}</h3>
                    <ul class="nav nav-tabs card-header-tabs" data-bs-toggle="tabs">
                        <li class="nav-item">
                            <a href="#details-arabic-tab" class="nav-link active" data-bs-toggle="tab">
                                <i class="ti ti-language me-2"></i>{{ __('dashboard.courses.create.arabic') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#details-english-tab" class="nav-link" data-bs-toggle="tab">
                                <i class="ti ti-language me-2"></i>{{ __('dashboard.courses.create.english') }}
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <!-- Arabic Tab -->
                        <div class="tab-pane active show" id="details-arabic-tab">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="ar_duration" class="form-label">{{ __('dashboard.courses.create.duration') ?? 'Duration' }} ({{ __('dashboard.courses.create.arabic') }})</label>
                                    <input type="text" class="form-control" id="ar_duration" name="translations[0][duration]" 
                                        value="{{ old('translations.0.duration') }}" placeholder="مثال: 3 أشهر - 45 ساعة">
                                    @error('translations.0.duration')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="ar_prerequisites" class="form-label">{{ __('dashboard.courses.create.prerequisites') ?? 'Prerequisites' }} ({{ __('dashboard.courses.create.arabic') }})</label>
                                    <textarea class="form-control" id="ar_prerequisites" name="translations[0][prerequisites]" rows="3">{{ old('translations.0.prerequisites') }}</textarea>
                                    @error('translations.0.prerequisites')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="ar_target_audience" class="form-label">{{ __('dashboard.courses.create.target_audience') ?? 'Target Audience' }} ({{ __('dashboard.courses.create.arabic') }})</label>
                                    <textarea class="form-control" id="ar_target_audience" name="translations[0][target_audience]" rows="3">{{ old('translations.0.target_audience') }}</textarea>
                                    @error('translations.0.target_audience')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="ar_certificate" class="form-label">{{ __('dashboard.courses.create.certificate') ?? 'Certificate' }} ({{ __('dashboard.courses.create.arabic') }})</label>
                                    <textarea class="form-control" id="ar_certificate" name="translations[0][certificate]" rows="3">{{ old('translations.0.certificate') }}</textarea>
                                    @error('translations.0.certificate')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- English Tab -->
                        <div class="tab-pane" id="details-english-tab">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="en_duration" class="form-label">{{ __('dashboard.courses.create.duration') ?? 'Duration' }} ({{ __('dashboard.courses.create.english') }})</label>
                                    <input type="text" class="form-control" id="en_duration" name="translations[1][duration]" 
                                        value="{{ old('translations.1.duration') }}" placeholder="e.g., 3 months - 45 hours">
                                    @error('translations.1.duration')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="en_prerequisites" class="form-label">{{ __('dashboard.courses.create.prerequisites') ?? 'Prerequisites' }} ({{ __('dashboard.courses.create.english') }})</label>
                                    <textarea class="form-control" id="en_prerequisites" name="translations[1][prerequisites]" rows="3">{{ old('translations.1.prerequisites') }}</textarea>
                                    @error('translations.1.prerequisites')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="en_target_audience" class="form-label">{{ __('dashboard.courses.create.target_audience') ?? 'Target Audience' }} ({{ __('dashboard.courses.create.english') }})</label>
                                    <textarea class="form-control" id="en_target_audience" name="translations[1][target_audience]" rows="3">{{ old('translations.1.target_audience') }}</textarea>
                                    @error('translations.1.target_audience')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="en_certificate" class="form-label">{{ __('dashboard.courses.create.certificate') ?? 'Certificate' }} ({{ __('dashboard.courses.create.english') }})</label>
                                    <textarea class="form-control" id="en_certificate" name="translations[1][certificate]" rows="3">{{ old('translations.1.certificate') }}</textarea>
                                    @error('translations.1.certificate')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Translations Card -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.courses.create.course_content') }}</h3>
                    <ul class="nav nav-tabs card-header-tabs" data-bs-toggle="tabs">
                        <li class="nav-item">
                            <a href="#arabic-tab" class="nav-link active" data-bs-toggle="tab">
                                <i class="ti ti-language me-2"></i>{{ __('dashboard.courses.create.arabic') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#english-tab" class="nav-link" data-bs-toggle="tab">
                                <i class="ti ti-language me-2"></i>{{ __('dashboard.courses.create.english') }}
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <!-- Arabic Tab -->
                        <div class="tab-pane active show" id="arabic-tab">
                            <div class="row g-3">
                                <div class="col-12">
                                    <input type="hidden" name="translations[0][language]" value="ar">
                                    
                                    <label for="ar_title" class="form-label">{{ __('dashboard.courses.create.title') }} ({{ __('dashboard.courses.create.arabic') }}) <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="ar_title" name="translations[0][title]" 
                                           value="{{ old('translations.0.title') }}" required>
                                    @error('translations.0.title')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="ar_short_description" class="form-label">{{ __('dashboard.courses.create.short_description') }} ({{ __('dashboard.courses.create.arabic') }})</label>
                                    <textarea class="form-control" id="ar_short_description" name="translations[0][short_description]" rows="2">{{ old('translations.0.short_description') }}</textarea>
                                    @error('translations.0.short_description')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="ar_description" class="form-label">{{ __('dashboard.courses.create.description') }} ({{ __('dashboard.courses.create.arabic') }})</label>
                                    <textarea class="form-control" id="ar_description" name="translations[0][description]" rows="3">{{ old('translations.0.description') }}</textarea>
                                    @error('translations.0.description')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="ar_content" class="form-label">{{ __('dashboard.courses.create.content') }} ({{ __('dashboard.courses.create.arabic') }})</label>
                                    <textarea class="form-control" id="ar_content" name="translations[0][content]" rows="10">{{ old('translations.0.content') }}</textarea>
                                    @error('translations.0.content')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="ar_final_output" class="form-label">{{ __('dashboard.courses.create.final_output') }} ({{ __('dashboard.courses.create.arabic') }})</label>
                                    <input type="text" class="form-control" id="ar_final_output" name="translations[0][final_output]" 
                                           value="{{ old('translations.0.final_output') }}">
                                    @error('translations.0.final_output')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="ar_course_goals" class="form-label">{{ __('dashboard.courses.create.course_goals') }} ({{ __('dashboard.courses.create.arabic') }})</label>
                                    <div id="ar_course_goals_container">
                                        @foreach(old('translations.0.course_goals', ['']) as $index => $goal)
                                            <div class="input-group mb-2">
                                                <input type="text" class="form-control" name="translations[0][course_goals][]" value="{{ $goal }}">
                                                <button type="button" class="btn" onclick="removeGoal(this)">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            </div>
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-secondary btn-sm" onclick="addGoal('ar')">
                                        <i class="ti ti-plus me-1"></i>{{ __('dashboard.courses.create.add_goal') }}
                                    </button>
                                    @error('translations.0.course_goals')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="ar_course_outline" class="form-label">{{ __('dashboard.courses.create.course_outline') }} ({{ __('dashboard.courses.create.arabic') }})</label>
                                    <div id="ar_course_outline_container">
                                        @foreach(old('translations.0.course_outline', ['']) as $index => $outline)
                                            <div class="input-group mb-2">
                                                <input type="text" class="form-control" name="translations[0][course_outline][]" value="{{ $outline }}">
                                                <button type="button" class="btn" onclick="removeOutline(this)">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            </div>
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-secondary btn-sm" onclick="addOutline('ar')">
                                        <i class="ti ti-plus me-1"></i>{{ __('dashboard.courses.create.add_outline_item') }}
                                    </button>
                                    @error('translations.0.course_outline')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <!-- English Tab -->
                        <div class="tab-pane" id="english-tab">
                            <div class="row g-3">
                                <div class="col-12">
                                    <input type="hidden" name="translations[1][language]" value="en">
                                    
                                    <label for="en_title" class="form-label">{{ __('dashboard.courses.create.title') }} ({{ __('dashboard.courses.create.english') }}) <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="en_title" name="translations[1][title]" 
                                           value="{{ old('translations.1.title') }}" required>
                                    @error('translations.1.title')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="en_short_description" class="form-label">{{ __('dashboard.courses.create.short_description') }} ({{ __('dashboard.courses.create.english') }})</label>
                                    <textarea class="form-control" id="en_short_description" name="translations[1][short_description]" rows="2">{{ old('translations.1.short_description') }}</textarea>
                                    @error('translations.1.short_description')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="en_description" class="form-label">{{ __('dashboard.courses.create.description') }} ({{ __('dashboard.courses.create.english') }})</label>
                                    <textarea class="form-control" id="en_description" name="translations[1][description]" rows="3">{{ old('translations.1.description') }}</textarea>
                                    @error('translations.1.description')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="en_content" class="form-label">{{ __('dashboard.courses.create.content') }} ({{ __('dashboard.courses.create.english') }})</label>
                                    <textarea class="form-control" id="en_content" name="translations[1][content]" rows="10">{{ old('translations.1.content') }}</textarea>
                                    @error('translations.1.content')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="en_final_output" class="form-label">{{ __('dashboard.courses.create.final_output') }} ({{ __('dashboard.courses.create.english') }})</label>
                                    <input type="text" class="form-control" id="en_final_output" name="translations[1][final_output]" 
                                           value="{{ old('translations.1.final_output') }}">
                                    @error('translations.1.final_output')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="en_course_goals" class="form-label">{{ __('dashboard.courses.create.course_goals') }} ({{ __('dashboard.courses.create.english') }})</label>
                                    <div id="en_course_goals_container">
                                        @foreach(old('translations.1.course_goals', ['']) as $index => $goal)
                                            <div class="input-group mb-2">
                                                <input type="text" class="form-control" name="translations[1][course_goals][]" value="{{ $goal }}">
                                                <button type="button" class="btn" onclick="removeGoal(this)">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            </div>
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-secondary btn-sm" onclick="addGoal('en')">
                                        <i class="ti ti-plus me-1"></i>{{ __('dashboard.courses.create.add_goal') }}
                                    </button>
                                    @error('translations.1.course_goals')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="en_course_outline" class="form-label">{{ __('dashboard.courses.create.course_outline') }} ({{ __('dashboard.courses.create.english') }})</label>
                                    <div id="en_course_outline_container">
                                        @foreach(old('translations.1.course_outline', ['']) as $index => $outline)
                                            <div class="input-group mb-2">
                                                <input type="text" class="form-control" name="translations[1][course_outline][]" value="{{ $outline }}">
                                                <button type="button" class="btn" onclick="removeOutline(this)">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            </div>
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-secondary btn-sm" onclick="addOutline('en')">
                                        <i class="ti ti-plus me-1"></i>{{ __('dashboard.courses.create.add_outline_item') }}
                                    </button>
                                    @error('translations.1.course_outline')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="card">
                <div class="card-body">
                    <div class="d-flex">
                        <button type="submit" class="btn btn-primary">
                            <i class="ti ti-device-floppy me-2"></i>{{ __('dashboard.courses.create.save_course') }}
                        </button>
                        <a href="{{ route('dashboard.courses.index') }}" class="btn btn-secondary ms-2">
                            <i class="ti ti-x me-2"></i>{{ __('dashboard.courses.create.cancel') }}
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('js')
    <script>
        let discountIndex = {{ count(old('discounts', [])) }};

        // ═══════════════════════════════════════════════════════════
        // Delivery Modes ↔ Pricing Fields Synchronization
        // ═══════════════════════════════════════════════════════════
        function syncPricingFields() {
            const selectedModes = Array.from(document.querySelectorAll('.delivery-mode-checkbox:checked'))
                .map(cb => cb.value);
            
            document.querySelectorAll('.pricing-field').forEach(field => {
                const mode = field.dataset.mode;
                const input = field.querySelector('input');
                
                if (selectedModes.includes(mode)) {
                    field.style.display = '';
                    // ✅ إزالة input.required = true; لأن الحقل لم يعد إجبارياً
                } else {
                    field.style.display = 'none';
                    // ✅ إزالة input.required = false;
                    // ✅ لا نمسح القيمة (input.value = '') حتى لا يفقد المستخدم بياناته إذا ألغى التحديد بالخطأ
                }
            });
            
            // ✅ إخفاء رسالة التحذير دائماً (لأنها لم تعد ضرورية)
            const warning = document.getElementById('pricing-warning');
            if (warning) warning.classList.add('d-none');
        }

        // Initialize on load
        document.addEventListener('DOMContentLoaded', syncPricingFields);

        // Listen for checkbox changes
        document.querySelectorAll('.delivery-mode-checkbox').forEach(cb => {
            cb.addEventListener('change', function() {
                // ✅ إذا تم تحديد الوضع، وكان حقل السعر فارغاً، نملؤه تلقائياً بالسعر الافتراضي
                if (this.checked) {
                    const mode = this.value;
                    const input = document.getElementById('pricing_' + mode);
                    const defaultPrice = document.getElementById('default_price').value;
                    
                    if (input && !input.value && defaultPrice) {
                        input.value = defaultPrice;
                    }
                }
                syncPricingFields();
            });
        });

        // ═══════════════════════════════════════════════════════════
        // Slug Generation
        // ═══════════════════════════════════════════════════════════
        function generateSlug() {
            const arTitle = document.getElementById('ar_title')?.value;
            const enTitle = document.getElementById('en_title')?.value;
            const title = arTitle || enTitle;
            const language = arTitle ? 'ar' : 'en';
            
            if (!title) return;
            
            fetch('{{ route("dashboard.courses.generate-slug") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    title: title,
                    language: language
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('slug').value = data.data.slug;
                }
            })
            .catch(error => {
                console.error('Error generating slug:', error);
            });
        }

        document.getElementById('ar_title')?.addEventListener('blur', generateSlug);
        document.getElementById('en_title')?.addEventListener('blur', generateSlug);

        // ═══════════════════════════════════════════════════════════
        // Course Goals & Outline Management
        // ═══════════════════════════════════════════════════════════
        function addGoal(language) {
            const container = document.getElementById(language + '_course_goals_container');
            const div = document.createElement('div');
            div.className = 'input-group mb-2';
            div.innerHTML = `
                <input type="text" class="form-control" name="translations[${language === 'ar' ? '0' : '1'}][course_goals][]" value="">
                <button type="button" class="btn" onclick="removeGoal(this)">
                    <i class="ti ti-trash"></i>
                </button>
            `;
            container.appendChild(div);
        }

        function removeGoal(button) {
            button.parentElement.remove();
        }

        function addOutline(language) {
            const container = document.getElementById(language + '_course_outline_container');
            const div = document.createElement('div');
            div.className = 'input-group mb-2';
            div.innerHTML = `
                <input type="text" class="form-control" name="translations[${language === 'ar' ? '0' : '1'}][course_outline][]" value="">
                <button type="button" class="btn" onclick="removeOutline(this)">
                    <i class="ti ti-trash"></i>
                </button>
            `;
            container.appendChild(div);
        }

        function removeOutline(button) {
            button.parentElement.remove();
        }

        // ═══════════════════════════════════════════════════════════
        // Discounts Management
        // ═══════════════════════════════════════════════════════════
        function addDiscount() {
            const container = document.getElementById('discounts-container');
            const div = document.createElement('div');
            div.className = 'discount-item border rounded p-3 mb-3';
            div.innerHTML = `
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">{{ __('dashboard.courses.create.discount_type') ?? 'Type' }}</label>
                        <select name="discounts[${discountIndex}][type]" class="form-select">
                            <option value="percentage">Percentage (%)</option>
                            <option value="fixed">Fixed Amount ($)</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('dashboard.courses.create.discount_value') ?? 'Value' }}</label>
                        <input type="number" name="discounts[${discountIndex}][value]" class="form-control" step="0.01" min="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('dashboard.courses.create.discount_reason') ?? 'Reason' }}</label>
                        <input type="text" name="discounts[${discountIndex}][reason]" class="form-control" placeholder="e.g., Summer Campaign">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">{{ __('dashboard.courses.create.valid_from') ?? 'Valid From' }}</label>
                        <input type="datetime-local" name="discounts[${discountIndex}][valid_from]" class="form-control">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">{{ __('dashboard.courses.create.valid_to') ?? 'Valid To' }}</label>
                        <input type="datetime-local" name="discounts[${discountIndex}][valid_to]" class="form-control">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button" class="btn btn-outline-danger w-100" onclick="removeDiscount(this)">
                            <i class="ti ti-trash"></i>
                        </button>
                    </div>
                </div>
            `;
            container.appendChild(div);
            discountIndex++;
        }

        function removeDiscount(button) {
            button.closest('.discount-item').remove();
        }

        // ═══════════════════════════════════════════════════════════
        // Discount Dates Validation (Front-end)
        // ═══════════════════════════════════════════════════════════
        function validateDiscountDates() {
            let isValid = true;
            const discountItems = document.querySelectorAll('.discount-item');
            
            discountItems.forEach(item => {
                const validFromInput = item.querySelector('input[name*="[valid_from]"]');
                const validToInput = item.querySelector('input[name*="[valid_to]"]');
                
                let errorDiv = item.querySelector('.discount-date-errors');
                if (!errorDiv) {
                    errorDiv = document.createElement('div');
                    errorDiv.className = 'discount-date-errors text-danger mt-2';
                    errorDiv.style.fontSize = '0.875em';
                    item.appendChild(errorDiv);
                }
                errorDiv.innerHTML = '';

                if (validFromInput && validFromInput.value && validToInput && validToInput.value) {
                    const fromDate = new Date(validFromInput.value);
                    const toDate = new Date(validToInput.value);
                    const minToDate = new Date(fromDate.getTime() + 5 * 60 * 1000);

                    if (toDate <= fromDate) {
                        errorDiv.innerHTML += `<div><i class="ti ti-alert-circle me-1"></i>{{ __('dashboard.courses.validation.valid_to_must_be_after_valid_from') }}</div>`;
                        isValid = false;
                    } else if (toDate < minToDate) {
                        errorDiv.innerHTML += `<div><i class="ti ti-alert-circle me-1"></i>{{ __('dashboard.courses.validation.valid_to_must_be_at_least_5_minutes') }}</div>`;
                        isValid = false;
                    }
                }
            });
            
            return isValid;
        }

        document.addEventListener('change', function(e) {
            if (e.target.matches('input[name*="[valid_from]"], input[name*="[valid_to]"]')) {
                validateDiscountDates();
            }
        });

        // ═══════════════════════════════════════════════════════════
        // Form Validation
        // ═══════════════════════════════════════════════════════════
        document.getElementById('course-form')?.addEventListener('submit', function(e) {
            // ✅ تم إزالة التحقق الإجباري لـ Delivery Modes و Pricing
            
            const arTitle = document.getElementById('ar_title')?.value;
            const enTitle = document.getElementById('en_title')?.value;
            
            if (!arTitle || !enTitle) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: '{{ __("dashboard.courses.create.validation_error") }}',
                    text: '{{ __("dashboard.courses.create.please_fill_title_in_both_languages") }}',
                });
                return;
            }

            // ✅ التحقق من تواريخ الخصومات قبل الإرسال
            if (!validateDiscountDates()) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: '{{ __("dashboard.courses.create.validation_error") }}',
                    text: '{{ __("dashboard.courses.validation.please_check_discount_dates") }}',
                });
                const firstError = document.querySelector('.discount-date-errors:not(:empty)');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                return;
            }
        });
    </script>
@endpush