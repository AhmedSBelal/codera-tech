{{-- dashboard.courses.edit --}}
{{-- @extends('layouts.app')

@section('page-title', __('dashboard.courses.edit.edit_course'))
@section('page-pretitle', __('dashboard.courses.edit.courses'))
@section('page-title', __('dashboard.courses.edit.edit_course'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.courses.show', $course->id) }}" class="btn btn-outline-primary">
        <i class="ti ti-eye me-2"></i>{{ __('dashboard.courses.edit.view_course') }}
    </a>
    <a href="{{ route('dashboard.courses.index') }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.courses.edit.back_to_courses') }}
    </a>
@endsection

@section('content')
<div class="row row-deck row-cards">
    <div class="col-12">
        <form method="POST" action="{{ route('dashboard.courses.update', $course->id) }}" id="course-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.courses.edit.course_information') }}</h3>
                </div>
                <div class="card-body">
                    <!-- Basic Information -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="slug" class="form-label">{{ __('dashboard.courses.edit.slug') }} <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="slug" name="slug" 
                                       value="{{ old('slug', $course->slug) }}" required>
                                <button type="button" class="btn" onclick="generateSlug()">
                                    <i class="ti ti-refresh"></i>
                                </button>
                            </div>
                            @error('slug')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="default_price" class="form-label">{{ __('dashboard.courses.edit.default_price') }} <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control" id="default_price" name="default_price" 
                                       value="{{ old('default_price', $course->default_price) }}" step="0.01" min="0" required>
                            </div>
                            @error('default_price')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">{{ __('dashboard.courses.edit.delivery_modes') }} <span class="text-danger">*</span></label>
                            <div class="form-selectgroup">
                                <label class="form-selectgroup-item flex-fill">
                                    <input type="checkbox" name="delivery_modes[]" value="online" class="form-selectgroup-input" 
                                           {{ in_array('online', old('delivery_modes', json_decode($course->delivery_modes))) ? 'checked' : '' }}>
                                    <span class="form-selectgroup-label">
                                        <i class="ti ti-world me-2"></i>{{ __('dashboard.courses.edit.online') }}
                                    </span>
                                </label>
                                <label class="form-selectgroup-item flex-fill">
                                    <input type="checkbox" name="delivery_modes[]" value="offline" class="form-selectgroup-input" 
                                           {{ in_array('offline', old('delivery_modes', json_decode($course->delivery_modes))) ? 'checked' : '' }}>
                                    <span class="form-selectgroup-label">
                                        <i class="ti ti-building me-2"></i>{{ __('dashboard.courses.edit.offline') }}
                                    </span>
                                </label>
                                <label class="form-selectgroup-item flex-fill">
                                    <input type="checkbox" name="delivery_modes[]" value="hybrid" class="form-selectgroup-input" 
                                           {{ in_array('hybrid', old('delivery_modes', json_decode($course->delivery_modes))) ? 'checked' : '' }}>
                                    <span class="form-selectgroup-label">
                                        <i class="ti ti-device-laptop me-2"></i>{{ __('dashboard.courses.edit.hybrid') }}
                                    </span>
                                </label>
                            </div>
                            @error('delivery_modes')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">{{ __('dashboard.courses.edit.status') }}</label>
                            <div class="form-selectgroup">
                                <label class="form-selectgroup-item flex-fill">
                                    <input type="radio" name="is_active" value="1" class="form-selectgroup-input" 
                                           {{ old('is_active', $course->is_active) == 1 ? 'checked' : '' }}>
                                    <span class="form-selectgroup-label">
                                        <i class="ti ti-check me-2"></i>{{ __('dashboard.courses.edit.active') }}
                                    </span>
                                </label>
                                <label class="form-selectgroup-item flex-fill">
                                    <input type="radio" name="is_active" value="0" class="form-selectgroup-input" 
                                           {{ old('is_active', $course->is_active) == 0 ? 'checked' : '' }}>
                                    <span class="form-selectgroup-label">
                                        <i class="ti ti-x me-2"></i>{{ __('dashboard.courses.edit.inactive') }}
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Translations -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.courses.edit.course_content') }}</h3>
                    <ul class="nav nav-tabs card-header-tabs" data-bs-toggle="tabs">
                        <li class="nav-item">
                            <a href="#arabic-tab" class="nav-link active" data-bs-toggle="tab">
                                <i class="ti ti-language me-2"></i>{{ __('dashboard.courses.edit.arabic') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#english-tab" class="nav-link" data-bs-toggle="tab">
                                <i class="ti ti-language me-2"></i>{{ __('dashboard.courses.edit.english') }}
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
                                    <label for="ar_title" class="form-label">{{ __('dashboard.courses.edit.title') }} ({{ __('dashboard.courses.edit.arabic') }}) <span class="text-danger">*</span></label>
                                    <input type="hidden" name="translations[0][language]" value="ar">
                                    <input type="text" class="form-control" id="ar_title" name="translations[0][title]" 
                                           value="{{ old('translations.0.title', $course->getTranslation('title', 'ar')) }}" required>
                                    @error('translations.0.title')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="ar_short_description" class="form-label">{{ __('dashboard.courses.edit.short_description') }} ({{ __('dashboard.courses.edit.arabic') }})</label>
                                    <textarea class="form-control" id="ar_short_description" name="translations[0][short_description]" rows="2">{{ old('translations.0.short_description', $course->getTranslation('short_description', 'ar')) }}</textarea>
                                    @error('translations.0.short_description')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="ar_description" class="form-label">{{ __('dashboard.courses.edit.description') }} ({{ __('dashboard.courses.edit.arabic') }})</label>
                                    <textarea class="form-control" id="ar_description" name="translations[0][description]" rows="3">{{ old('translations.0.description', $course->getTranslation('description', 'ar')) }}</textarea>
                                    @error('translations.0.description')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="ar_content" class="form-label">{{ __('dashboard.courses.edit.content') }} ({{ __('dashboard.courses.edit.arabic') }})</label>
                                    <textarea class="form-control" id="ar_content" name="translations[0][content]" rows="10">{{ old('translations.0.content', $course->getTranslation('content', 'ar')) }}</textarea>
                                    @error('translations.0.content')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="ar_final_output" class="form-label">{{ __('dashboard.courses.edit.final_output') }} ({{ __('dashboard.courses.edit.arabic') }})</label>
                                    <input type="text" class="form-control" id="ar_final_output" name="translations[0][final_output]" 
                                           value="{{ old('translations.0.final_output', $course->getTranslation('final_output', 'ar')) }}">
                                    @error('translations.0.final_output')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="ar_course_goals" class="form-label">{{ __('dashboard.courses.edit.course_goals') }} ({{ __('dashboard.courses.edit.arabic') }})</label>
                                    <textarea class="form-control" id="ar_course_goals" name="translations[0][course_goals]" rows="5">{{ old('translations.0.course_goals', implode("\n", json_decode($course->getTranslation('course_goals', 'ar') ?? '[]'))) }}</textarea>
                                    <small class="form-hint">{{ __('dashboard.courses.edit.enter_one_goal_per_line') }}</small>
                                    @error('translations.0.course_goals')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="ar_course_outline" class="form-label">{{ __('dashboard.courses.edit.course_outline') }} ({{ __('dashboard.courses.edit.arabic') }})</label>
                                    <textarea class="form-control" id="ar_course_outline" name="translations[0][course_outline]" rows="5">{{ old('translations.0.course_outline', implode("\n", json_decode($course->getTranslation('course_outline', 'ar') ?? '[]'))) }}</textarea>
                                    <small class="form-hint">{{ __('dashboard.courses.edit.enter_one_item_per_line') }}</small>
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
                                    <label for="en_title" class="form-label">{{ __('dashboard.courses.edit.title') }} ({{ __('dashboard.courses.edit.english') }}) <span class="text-danger">*</span></label>
                                    <input type="hidden" name="translations[1][language]" value="en">
                                    <input type="text" class="form-control" id="en_title" name="translations[1][title]" 
                                           value="{{ old('translations.1.title', $course->getTranslation('title', 'en')) }}" required>
                                    @error('translations.1.title')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="en_short_description" class="form-label">{{ __('dashboard.courses.edit.short_description') }} ({{ __('dashboard.courses.edit.english') }})</label>
                                    <textarea class="form-control" id="en_short_description" name="translations[1][short_description]" rows="2">{{ old('translations.1.short_description', $course->getTranslation('short_description', 'en')) }}</textarea>
                                    @error('translations.1.short_description')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="en_description" class="form-label">{{ __('dashboard.courses.edit.description') }} ({{ __('dashboard.courses.edit.english') }})</label>
                                    <textarea class="form-control" id="en_description" name="translations[1][description]" rows="3">{{ old('translations.1.description', $course->getTranslation('description', 'en')) }}</textarea>
                                    @error('translations.1.description')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="en_content" class="form-label">{{ __('dashboard.courses.edit.content') }} ({{ __('dashboard.courses.edit.english') }})</label>
                                    <textarea class="form-control" id="en_content" name="translations[1][content]" rows="10">{{ old('translations.1.content', $course->getTranslation('content', 'en')) }}</textarea>
                                    @error('translations.1.content')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="en_final_output" class="form-label">{{ __('dashboard.courses.edit.final_output') }} ({{ __('dashboard.courses.edit.english') }})</label>
                                    <input type="text" class="form-control" id="en_final_output" name="translations[1][final_output]" 
                                           value="{{ old('translations.1.final_output', $course->getTranslation('final_output', 'en')) }}">
                                    @error('translations.1.final_output')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="en_course_goals" class="form-label">{{ __('dashboard.courses.edit.course_goals') }} ({{ __('dashboard.courses.edit.english') }})</label>
                                    <textarea class="form-control" id="en_course_goals" name="translations[1][course_goals]" rows="5">{{ old('translations.1.course_goals', implode("\n", json_decode($course->getTranslation('course_goals', 'en') ?? '[]'))) }}</textarea>
                                    <small class="form-hint">{{ __('dashboard.courses.edit.enter_one_goal_per_line') }}</small>
                                    @error('translations.1.course_goals')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="en_course_outline" class="form-label">{{ __('dashboard.courses.edit.course_outline') }} ({{ __('dashboard.courses.edit.english') }})</label>
                                    <textarea class="form-control" id="en_course_outline" name="translations[1][course_outline]" rows="5">{{ old('translations.1.course_outline', implode("\n", json_decode($course->getTranslation('course_outline', 'en') ?? '[]'))) }}</textarea>
                                    <small class="form-hint">{{ __('dashboard.courses.edit.enter_one_item_per_line') }}</small>
                                    @error('translations.1.course_outline')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Course Statistics -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.courses.edit.course_statistics') }}</h3>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="card">
                                <div class="card-body text-center">
                                    <div class="h1 mb-1">{{ $course->groups_count ?? 0 }}</div>
                                    <div class="text-muted">{{ __('dashboard.courses.edit.groups') }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card">
                                <div class="card-body text-center">
                                    <div class="h1 mb-1">{{ $course->leads_count ?? 0 }}</div>
                                    <div class="text-muted">{{ __('dashboard.courses.edit.leads') }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card">
                                <div class="card-body text-center">
                                    <div class="h1 mb-1">{{ $course->created_at->format('Y-m-d') }}</div>
                                    <div class="text-muted">{{ __('dashboard.courses.edit.created_at') }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card">
                                <div class="card-body text-center">
                                    <div class="h1 mb-1">{{ $course->updated_at->format('Y-m-d') }}</div>
                                    <div class="text-muted">{{ __('dashboard.courses.edit.updated_at') }}</div>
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
                            <i class="ti ti-device-floppy me-2"></i>{{ __('dashboard.courses.edit.update_course') }}
                        </button>
                        <a href="{{ route('dashboard.courses.show', $course->id) }}" class="btn btn-outline-primary ms-2">
                            <i class="ti ti-eye me-2"></i>{{ __('dashboard.courses.edit.view_course') }}
                        </a>
                        <a href="{{ route('dashboard.courses.index') }}" class="btn btn-secondary ms-2">
                            <i class="ti ti-x me-2"></i>{{ __('dashboard.courses.edit.cancel') }}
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
// Generate slug from title
function generateSlug() {
    const title = document.getElementById('ar_title')?.value || document.getElementById('en_title')?.value;
    if (!title) return;
    
    fetch('{{ route("dashboard.courses.generate-slug") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            title: title,
            language: 'ar'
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

// Auto-generate slug when title changes
document.getElementById('ar_title')?.addEventListener('blur', generateSlug);
document.getElementById('en_title')?.addEventListener('blur', generateSlug);

// Form validation
document.getElementById('course-form')?.addEventListener('submit', function(e) {
    const deliveryModes = document.querySelectorAll('input[name="delivery_modes[]"]:checked');
    if (deliveryModes.length === 0) {
        e.preventDefault();
        Swal.fire({
            icon: 'error',
            title: '{{ __("dashboard.courses.edit.validation_error") }}',
            text: '{{ __("dashboard.courses.edit.please_select_at_least_one_delivery_mode") }}',
        });
        return;
    }
    
    const arTitle = document.getElementById('ar_title')?.value;
    const enTitle = document.getElementById('en_title')?.value;
    
    if (!arTitle || !enTitle) {
        e.preventDefault();
        Swal.fire({
            icon: 'error',
            title: '{{ __("dashboard.courses.edit.validation_error") }}',
            text: '{{ __("dashboard.courses.edit.please_fill_title_in_both_languages") }}',
        });
        return;
    }
});
</script>
@endpush --}}

{{-- dashboard.courses.edit --}}
@extends('layouts.app')

@section('page-title', __('dashboard.courses.edit.edit_course'))
@section('page-pretitle', __('dashboard.courses.edit.courses'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.courses.show', $course->id) }}" class="btn btn-outline-primary">
        <i class="ti ti-eye me-2"></i>{{ __('dashboard.courses.edit.view_course') }}
    </a>
    <a href="{{ route('dashboard.courses.index') }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.courses.edit.back_to_courses') }}
    </a>
@endsection

@section('content')
<div class="row row-deck row-cards">
    <div class="col-12">
        <form method="POST" action="{{ route('dashboard.courses.update', $course->id) }}" id="course-form">
            @csrf
            @method('PUT')
            
            <!-- Basic Information Card -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.courses.edit.course_information') }}</h3>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="slug" class="form-label">{{ __('dashboard.courses.edit.slug') }} <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="slug" name="slug" 
                                       value="{{ old('slug', $course->slug) }}" required>
                                <button type="button" class="btn" onclick="generateSlug()">
                                    <i class="ti ti-refresh"></i>
                                </button>
                            </div>
                            @error('slug')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="default_price" class="form-label">{{ __('dashboard.courses.edit.default_price') }} <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control" id="default_price" name="default_price" 
                                       value="{{ old('default_price', $course->default_price) }}" step="0.01" min="0" required>
                            </div>
                            <small class="text-muted">{{ __('dashboard.courses.edit.default_price_hint') ?? 'This is the base price. Actual prices are set per delivery mode below.' }}</small>
                            @error('default_price')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">{{ __('dashboard.courses.edit.delivery_modes') }} <span class="text-danger">*</span></label>
                            <div class="form-selectgroup">
                                @php
                                    $selectedModes = old('delivery_modes', $course->deliveryModes->pluck('mode')->toArray());
                                @endphp
                                <label class="form-selectgroup-item flex-fill">
                                    <input type="checkbox" name="delivery_modes[]" value="online" class="form-selectgroup-input delivery-mode-checkbox" 
                                           {{ in_array('online', $selectedModes) ? 'checked' : '' }}>
                                    <span class="form-selectgroup-label">
                                        <i class="ti ti-world me-2"></i>{{ __('dashboard.courses.edit.online') }}
                                    </span>
                                </label>
                                <label class="form-selectgroup-item flex-fill">
                                    <input type="checkbox" name="delivery_modes[]" value="offline" class="form-selectgroup-input delivery-mode-checkbox" 
                                           {{ in_array('offline', $selectedModes) ? 'checked' : '' }}>
                                    <span class="form-selectgroup-label">
                                        <i class="ti ti-building me-2"></i>{{ __('dashboard.courses.edit.offline') }}
                                    </span>
                                </label>
                                <label class="form-selectgroup-item flex-fill">
                                    <input type="checkbox" name="delivery_modes[]" value="hybrid" class="form-selectgroup-input delivery-mode-checkbox" 
                                           {{ in_array('hybrid', $selectedModes) ? 'checked' : '' }}>
                                    <span class="form-selectgroup-label">
                                        <i class="ti ti-device-laptop me-2"></i>{{ __('dashboard.courses.edit.hybrid') }}
                                    </span>
                                </label>
                                {{-- <label class="form-selectgroup-item flex-fill">
                                    <input type="checkbox" name="delivery_modes[]" value="workshop" class="form-selectgroup-input delivery-mode-checkbox" 
                                           {{ in_array('workshop', $selectedModes) ? 'checked' : '' }}>
                                    <span class="form-selectgroup-label">
                                        <i class="ti ti-calendar-event me-2"></i>{{ __('dashboard.courses.edit.workshop') }}
                                    </span>
                                </label> --}}
                            </div>
                            @error('delivery_modes')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">{{ __('dashboard.courses.edit.status') }}</label>
                            <div class="form-selectgroup">
                                <label class="form-selectgroup-item flex-fill">
                                    <input type="radio" name="is_active" value="1" class="form-selectgroup-input" 
                                           {{ old('is_active', $course->is_active) == 1 ? 'checked' : '' }}>
                                    <span class="form-selectgroup-label">
                                        <i class="ti ti-check me-2"></i>{{ __('dashboard.courses.edit.active') }}
                                    </span>
                                </label>
                                <label class="form-selectgroup-item flex-fill">
                                    <input type="radio" name="is_active" value="0" class="form-selectgroup-input" 
                                           {{ old('is_active', $course->is_active) == 0 ? 'checked' : '' }}>
                                    <span class="form-selectgroup-label">
                                        <i class="ti ti-x me-2"></i>{{ __('dashboard.courses.edit.inactive') }}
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
                    <h3 class="card-title">{{ __('dashboard.courses.edit.pricing') }}</h3>
                    <small class="text-muted ms-2">{{ __('dashboard.courses.edit.pricing_hint') ?? 'Set prices for each selected delivery mode. At least one price is required.' }}</small>
                </div>
                <div class="card-body">
                    @php
                        $pricingData = [];
                        foreach($course->deliveryModes as $mode) {
                            $pricingData[$mode->mode] = $mode->price;
                        }
                    @endphp
                    <div class="row g-3" id="pricing-container">
                        <!-- Online Price -->
                        <div class="col-md-4 pricing-field" data-mode="online">
                            <label for="pricing_online" class="form-label">{{ __('dashboard.courses.edit.online_price') }} <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control" id="pricing_online" name="pricing[online]" 
                                       value="{{ old('pricing.online', $pricingData['online'] ?? '') }}" step="0.01" min="0">
                            </div>
                            @error('pricing.online')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Offline Price -->
                        <div class="col-md-4 pricing-field" data-mode="offline">
                            <label for="pricing_offline" class="form-label">{{ __('dashboard.courses.edit.offline_price') }}</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control" id="pricing_offline" name="pricing[offline]" 
                                       value="{{ old('pricing.offline', $pricingData['offline'] ?? '') }}" step="0.01" min="0">
                            </div>
                            @error('pricing.offline')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Hybrid Price -->
                        <div class="col-md-4 pricing-field" data-mode="hybrid">
                            <label for="pricing_hybrid" class="form-label">{{ __('dashboard.courses.edit.hybrid_price') }}</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control" id="pricing_hybrid" name="pricing[hybrid]" 
                                       value="{{ old('pricing.hybrid', $pricingData['hybrid'] ?? '') }}" step="0.01" min="0">
                            </div>
                            @error('pricing.hybrid')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Workshop Price -->
                        {{-- <div class="col-md-4 pricing-field" data-mode="workshop">
                            <label for="pricing_workshop" class="form-label">{{ __('dashboard.courses.edit.workshop_price') }}</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control" id="pricing_workshop" name="pricing[workshop]" 
                                       value="{{ old('pricing.workshop', $pricingData['workshop'] ?? '') }}" step="0.01" min="0">
                            </div>
                            @error('pricing.workshop')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div> --}}
                    </div>
                    <div id="pricing-warning" class="alert alert-warning mt-3 d-none">
                        <i class="ti ti-alert-triangle me-2"></i>{{ __('dashboard.courses.edit.please_enter_at_least_one_price') ?? 'Please enter at least one price for a selected delivery mode.' }}
                    </div>
                </div>
            </div>

            <!-- Promotional Discounts Card -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.courses.edit.promotional_discounts') ?? 'Promotional Discounts' }}</h3>
                    <small class="text-muted ms-2">{{ __('dashboard.courses.edit.discounts_hint') ?? 'Optional promotional campaigns. These are separate from built-in delivery mode discounts.' }}</small>
                </div>
                <div class="card-body">
                    <div id="discounts-container">
                        @php
                            $discounts = old('discounts', $course->discounts->map(function($d) {
                                return [
                                    'type' => $d->type,
                                    'value' => $d->value,
                                    'reason' => $d->reason,
                                    'valid_from' => $d->valid_from ? $d->valid_from->format('Y-m-d\TH:i') : '',
                                    'valid_to' => $d->valid_to ? $d->valid_to->format('Y-m-d\TH:i') : '',
                                ];
                            })->toArray());
                        @endphp
                        
                        @foreach($discounts as $index => $discount)
                            <div class="discount-item border rounded p-3 mb-3">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label">{{ __('dashboard.courses.edit.discount_type') ?? 'Type' }}</label>
                                        <select name="discounts[{{ $index }}][type]" class="form-select">
                                            <option value="percentage" {{ ($discount['type'] ?? '') == 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                                            <option value="fixed" {{ ($discount['type'] ?? '') == 'fixed' ? 'selected' : '' }}>Fixed Amount ($)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">{{ __('dashboard.courses.edit.discount_value') ?? 'Value' }}</label>
                                        <input type="number" name="discounts[{{ $index }}][value]" class="form-control" value="{{ $discount['value'] ?? '' }}" step="0.01" min="0">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('dashboard.courses.edit.discount_reason') ?? 'Reason' }}</label>
                                        <input type="text" name="discounts[{{ $index }}][reason]" class="form-control" value="{{ $discount['reason'] ?? '' }}" placeholder="e.g., Summer Campaign">
                                    </div>
                                    <div class="col-md-5">
                                        <label class="form-label">{{ __('dashboard.courses.edit.valid_from') ?? 'Valid From' }}</label>
                                        <input type="datetime-local" name="discounts[{{ $index }}][valid_from]" class="form-control" value="{{ $discount['valid_from'] ?? '' }}">
                                    </div>
                                    <div class="col-md-5">
                                        <label class="form-label">{{ __('dashboard.courses.edit.valid_to') ?? 'Valid To' }}</label>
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
                        <i class="ti ti-plus me-1"></i>{{ __('dashboard.courses.edit.add_discount') ?? 'Add Discount' }}
                    </button>
                </div>
            </div>

            <!-- Additional Course Information Card -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.courses.edit.course_details') ?? 'Course Details' }}</h3>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <!-- Lectures Count -->
                        <div class="col-md-6">
                            <label for="lectures_count" class="form-label">{{ __('dashboard.courses.edit.lectures_count') ?? 'Lectures Count' }}</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="lectures_count" name="lectures_count" 
                                       value="{{ old('lectures_count', $course->lectures_count) }}" min="1" step="1">
                                <span class="input-group-text">{{ __('dashboard.courses.edit.lectures') ?? 'lectures' }}</span>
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
                    <h3 class="card-title">{{ __('dashboard.courses.edit.course_details_translatable') ?? 'Course Details (Translatable)' }}</h3>
                    <ul class="nav nav-tabs card-header-tabs" data-bs-toggle="tabs">
                        <li class="nav-item">
                            <a href="#details-arabic-tab" class="nav-link active" data-bs-toggle="tab">
                                <i class="ti ti-language me-2"></i>{{ __('dashboard.courses.edit.arabic') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#details-english-tab" class="nav-link" data-bs-toggle="tab">
                                <i class="ti ti-language me-2"></i>{{ __('dashboard.courses.edit.english') }}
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
                                    <label for="ar_duration" class="form-label">{{ __('dashboard.courses.edit.duration') ?? 'Duration' }} ({{ __('dashboard.courses.edit.arabic') }})</label>
                                    <input type="text" class="form-control" id="ar_duration" name="translations[0][duration]" 
                                           value="{{ old('translations.0.duration', $course->getTranslation('duration', 'ar')) }}" placeholder="مثال: 3 أشهر - 45 ساعة">
                                    @error('translations.0.duration')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="ar_prerequisites" class="form-label">{{ __('dashboard.courses.edit.prerequisites') ?? 'Prerequisites' }} ({{ __('dashboard.courses.edit.arabic') }})</label>
                                    <textarea class="form-control" id="ar_prerequisites" name="translations[0][prerequisites]" rows="3">{{ old('translations.0.prerequisites', $course->getTranslation('prerequisites', 'ar')) }}</textarea>
                                    @error('translations.0.prerequisites')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="ar_target_audience" class="form-label">{{ __('dashboard.courses.edit.target_audience') ?? 'Target Audience' }} ({{ __('dashboard.courses.edit.arabic') }})</label>
                                    <textarea class="form-control" id="ar_target_audience" name="translations[0][target_audience]" rows="3">{{ old('translations.0.target_audience', $course->getTranslation('target_audience', 'ar')) }}</textarea>
                                    @error('translations.0.target_audience')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="ar_certificate" class="form-label">{{ __('dashboard.courses.edit.certificate') ?? 'Certificate' }} ({{ __('dashboard.courses.edit.arabic') }})</label>
                                    <textarea class="form-control" id="ar_certificate" name="translations[0][certificate]" rows="3">{{ old('translations.0.certificate', $course->getTranslation('certificate', 'ar')) }}</textarea>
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
                                    <label for="en_duration" class="form-label">{{ __('dashboard.courses.edit.duration') ?? 'Duration' }} ({{ __('dashboard.courses.edit.english') }})</label>
                                    <input type="text" class="form-control" id="en_duration" name="translations[1][duration]" 
                                           value="{{ old('translations.1.duration', $course->getTranslation('duration', 'en')) }}" placeholder="e.g., 3 months - 45 hours">
                                    @error('translations.1.duration')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="en_prerequisites" class="form-label">{{ __('dashboard.courses.edit.prerequisites') ?? 'Prerequisites' }} ({{ __('dashboard.courses.edit.english') }})</label>
                                    <textarea class="form-control" id="en_prerequisites" name="translations[1][prerequisites]" rows="3">{{ old('translations.1.prerequisites', $course->getTranslation('prerequisites', 'en')) }}</textarea>
                                    @error('translations.1.prerequisites')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="en_target_audience" class="form-label">{{ __('dashboard.courses.edit.target_audience') ?? 'Target Audience' }} ({{ __('dashboard.courses.edit.english') }})</label>
                                    <textarea class="form-control" id="en_target_audience" name="translations[1][target_audience]" rows="3">{{ old('translations.1.target_audience', $course->getTranslation('target_audience', 'en')) }}</textarea>
                                    @error('translations.1.target_audience')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="en_certificate" class="form-label">{{ __('dashboard.courses.edit.certificate') ?? 'Certificate' }} ({{ __('dashboard.courses.edit.english') }})</label>
                                    <textarea class="form-control" id="en_certificate" name="translations[1][certificate]" rows="3">{{ old('translations.1.certificate', $course->getTranslation('certificate', 'en')) }}</textarea>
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
                    <h3 class="card-title">{{ __('dashboard.courses.edit.course_content') }}</h3>
                    <ul class="nav nav-tabs card-header-tabs" data-bs-toggle="tabs">
                        <li class="nav-item">
                            <a href="#arabic-tab" class="nav-link active" data-bs-toggle="tab">
                                <i class="ti ti-language me-2"></i>{{ __('dashboard.courses.edit.arabic') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#english-tab" class="nav-link" data-bs-toggle="tab">
                                <i class="ti ti-language me-2"></i>{{ __('dashboard.courses.edit.english') }}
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
                                    <label for="ar_title" class="form-label">{{ __('dashboard.courses.edit.title') }} ({{ __('dashboard.courses.edit.arabic') }}) <span class="text-danger">*</span></label>
                                    <input type="hidden" name="translations[0][language]" value="ar">
                                    <input type="text" class="form-control" id="ar_title" name="translations[0][title]" 
                                           value="{{ old('translations.0.title', $course->getTranslation('title', 'ar')) }}" required>
                                    @error('translations.0.title')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="ar_short_description" class="form-label">{{ __('dashboard.courses.edit.short_description') }} ({{ __('dashboard.courses.edit.arabic') }})</label>
                                    <textarea class="form-control" id="ar_short_description" name="translations[0][short_description]" rows="2">{{ old('translations.0.short_description', $course->getTranslation('short_description', 'ar')) }}</textarea>
                                    @error('translations.0.short_description')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="ar_description" class="form-label">{{ __('dashboard.courses.edit.description') }} ({{ __('dashboard.courses.edit.arabic') }})</label>
                                    <textarea class="form-control" id="ar_description" name="translations[0][description]" rows="3">{{ old('translations.0.description', $course->getTranslation('description', 'ar')) }}</textarea>
                                    @error('translations.0.description')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="ar_content" class="form-label">{{ __('dashboard.courses.edit.content') }} ({{ __('dashboard.courses.edit.arabic') }})</label>
                                    <textarea class="form-control" id="ar_content" name="translations[0][content]" rows="10">{{ old('translations.0.content', $course->getTranslation('content', 'ar')) }}</textarea>
                                    @error('translations.0.content')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="ar_final_output" class="form-label">{{ __('dashboard.courses.edit.final_output') }} ({{ __('dashboard.courses.edit.arabic') }})</label>
                                    <input type="text" class="form-control" id="ar_final_output" name="translations[0][final_output]" 
                                           value="{{ old('translations.0.final_output', $course->getTranslation('final_output', 'ar')) }}">
                                    @error('translations.0.final_output')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="ar_course_goals" class="form-label">{{ __('dashboard.courses.edit.course_goals') }} ({{ __('dashboard.courses.edit.arabic') }})</label>
                                    <textarea class="form-control" id="ar_course_goals" name="translations[0][course_goals]" rows="5">{{ old('translations.0.course_goals', implode("\n", json_decode($course->getTranslation('course_goals', 'ar') ?? '[]'))) }}</textarea>
                                    <small class="form-hint">{{ __('dashboard.courses.edit.enter_one_goal_per_line') }}</small>
                                    @error('translations.0.course_goals')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="ar_course_outline" class="form-label">{{ __('dashboard.courses.edit.course_outline') }} ({{ __('dashboard.courses.edit.arabic') }})</label>
                                    <textarea class="form-control" id="ar_course_outline" name="translations[0][course_outline]" rows="5">{{ old('translations.0.course_outline', implode("\n", json_decode($course->getTranslation('course_outline', 'ar') ?? '[]'))) }}</textarea>
                                    <small class="form-hint">{{ __('dashboard.courses.edit.enter_one_item_per_line') }}</small>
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
                                    <label for="en_title" class="form-label">{{ __('dashboard.courses.edit.title') }} ({{ __('dashboard.courses.edit.english') }}) <span class="text-danger">*</span></label>
                                    <input type="hidden" name="translations[1][language]" value="en">
                                    <input type="text" class="form-control" id="en_title" name="translations[1][title]" 
                                           value="{{ old('translations.1.title', $course->getTranslation('title', 'en')) }}" required>
                                    @error('translations.1.title')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="en_short_description" class="form-label">{{ __('dashboard.courses.edit.short_description') }} ({{ __('dashboard.courses.edit.english') }})</label>
                                    <textarea class="form-control" id="en_short_description" name="translations[1][short_description]" rows="2">{{ old('translations.1.short_description', $course->getTranslation('short_description', 'en')) }}</textarea>
                                    @error('translations.1.short_description')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="en_description" class="form-label">{{ __('dashboard.courses.edit.description') }} ({{ __('dashboard.courses.edit.english') }})</label>
                                    <textarea class="form-control" id="en_description" name="translations[1][description]" rows="3">{{ old('translations.1.description', $course->getTranslation('description', 'en')) }}</textarea>
                                    @error('translations.1.description')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="en_content" class="form-label">{{ __('dashboard.courses.edit.content') }} ({{ __('dashboard.courses.edit.english') }})</label>
                                    <textarea class="form-control" id="en_content" name="translations[1][content]" rows="10">{{ old('translations.1.content', $course->getTranslation('content', 'en')) }}</textarea>
                                    @error('translations.1.content')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="en_final_output" class="form-label">{{ __('dashboard.courses.edit.final_output') }} ({{ __('dashboard.courses.edit.english') }})</label>
                                    <input type="text" class="form-control" id="en_final_output" name="translations[1][final_output]" 
                                           value="{{ old('translations.1.final_output', $course->getTranslation('final_output', 'en')) }}">
                                    @error('translations.1.final_output')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="en_course_goals" class="form-label">{{ __('dashboard.courses.edit.course_goals') }} ({{ __('dashboard.courses.edit.english') }})</label>
                                    <textarea class="form-control" id="en_course_goals" name="translations[1][course_goals]" rows="5">{{ old('translations.1.course_goals', implode("\n", json_decode($course->getTranslation('course_goals', 'en') ?? '[]'))) }}</textarea>
                                    <small class="form-hint">{{ __('dashboard.courses.edit.enter_one_goal_per_line') }}</small>
                                    @error('translations.1.course_goals')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="en_course_outline" class="form-label">{{ __('dashboard.courses.edit.course_outline') }} ({{ __('dashboard.courses.edit.english') }})</label>
                                    <textarea class="form-control" id="en_course_outline" name="translations[1][course_outline]" rows="5">{{ old('translations.1.course_outline', implode("\n", json_decode($course->getTranslation('course_outline', 'en') ?? '[]'))) }}</textarea>
                                    <small class="form-hint">{{ __('dashboard.courses.edit.enter_one_item_per_line') }}</small>
                                    @error('translations.1.course_outline')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Course Statistics -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.courses.edit.course_statistics') }}</h3>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="card">
                                <div class="card-body text-center">
                                    <div class="h1 mb-1">{{ $course->groups_count ?? 0 }}</div>
                                    <div class="text-muted">{{ __('dashboard.courses.edit.groups') }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card">
                                <div class="card-body text-center">
                                    <div class="h1 mb-1">{{ $course->leads_count ?? 0 }}</div>
                                    <div class="text-muted">{{ __('dashboard.courses.edit.leads') }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card">
                                <div class="card-body text-center">
                                    <div class="h1 mb-1">{{ $course->created_at->format('Y-m-d') }}</div>
                                    <div class="text-muted">{{ __('dashboard.courses.edit.created_at') }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card">
                                <div class="card-body text-center">
                                    <div class="h1 mb-1">{{ $course->updated_at->format('Y-m-d') }}</div>
                                    <div class="text-muted">{{ __('dashboard.courses.edit.updated_at') }}</div>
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
                            <i class="ti ti-device-floppy me-2"></i>{{ __('dashboard.courses.edit.update_course') }}
                        </button>
                        <a href="{{ route('dashboard.courses.show', $course->id) }}" class="btn btn-outline-primary ms-2">
                            <i class="ti ti-eye me-2"></i>{{ __('dashboard.courses.edit.view_course') }}
                        </a>
                        <a href="{{ route('dashboard.courses.index') }}" class="btn btn-secondary ms-2">
                            <i class="ti ti-x me-2"></i>{{ __('dashboard.courses.edit.cancel') }}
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
let discountIndex = {{ count($discounts) }};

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
            if (mode === 'online') {
                input.required = true;
            }
        } else {
            field.style.display = 'none';
            input.required = false;
            input.value = ''; // Clear value when hidden
        }
    });
    
    // Update warning visibility
    const hasAnyPrice = selectedModes.some(mode => {
        const input = document.getElementById('pricing_' + mode);
        return input && parseFloat(input.value) > 0;
    });
    
    document.getElementById('pricing-warning').classList.toggle('d-none', hasAnyPrice || selectedModes.length === 0);
}

// Initialize on load
document.addEventListener('DOMContentLoaded', syncPricingFields);

// Listen for checkbox changes
document.querySelectorAll('.delivery-mode-checkbox').forEach(cb => {
    cb.addEventListener('change', syncPricingFields);
});

// ═══════════════════════════════════════════════════════════
// Slug Generation
// ═══════════════════════════════════════════════════════════
function generateSlug() {
    const title = document.getElementById('ar_title')?.value || document.getElementById('en_title')?.value;
    if (!title) return;
    
    fetch('{{ route("dashboard.courses.generate-slug") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            title: title,
            language: 'ar'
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

// Auto-generate slug when title changes
document.getElementById('ar_title')?.addEventListener('blur', generateSlug);
document.getElementById('en_title')?.addEventListener('blur', generateSlug);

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
                <label class="form-label">{{ __('dashboard.courses.edit.discount_type') ?? 'Type' }}</label>
                <select name="discounts[${discountIndex}][type]" class="form-select">
                    <option value="percentage">Percentage (%)</option>
                    <option value="fixed">Fixed Amount ($)</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">{{ __('dashboard.courses.edit.discount_value') ?? 'Value' }}</label>
                <input type="number" name="discounts[${discountIndex}][value]" class="form-control" step="0.01" min="0">
            </div>
            <div class="col-md-6">
                <label class="form-label">{{ __('dashboard.courses.edit.discount_reason') ?? 'Reason' }}</label>
                <input type="text" name="discounts[${discountIndex}][reason]" class="form-control" placeholder="e.g., Summer Campaign">
            </div>
            <div class="col-md-5">
                <label class="form-label">{{ __('dashboard.courses.edit.valid_from') ?? 'Valid From' }}</label>
                <input type="datetime-local" name="discounts[${discountIndex}][valid_from]" class="form-control">
            </div>
            <div class="col-md-5">
                <label class="form-label">{{ __('dashboard.courses.edit.valid_to') ?? 'Valid To' }}</label>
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
// Form Validation
// ═══════════════════════════════════════════════════════════
document.getElementById('course-form')?.addEventListener('submit', function(e) {
    const selectedModes = Array.from(document.querySelectorAll('.delivery-mode-checkbox:checked'));
    
    if (selectedModes.length === 0) {
        e.preventDefault();
        Swal.fire({
            icon: 'error',
            title: '{{ __("dashboard.courses.edit.validation_error") }}',
            text: '{{ __("dashboard.courses.edit.please_select_at_least_one_delivery_mode") }}',
        });
        return;
    }
    
    // Check at least one price is entered
    const hasAnyPrice = selectedModes.some(cb => {
        const input = document.getElementById('pricing_' + cb.value);
        return input && parseFloat(input.value) > 0;
    });
    
    if (!hasAnyPrice) {
        e.preventDefault();
        Swal.fire({
            icon: 'error',
            title: '{{ __("dashboard.courses.edit.validation_error") }}',
            text: '{{ __("dashboard.courses.edit.please_enter_at_least_one_price") ?? "Please enter at least one price." }}',
        });
        return;
    }
    
    const arTitle = document.getElementById('ar_title')?.value;
    const enTitle = document.getElementById('en_title')?.value;
    
    if (!arTitle || !enTitle) {
        e.preventDefault();
        Swal.fire({
            icon: 'error',
            title: '{{ __("dashboard.courses.edit.validation_error") }}',
            text: '{{ __("dashboard.courses.edit.please_fill_title_in_both_languages") }}',
        });
        return;
    }
});
</script>
@endpush