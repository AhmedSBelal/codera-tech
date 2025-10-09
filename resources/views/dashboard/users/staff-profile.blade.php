{{-- resources/views/dashboard/users/staff-profile.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.users.staff_profile.page_title'))
@section('page-pretitle', __('dashboard.users.staff_profile.page_pretitle'))
@section('page-header', true)

@push('css')
<style>
    .avatar-upload {
        position: relative;
        display: inline-block;
    }

    .avatar-upload .avatar-upload-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s;
        border-radius: 50%;
        cursor: pointer;
    }

    .avatar-upload:hover .avatar-upload-overlay {
        opacity: 1;
    }

    .language-tabs .nav-link {
        border: 1px solid #dee2e6;
        border-bottom: none;
        border-radius: 0.375rem 0.375rem 0 0;
        margin-right: 2px;
    }

    .language-tabs .nav-link.active {
        background-color: #f8f9fa;
        border-bottom: 1px solid #f8f9fa;
        margin-bottom: -1px;
    }

    .language-tab-content {
        border: 1px solid #dee2e6;
        border-radius: 0 0.375rem 0.375rem 0.375rem;
        background-color: #f8f9fa;
        padding: 1.5rem;
    }

    .skill-tag {
        display: inline-block;
        padding: 0.25rem 0.5rem;
        margin: 0.125rem;
        background-color: #e9ecef;
        border-radius: 0.25rem;
        font-size: 0.875rem;
    }

    .skill-tag .remove-skill {
        margin-left: 0.25rem;
        cursor: pointer;
        color: #dc3545;
    }

    [dir="rtl"] .language-tabs .nav-link {
        margin-right: 0;
        margin-left: 2px;
    }

    [dir="rtl"] .skill-tag .remove-skill {
        margin-left: 0;
        margin-right: 0.25rem;
    }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-md-3">
        <!-- User Info Card -->
        <div class="card">
            <div class="card-body">
                <div class="d-flex flex-column align-items-center text-center p-3">
                    <div class="avatar-upload mb-3">
                        @if($user->avatar)
                            <img src="{{ Storage::url($user->avatar) }}" alt="{{ $user->name }}" class="avatar avatar-xl">
                        @else
                            <span class="avatar avatar-xl">{{ substr($user->name, 0, 2) }}</span>
                        @endif
                    </div>
                    <h5 class="mb-1">{{ $user->name }}</h5>
                    <p class="text-secondary mb-3">{{ $user->email }}</p>
                    @if($user->roles->count() > 0)
                        <div class="d-flex flex-wrap gap-1 justify-content-center">
                            @foreach($user->roles as $role)
                                <span class="badge bg-primary">{{ $role->label ?? $role->name }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
                
                <div class="list-group list-group-transparent mt-3">
                    <a href="{{ route('dashboard.users.show', $user) }}" class="list-group-item list-group-item-action">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 4l0 16"/>
                            <path d="M4 4l16 0"/>
                        </svg>
                        {{ __('dashboard.users.staff_profile.back_to_user') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-9">
        <form id="staff-profile-form" method="POST" action="{{ route('dashboard.users.staff-profile.update', $user) }}">
            @csrf
            @method('PUT')
            
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.users.staff_profile.title', ['name' => $user->name]) }}</h3>
                    <div class="card-actions">
                        <button type="submit" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M5 12l5 5l10 -10"/>
                            </svg>
                            {{ __('dashboard.users.staff_profile.save') }}
                        </button>
                    </div>
                </div>
                
                <div class="card-body">
                    <!-- Professional Information -->
                    <div class="mb-4">
                        <h4 class="card-title">{{ __('dashboard.users.staff_profile.professional_info') }}</h4>
                        
                        <!-- Language Tabs for Translatable Fields -->
                        <div class="language-tabs">
                            <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-bs-toggle="tab" data-bs-target="#arabic-content" role="tab">
                                        {{ __('dashboard.users.staff_profile.arabic') }}
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" data-bs-target="#english-content" role="tab">
                                        {{ __('dashboard.users.staff_profile.english') }}
                                    </a>
                                </li>
                            </ul>
                            
                            <div class="tab-content">
                                <!-- Arabic Content -->
                                <div class="tab-pane fade show active" id="arabic-content" role="tabpanel">
                                    <div class="language-tab-content">
                                        <div class="mb-3">
                                            <label class="form-label">{{ __('dashboard.users.staff_profile.job_title_ar') }} *</label>
                                            <input type="text" class="form-control" name="job_title_ar" 
                                                   value="{{ $profile->getTranslation('job_title', 'ar') }}" required>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">{{ __('dashboard.users.staff_profile.bio_ar') }} *</label>
                                            <textarea class="form-control" name="bio_ar" rows="4" required>{{ $profile->getTranslation('bio', 'ar') }}</textarea>
                                            <div class="form-text">{{ __('dashboard.users.staff_profile.bio_help') }}</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- English Content -->
                                <div class="tab-pane fade" id="english-content" role="tabpanel">
                                    <div class="language-tab-content">
                                        <div class="mb-3">
                                            <label class="form-label">{{ __('dashboard.users.staff_profile.job_title_en') }}</label>
                                            <input type="text" class="form-control" name="job_title_en" 
                                                   value="{{ $profile->getTranslation('job_title', 'en') }}">
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">{{ __('dashboard.users.staff_profile.bio_en') }}</label>
                                            <textarea class="form-control" name="bio_en" rows="4">{{ $profile->getTranslation('bio', 'en') }}</textarea>
                                            <div class="form-text">{{ __('dashboard.users.staff_profile.bio_help') }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Skills Section -->
                    <div class="mb-4">
                        <h4 class="card-title">{{ __('dashboard.users.staff_profile.skills') }}</h4>
                        <div class="mb-3">
                            <label class="form-label">{{ __('dashboard.users.staff_profile.add_skills') }}</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="skill-input" 
                                       placeholder="{{ __('dashboard.users.staff_profile.skill_placeholder') }}">
                                <button type="button" class="btn btn-outline-secondary" id="add-skill-btn">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 5l0 14"/>
                                        <path d="M5 12l14 0"/>
                                    </svg>
                                    {{ __('dashboard.users.staff_profile.add') }}
                                </button>
                            </div>
                            <div class="form-text">{{ __('dashboard.users.staff_profile.skills_help') }}</div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">{{ __('dashboard.users.staff_profile.current_skills') }}</label>
                            <div id="skills-container" class="border rounded p-3 bg-light">
                                @if($profile->skills && count($profile->skills) > 0)
                                    @foreach($profile->skills as $skill)
                                        <span class="skill-tag">
                                            {{ $skill }}
                                            <span class="remove-skill" data-skill="{{ $skill }}">×</span>
                                        </span>
                                    @endforeach
                                @else
                                    <span class="text-muted">{{ __('dashboard.users.staff_profile.no_skills') }}</span>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Hidden field to store skills as JSON -->
                        <input type="hidden" name="skills" id="skills-hidden" value="{{ $profile->skills ? json_encode($profile->skills) : '[]' }}">
                    </div>
                    
                    <!-- Employment Information -->
                    <div class="mb-4">
                        <h4 class="card-title">{{ __('dashboard.users.staff_profile.employment_info') }}</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">{{ __('dashboard.users.staff_profile.hire_date') }}</label>
                                    <input type="date" class="form-control" name="hire_date" 
                                           value="{{ $profile->hire_date?->format('Y-m-d') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">{{ __('dashboard.users.staff_profile.salary_notes') }}</label>
                                    <textarea class="form-control" name="salary_notes" rows="3">{{ $profile->salary_notes }}</textarea>
                                    <div class="form-text">{{ __('dashboard.users.staff_profile.salary_help') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Publication Settings -->
                    <div class="mb-4">
                        <h4 class="card-title">{{ __('dashboard.users.staff_profile.publication_settings') }}</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="is_public" value="1" 
                                               {{ $profile->is_public ? 'checked' : '' }}>
                                        <label class="form-check-label">
                                            {{ __('dashboard.users.staff_profile.make_public') }}
                                        </label>
                                    </div>
                                    <div class="form-text">{{ __('dashboard.users.staff_profile.public_help') }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">{{ __('dashboard.users.staff_profile.public_order') }}</label>
                                    <input type="number" class="form-control" name="public_order" 
                                           value="{{ $profile->public_order ?? 0 }}" min="0">
                                    <div class="form-text">{{ __('dashboard.users.staff_profile.order_help') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const skillInput = document.getElementById('skill-input');
    const addSkillBtn = document.getElementById('add-skill-btn');
    const skillsContainer = document.getElementById('skills-container');
    const skillsHidden = document.getElementById('skills-hidden');
    
    let skills = JSON.parse(skillsHidden.value || '[]');
    
    // Add skill function
    function addSkill() {
        const skill = skillInput.value.trim();
        if (skill && !skills.includes(skill)) {
            skills.push(skill);
            updateSkillsDisplay();
            skillInput.value = '';
            skillInput.focus();
        }
    }
    
    // Remove skill function
    function removeSkill(skillToRemove) {
        skills = skills.filter(skill => skill !== skillToRemove);
        updateSkillsDisplay();
    }
    
    // Update skills display
    function updateSkillsDisplay() {
        if (skills.length === 0) {
            skillsContainer.innerHTML = '<span class="text-muted">{{ __("dashboard.users.staff_profile.no_skills") }}</span>';
        } else {
            skillsContainer.innerHTML = skills.map(skill => 
                `<span class="skill-tag">
                    ${skill}
                    <span class="remove-skill" data-skill="${skill}">×</span>
                </span>`
            ).join('');
            
            // Add event listeners to remove buttons
            document.querySelectorAll('.remove-skill').forEach(btn => {
                btn.addEventListener('click', function() {
                    removeSkill(this.dataset.skill);
                });
            });
        }
        
        // Update hidden field
        skillsHidden.value = JSON.stringify(skills);
    }
    
    // Event listeners
    addSkillBtn.addEventListener('click', addSkill);
    skillInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            addSkill();
        }
    });
    
    // Form submission
    document.getElementById('staff-profile-form').addEventListener('submit', function(e) {
        // Ensure skills are properly set
        skillsHidden.value = JSON.stringify(skills);
    });
});
</script>
@endpush