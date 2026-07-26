<!-- resources/views/dashboard/users/staff-profile.blade.php -->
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
    border: 1px solid var(--tblr-border-color);
    border-bottom: none;
    border-radius: 0.375rem 0.375rem 0 0;
    margin-right: 2px;
    color: var(--tblr-body-color);
}

.language-tabs .nav-link.active {
    background-color: var(--tblr-bg-surface-secondary);
    border-bottom: 1px solid var(--tblr-bg-surface-secondary);
    margin-bottom: -1px;
    color: var(--tblr-body-color);
}

.language-tab-content {
    border: 1px solid var(--tblr-border-color);
    border-radius: 0 0.375rem 0.375rem 0.375rem;
    background-color: var(--tblr-bg-surface-secondary);
    padding: 1.5rem;
}

    /* ✅ Skills Section - ألوان محسّنة */
    .skill-tag {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.375rem 0.75rem;
        margin: 0.25rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        font-weight: 500;
        box-shadow: 0 2px 4px rgba(102, 126, 234, 0.2);
        transition: all 0.2s ease;
    }

    .skill-tag:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(102, 126, 234, 0.3);
    }

    .skill-tag .remove-skill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 18px;
        height: 18px;
        margin-left: 0.25rem;
        cursor: pointer;
        color: rgba(255, 255, 255, 0.9);
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        font-size: 0.75rem;
        font-weight: bold;
        transition: all 0.2s ease;
    }

    .skill-tag .remove-skill:hover {
        background: rgba(255, 255, 255, 0.3);
        color: white;
    }

    #skills-container {
        min-height: 60px;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        border: 2px dashed #b0b8c4;
        transition: all 0.3s ease;
    }

    #skills-container:hover {
        border-color: #667eea;
        background: linear-gradient(135deg, #f8f9ff 0%, #e8ecf5 100%);
    }

    #skills-container .text-muted {
        color: #8b95a5;
        font-style: italic;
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
                            <span class="avatar avatar-xl bg-primary-lt text-primary">{{ substr($user->name, 0, 2) }}</span>
                        @endif
                    </div>
                    <h5 class="mb-1">{{ $user->name }}</h5>
                    <p class="text-secondary mb-3">{{ $user->email }}</p>
                    @if($user->roles->count() > 0)
                        <div class="d-flex flex-wrap gap-1 justify-content-center">
                            @foreach($user->roles as $role)
                                <span class="badge bg-primary-lt text-primary">{{ $role->label ?? $role->name }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
                
                <div class="list-group list-group-transparent mt-3">
                    <a href="{{ route('dashboard.users.show', $user) }}" class="list-group-item list-group-item-action">
                        <x-icon name="arrow-left" class="icon me-2" />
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
                            <x-icon name="check" class="icon me-2" />
                            {{ __('dashboard.users.staff_profile.save') }}
                        </button>
                    </div>
                </div>
                
                <div class="card-body">
                    <!-- Professional Information -->
                    <div class="mb-4">
                        <h4 class="card-title">
                            <x-icon name="briefcase" class="icon me-2" />
                            {{ __('dashboard.users.staff_profile.professional_info') }}
                        </h4>
                        
                        <!-- Language Tabs for Translatable Fields -->
                        <div class="language-tabs">
                            <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-bs-toggle="tab" data-bs-target="#arabic-content" role="tab">
                                        <x-icon name="world" class="icon icon-sm me-1" />
                                        {{ __('dashboard.users.staff_profile.arabic') }}
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" data-bs-target="#english-content" role="tab">
                                        <x-icon name="world" class="icon icon-sm me-1" />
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
                        <h4 class="card-title">
                            <x-icon name="star" class="icon me-2" />
                            {{ __('dashboard.users.staff_profile.skills') }}
                        </h4>
                        <div class="mb-3">
                            <label class="form-label">{{ __('dashboard.users.staff_profile.add_skills') }}</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="skill-input" 
                                       placeholder="{{ __('dashboard.users.staff_profile.skill_placeholder') }}">
                                <button type="button" class="btn btn-outline-primary" id="add-skill-btn">
                                    <x-icon name="plus" class="icon" />
                                    {{ __('dashboard.users.staff_profile.add') }}
                                </button>
                            </div>
                            <div class="form-text">{{ __('dashboard.users.staff_profile.skills_help') }}</div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">{{ __('dashboard.users.staff_profile.current_skills') }}</label>
                            <div id="skills-container" class="border rounded p-3">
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
                        <h4 class="card-title">
                            <x-icon name="briefcase" class="icon me-2" />
                            {{ __('dashboard.users.staff_profile.employment_info') }}
                        </h4>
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
                        <h4 class="card-title">
                            <x-icon name="settings" class="icon me-2" />
                            {{ __('dashboard.users.staff_profile.publication_settings') }}
                        </h4>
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