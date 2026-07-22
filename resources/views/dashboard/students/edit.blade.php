{{-- dashbaord.students.edit --}}
{{-- @extends('layouts.app')

@section('page-title', __('dashboard.students.edit.page_title'))
@section('page-pretitle', __('dashboard.students.edit.page_pretitle'))

@section('page-actions')
  <a href="{{ route('dashboard.students.show', $student) }}" class="btn btn-outline-secondary">
    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
      stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
      <path stroke="none" d="M0 0h24v24H0z" fill="none" />
      <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
      <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
    </svg>
    {{ __('dashboard.students.edit.view') }}
  </a>
  <a href="{{ route('dashboard.students.index') }}" class="btn btn-outline-secondary">
    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
      stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
      <path stroke="none" d="M0 0h24v24H0z" fill="none" />
      <path d="M5 12l14 0" />
      <path d="M5 12l6 6" />
      <path d="M5 12l6 -6" />
    </svg>
    {{ __('dashboard.students.edit.back_to_list') }}
  </a>
@endsection

@section('page-header')
@endsection

@section('content')
  <form action="{{ route('dashboard.students.update', $student) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="row row-cards">
      <!-- Basic Information -->
      <div class="col-lg-8">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">{{ __('dashboard.students.edit.basic_information') }}</h3>
          </div>
          <div class="card-body">
            <div class="row g-3">
              <div class="col-md-12">
                <label class="form-label required">{{ __('dashboard.students.edit.full_name') }}</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                  value="{{ old('name', $student->name) }}" placeholder="{{ __('dashboard.students.edit.enter_student_name') }}" required>
                @error('name')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <label class="form-label required">{{ __('dashboard.students.edit.email') }}</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                  value="{{ old('email', $student->email) }}" placeholder="{{ __('dashboard.students.edit.student_email_placeholder') }}" required>
                @error('email')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <label class="form-label">{{ __('dashboard.students.edit.phone') }}</label>
                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                  value="{{ old('phone', $student->phone) }}" placeholder="{{ __('dashboard.students.edit.enter_phone_number') }}">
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
            <h3 class="card-title">{{ __('dashboard.students.edit.profile_information') }}</h3>
          </div>
          <div class="card-body">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">{{ __('dashboard.students.edit.guardian_phone') }}</label>
                <input type="text" name="guardian_phone"
                  class="form-control @error('guardian_phone') is-invalid @enderror"
                  value="{{ old('guardian_phone', $student->profile->guardian_phone ?? '') }}"
                  placeholder="{{ __('dashboard.students.edit.enter_guardian_phone') }}">
                @error('guardian_phone')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <label class="form-label">{{ __('dashboard.students.edit.education_level') }}</label>
                <select name="education_level" class="form-select @error('education_level') is-invalid @enderror">
                  <option value="">{{ __('dashboard.students.edit.select_level') }}</option>
                  <option value="Elementary"
                    {{ old('education_level', $student->profile->education_level ?? '') == 'Elementary' ? 'selected' : '' }}>
                    {{ __('dashboard.students.edit.elementary') }}</option>
                  <option value="Middle School"
                    {{ old('education_level', $student->profile->education_level ?? '') == 'Middle School' ? 'selected' : '' }}>
                    {{ __('dashboard.students.edit.middle_school') }}</option>
                  <option value="High School"
                    {{ old('education_level', $student->profile->education_level ?? '') == 'High School' ? 'selected' : '' }}>
                    {{ __('dashboard.students.edit.high_school') }}</option>
                  <option value="University"
                    {{ old('education_level', $student->profile->education_level ?? '') == 'University' ? 'selected' : '' }}>
                    {{ __('dashboard.students.edit.university') }}</option>
                  <option value="Graduate"
                    {{ old('education_level', $student->profile->education_level ?? '') == 'Graduate' ? 'selected' : '' }}>
                    {{ __('dashboard.students.edit.graduate') }}</option>
                </select>
                @error('education_level')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <label class="form-label">{{ __('dashboard.students.edit.age') }}</label>
                <input type="number" name="age" class="form-control @error('age') is-invalid @enderror"
                  value="{{ old('age', $student->profile->age ?? '') }}" placeholder="{{ __('dashboard.students.edit.enter_age') }}" min="1"
                  max="150">
                @error('age')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-12">
                <label class="form-label">{{ __('dashboard.students.edit.notes') }}</label>
                <textarea name="notes" rows="4" class="form-control @error('notes') is-invalid @enderror"
                  placeholder="{{ __('dashboard.students.edit.additional_notes') }}">{{ old('notes', $student->profile->notes ?? '') }}</textarea>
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
            <h3 class="card-title">{{ __('dashboard.students.edit.status') }}</h3>
          </div>
          <div class="card-body">
            <label class="form-check form-switch">
              <input class="form-check-input" type="checkbox" name="is_active" value="1"
                {{ old('is_active', $student->is_active) ? 'checked' : '' }}>
              <span class="form-check-label">{{ __('dashboard.students.edit.active') }}</span>
            </label>
            <small class="form-hint">{{ __('dashboard.students.edit.inactive_hint') }}</small>
          </div>
        </div>

        <!-- Branches -->
        <div class="card mt-3">
          <div class="card-header">
            <h3 class="card-title">{{ __('dashboard.students.edit.branches') }}</h3>
          </div>
          <div class="card-body">
            @if ($branches->count() > 0)
              @php
                $selectedBranches = old('branches', $student->branches->pluck('id')->toArray());
              @endphp
              @foreach ($branches as $branch)
                <label class="form-check">
                  <input class="form-check-input" type="checkbox" name="branches[]" value="{{ $branch->id }}"
                    {{ in_array($branch->id, $selectedBranches) ? 'checked' : '' }}>
                  <span class="form-check-label">{{ $branch->name }}</span>
                </label>
              @endforeach
            @else
              <p class="text-muted">{{ __('dashboard.students.edit.no_branches_available') }}</p>
            @endif
            @error('branches')
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <!-- Submit Button -->
        <div class="card mt-3">
          <div class="card-body">
            <div class="d-flex flex-column gap-2">
              <button type="submit" class="btn btn-primary w-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                  stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                  <path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2" />
                  <path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                  <path d="M14 4l0 4l-6 0l0 -4" />
                </svg>
                {{ __('dashboard.students.edit.update_student') }}
              </button>
              <form action="{{ route('dashboard.students.destroy', $student) }}" method="POST"
                onsubmit="return confirm('{{ __('dashboard.students.edit.confirm_delete') }}')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger w-100">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                    stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M4 7l16 0" />
                    <path d="M10 11l0 6" />
                    <path d="M14 11l0 6" />
                    <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                    <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                  </svg>
                  {{ __('dashboard.students.edit.delete_student') }}
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </form>
  
@endsection --}}

{{-- resources/views/dashboard/students/edit.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.students.edit.page_title'))
@section('page-pretitle', __('dashboard.students.edit.page_pretitle'))

@section('page-actions')
    <a href="{{ route('dashboard.students.show', $student) }}" class="btn btn-outline-secondary">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
            <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
            <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/>
        </svg>
        {{ __('dashboard.students.edit.view') }}
    </a>
    <a href="{{ route('dashboard.students.index') }}" class="btn btn-outline-secondary">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
            <path d="M5 12l14 0"/>
            <path d="M5 12l6 6"/>
            <path d="M5 12l6 -6"/>
        </svg>
        {{ __('dashboard.students.edit.back_to_list') }}
    </a>
@endsection

@section('page-header')
@endsection

@section('content')

{{-- ══════════════════════════════════════════════════════════════════════
     MAIN FORM — Update Student
══════════════════════════════════════════════════════════════════════ --}}
<form action="{{ route('dashboard.students.update', $student) }}" method="POST" id="update-student-form">
    @csrf
    @method('PUT')
    <div class="row row-cards">

        <!-- ── Main Content ─────────────────────────────────────── -->
        <div class="col-lg-8">

            <!-- Basic Information -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.students.edit.basic_information') }}</h3>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label required">{{ __('dashboard.students.edit.full_name') }}</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $student->name) }}" placeholder="{{ __('dashboard.students.edit.enter_student_name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label required">{{ __('dashboard.students.edit.email') }}</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $student->email) }}" placeholder="{{ __('dashboard.students.edit.student_email_placeholder') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('dashboard.students.edit.phone') }}</label>
                            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                value="{{ old('phone', $student->phone) }}" placeholder="{{ __('dashboard.students.edit.enter_phone_number') }}">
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
                    <h3 class="card-title">{{ __('dashboard.students.edit.profile_information') }}</h3>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('dashboard.students.edit.guardian_phone') }}</label>
                            <input type="text" name="guardian_phone" class="form-control @error('guardian_phone') is-invalid @enderror"
                                value="{{ old('guardian_phone', $student->profile->guardian_phone ?? '') }}"
                                placeholder="{{ __('dashboard.students.edit.enter_guardian_phone') }}">
                            @error('guardian_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('dashboard.students.edit.education_level') }}</label>
                            <select name="education_level" class="form-select @error('education_level') is-invalid @enderror">
                                <option value="">{{ __('dashboard.students.edit.select_level') }}</option>
                                <option value="Elementary" {{ old('education_level', $student->profile->education_level ?? '') == 'Elementary' ? 'selected' : '' }}>
                                    {{ __('dashboard.students.edit.elementary') }}
                                </option>
                                <option value="Middle School" {{ old('education_level', $student->profile->education_level ?? '') == 'Middle School' ? 'selected' : '' }}>
                                    {{ __('dashboard.students.edit.middle_school') }}
                                </option>
                                <option value="High School" {{ old('education_level', $student->profile->education_level ?? '') == 'High School' ? 'selected' : '' }}>
                                    {{ __('dashboard.students.edit.high_school') }}
                                </option>
                                <option value="University" {{ old('education_level', $student->profile->education_level ?? '') == 'University' ? 'selected' : '' }}>
                                    {{ __('dashboard.students.edit.university') }}
                                </option>
                                <option value="Graduate" {{ old('education_level', $student->profile->education_level ?? '') == 'Graduate' ? 'selected' : '' }}>
                                    {{ __('dashboard.students.edit.graduate') }}
                                </option>
                            </select>
                            @error('education_level')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('dashboard.students.edit.age') }}</label>
                            <input type="number" name="age" class="form-control @error('age') is-invalid @enderror"
                                value="{{ old('age', $student->profile->age ?? '') }}" placeholder="{{ __('dashboard.students.edit.enter_age') }}" min="1" max="150">
                            @error('age')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">{{ __('dashboard.students.edit.notes') }}</label>
                            <textarea name="notes" rows="4" class="form-control @error('notes') is-invalid @enderror"
                                placeholder="{{ __('dashboard.students.edit.additional_notes') }}">{{ old('notes', $student->profile->notes ?? '') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Sidebar ──────────────────────────────────────────── -->
        <div class="col-lg-4">

            <!-- Status -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.students.edit.status') }}</h3>
                </div>
                <div class="card-body">
                    <label class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1"
                            {{ old('is_active', $student->is_active) ? 'checked' : '' }}>
                        <span class="form-check-label">{{ __('dashboard.students.edit.active') }}</span>
                    </label>
                    <small class="form-hint">{{ __('dashboard.students.edit.inactive_hint') }}</small>
                </div>
            </div>

            <!-- Branches -->
            <div class="card mt-3">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.students.edit.branches') }}</h3>
                </div>
                <div class="card-body">
                    @if($branches->count() > 0)
                        @php
                            $selectedBranches = old('branches', $student->branches->pluck('id')->toArray());
                        @endphp
                        @foreach($branches as $branch)
                            <label class="form-check">
                                <input class="form-check-input" type="checkbox" name="branches[]" value="{{ $branch->id }}"
                                    {{ in_array($branch->id, $selectedBranches) ? 'checked' : '' }}>
                                <span class="form-check-label">{{ $branch->name }}</span>
                            </label>
                        @endforeach
                    @else
                        <p class="text-muted">{{ __('dashboard.students.edit.no_branches_available') }}</p>
                    @endif
                    @error('branches')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Submit Button -->
            <div class="card mt-3">
                <div class="card-body">
                    <button type="submit" class="btn btn-primary w-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2"/>
                            <path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/>
                            <path d="M14 4l0 4l-6 0l0 -4"/>
                        </svg>
                        {{ __('dashboard.students.edit.update_student') }}
                    </button>
                </div>
            </div>

        </div>
    </div>
</form>

{{-- ══════════════════════════════════════════════════════════════════════
     DELETE FORM — Separate from update form (outside the main form)
══════════════════════════════════════════════════════════════════════ --}}
<div class="row row-cards mt-3">
    <div class="col-lg-4 ms-auto">
        <div class="card">
            <div class="card-body">
                <form id="delete-student-form" action="{{ route('dashboard.students.destroy', $student) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger w-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M4 7l16 0"/>
                            <path d="M10 11l0 6"/>
                            <path d="M14 11l0 6"/>
                            <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/>
                            <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/>
                        </svg>
                        {{ __('dashboard.students.edit.delete_student') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function() {

    /* ── Delete confirmation with SweetAlert2 ────────────────────── */
    const deleteForm = document.getElementById('delete-student-form');
    if (deleteForm && typeof Swal !== 'undefined') {
        deleteForm.addEventListener('submit', function(e) {
            e.preventDefault();

            Swal.fire({
                title:              "{{ __('dashboard.students.edit.confirm_delete_title') }}",
                text:               "{{ __('dashboard.students.edit.confirm_delete') }}",
                icon:               'warning',
                showCancelButton:   true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor:  '#6c757d',
                confirmButtonText:  "{{ __('dashboard.students.edit.yes_delete') }}",
                cancelButtonText:   "{{ __('dashboard.students.edit.cancel') }}",
                reverseButtons:     true,
            }).then((result) => {
                if (result.isConfirmed) deleteForm.submit();
            });
        });
    }

});
</script>
@endpush