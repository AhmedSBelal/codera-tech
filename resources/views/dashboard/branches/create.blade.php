{{-- dashboard.branches.create --}}
@extends('layouts.app')

@section('page-title', __('dashboard.branches.create.page_title'))
@section('page-pretitle', __('dashboard.branches.create.page_pretitle'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
  <a href="{{ route('dashboard.branches.index') }}" class="btn btn-secondary">
    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
      <path d="M5 12l14 0" />
      <path d="M5 12l6 6" />
      <path d="M5 12l6 -6" />
    </svg>
    {{ __('dashboard.branches.create.back_to_list') }}
  </a>
@endsection

@section('content')
<div class="row">
  <div class="col-md-12">
    <form action="{{ route('dashboard.branches.store') }}" method="POST" class="card">
      @csrf
      
      <div class="card-header">
        <h3 class="card-title">{{ __('dashboard.branches.create.branch_information') }}</h3>
      </div>
      
      <div class="card-body">
        <div class="row">
          <!-- Arabic Name -->
          <div class="col-md-6 mb-3">
            <label class="form-label required">{{ __('dashboard.branches.create.name_ar') }}</label>
            <input type="text" class="form-control @error('name_ar') is-invalid @enderror" 
                   name="name_ar" value="{{ old('name_ar') }}" required>
            @error('name_ar')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- English Name -->
          <div class="col-md-6 mb-3">
            <label class="form-label">{{ __('dashboard.branches.create.name_en') }}</label>
            <input type="text" class="form-control @error('name_en') is-invalid @enderror" 
                   name="name_en" value="{{ old('name_en') }}">
            @error('name_en')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Phone -->
          <div class="col-md-6 mb-3">
            <label class="form-label">{{ __('dashboard.branches.create.phone') }}</label>
            <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                   name="phone" value="{{ old('phone') }}" placeholder="+20 123 456 7890">
            @error('phone')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Email -->
          <div class="col-md-6 mb-3">
            <label class="form-label">{{ __('dashboard.branches.create.email') }}</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                   name="email" value="{{ old('email') }}" placeholder="branch@example.com">
            @error('email')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Arabic Address -->
          <div class="col-md-6 mb-3">
            <label class="form-label">{{ __('dashboard.branches.create.address_ar') }}</label>
            <textarea class="form-control @error('address_ar') is-invalid @enderror" 
                      name="address_ar" rows="3">{{ old('address_ar') }}</textarea>
            @error('address_ar')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- English Address -->
          <div class="col-md-6 mb-3">
            <label class="form-label">{{ __('dashboard.branches.create.address_en') }}</label>
            <textarea class="form-control @error('address_en') is-invalid @enderror" 
                      name="address_en" rows="3">{{ old('address_en') }}</textarea>
            @error('address_en')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Active Status -->
          <div class="col-12 mb-3">
            <label class="form-check form-switch">
              <input class="form-check-input" type="checkbox" name="is_active" {{ old('is_active', true) ? 'checked' : '' }}>
              <span class="form-check-label">{{ __('dashboard.branches.create.active') }}</span>
            </label>
          </div>
        </div>
      </div>

      <div class="card-footer text-end">
        <button type="reset" class="btn btn-secondary">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
            <path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4" />
            <path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4" />
          </svg>
          {{ __('dashboard.branches.create.reset') }}
        </button>
        <button type="submit" class="btn btn-primary">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
            <path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2" />
            <path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
            <path d="M14 4l0 4l-6 0l0 -4" />
          </svg>
          {{ __('dashboard.branches.create.create_branch') }}
        </button>
      </div>
    </form>
  </div>
</div>
@endsection