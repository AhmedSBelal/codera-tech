{{-- dashbaord.students.create --}}
@extends('layouts.app')

@section('page-title', __('dashboard.students.create.page_title'))
@section('page-pretitle', __('dashboard.students.create.page_pretitle'))

@section('page-actions')
  <a href="{{ route('dashboard.students.index') }}" class="btn btn-outline-secondary">
    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
      stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
      <path stroke="none" d="M0 0h24v24H0z" fill="none" />
      <path d="M5 12l14 0" />
      <path d="M5 12l6 6" />
      <path d="M5 12l6 -6" />
    </svg>
    {{ __('dashboard.students.create.back_to_list') }}
  </a>
@endsection

@section('page-header')
@endsection

@section('content')
  <form action="{{ route('dashboard.students.store') }}" method="POST">
    @csrf
    <div class="row row-cards">
      <!-- Basic Information -->
      <div class="col-lg-8">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">{{ __('dashboard.students.create.basic_information') }}</h3>
          </div>
          <div class="card-body">
            <div class="row g-3">
              <div class="col-md-12">
                <label class="form-label required">{{ __('dashboard.students.create.full_name') }}</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                  value="{{ old('name') }}" placeholder="{{ __('dashboard.students.create.enter_student_name') }}" required>
                @error('name')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <label class="form-label required">{{ __('dashboard.students.create.email') }}</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                  value="{{ old('email') }}" placeholder="{{ __('dashboard.students.create.student_email_placeholder') }}" required>
                @error('email')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <label class="form-label">{{ __('dashboard.students.create.phone') }}</label>
                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                  value="{{ old('phone') }}" placeholder="{{ __('dashboard.students.create.enter_phone_number') }}">
                @error('phone')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>
        </div>

        <!-- Profile Information -->
        <div class="card mt-3">
          <div class="card-header">
            <h3 class="card-title">{{ __('dashboard.students.create.profile_information') }}</h3>
          </div>
          <div class="card-body">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">{{ __('dashboard.students.create.guardian_phone') }}</label>
                <input type="text" name="guardian_phone"
                  class="form-control @error('guardian_phone') is-invalid @enderror" value="{{ old('guardian_phone') }}"
                  placeholder="{{ __('dashboard.students.create.enter_guardian_phone') }}">
                @error('guardian_phone')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <label class="form-label">{{ __('dashboard.students.create.education_level') }}</label>
                <select name="education_level" class="form-select @error('education_level') is-invalid @enderror">
                  <option value="">{{ __('dashboard.students.create.select_level') }}</option>
                  <option value="Elementary" {{ old('education_level') == 'Elementary' ? 'selected' : '' }}>
                    {{ __('dashboard.students.create.elementary') }}</option>
                  <option value="Middle School" {{ old('education_level') == 'Middle School' ? 'selected' : '' }}>
                    {{ __('dashboard.students.create.middle_school') }}</option>
                  <option value="High School" {{ old('education_level') == 'High School' ? 'selected' : '' }}>
                    {{ __('dashboard.students.create.high_school') }}</option>
                  <option value="University" {{ old('education_level') == 'University' ? 'selected' : '' }}>
                    {{ __('dashboard.students.create.university') }}</option>
                  <option value="Graduate" {{ old('education_level') == 'Graduate' ? 'selected' : '' }}>
                    {{ __('dashboard.students.create.graduate') }}</option>
                </select>
                @error('education_level')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <label class="form-label">{{ __('dashboard.students.create.age') }}</label>
                <input type="number" name="age" class="form-control @error('age') is-invalid @enderror"
                  value="{{ old('age') }}" placeholder="{{ __('dashboard.students.create.enter_age') }}" min="1" max="150">
                @error('age')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-12">
                <label class="form-label">{{ __('dashboard.students.create.notes') }}</label>
                <textarea name="notes" rows="4" class="form-control @error('notes') is-invalid @enderror"
                  placeholder="{{ __('dashboard.students.create.additional_notes') }}">{{ old('notes') }}</textarea>
                @error('notes')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Sidebar -->
      <div class="col-lg-4">
        <!-- Status -->
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">{{ __('dashboard.students.create.status') }}</h3>
          </div>
          <div class="card-body">
            <label class="form-check form-switch">
              <input class="form-check-input" type="checkbox" name="is_active" value="1"
                {{ old('is_active', true) ? 'checked' : '' }}>
              <span class="form-check-label">{{ __('dashboard.students.create.active') }}</span>
            </label>
            <small class="form-hint">{{ __('dashboard.students.create.inactive_hint') }}</small>
          </div>
        </div>

        <!-- Branches -->
        <div class="card mt-3">
          <div class="card-header">
            <h3 class="card-title">{{ __('dashboard.students.create.branches') }}</h3>
          </div>
          <div class="card-body">
            @if ($branches->count() > 0)
              @foreach ($branches as $branch)
                <label class="form-check">
                  <input class="form-check-input" type="checkbox" name="branches[]" value="{{ $branch->id }}"
                    {{ in_array($branch->id, old('branches', [])) ? 'checked' : '' }}>
                  <span class="form-check-label">{{ $branch->name }}</span>
                </label>
              @endforeach
            @else
              <p class="text-muted">{{ __('dashboard.students.create.no_branches_available') }}</p>
            @endif
            @error('branches')
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <!-- Submit Button -->
        <div class="card mt-3">
          <div class="card-body">
            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-primary w-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                  stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                  <path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2" />
                  <path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                  <path d="M14 4l0 4l-6 0l0 -4" />
                </svg>
                {{ __('dashboard.students.create.create_student') }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </form>
@endsection