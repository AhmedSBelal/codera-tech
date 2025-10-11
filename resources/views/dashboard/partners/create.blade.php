{{-- resources/views/dashboard/partners/create.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.partners.create.create_title'))
@section('page-pretitle', __('dashboard.partners.create.management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('content')
<div class="page-body">
    <div class="container-xl">
        <div class="row row-deck row-cards">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('dashboard.partners.create.create_new') }}</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('dashboard.partners.store') }}">
                            @csrf

                            <!-- Basic Information -->
                            <h3 class="card-title mb-3">{{ __('dashboard.partners.create.basic_info') }}</h3>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('dashboard.partners.create.name') }} *</label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required>
                                        @error('name')
                                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('dashboard.partners.create.type') }} *</label>
                                        <select class="form-select @error('type') is-invalid @enderror" name="type" required>
                                            <option value="">{{ __('dashboard.partners.create.select_type') }}</option>
                                            @foreach(App\Enums\PartnerType::labels() as $value => $label)
                                                <option value="{{ $value }}" {{ old('type') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        @error('type')
                                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('dashboard.partners.create.email') }}</label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}">
                                        @error('email')
                                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('dashboard.partners.create.phone') }}</label>
                                        <input type="tel" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}">
                                        @error('phone')
                                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.partners.create.notes') }}</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" name="notes" rows="3">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                            
                            <!-- Social Media -->
                            <h3 class="card-title mb-3 mt-4">{{ __('dashboard.partners.create.social_media') }}</h3>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('dashboard.partners.create.website_url') }}</label>
                                        <input type="url" class="form-control @error('website_url') is-invalid @enderror" name="website_url" value="{{ old('website_url') }}">
                                        @error('website_url')
                                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('dashboard.partners.create.facebook_url') }}</label>
                                        <input type="url" class="form-control @error('facebook_url') is-invalid @enderror" name="facebook_url" value="{{ old('facebook_url') }}">
                                        @error('facebook_url')
                                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('dashboard.partners.create.instagram_url') }}</label>
                                        <input type="url" class="form-control @error('instagram_url') is-invalid @enderror" name="instagram_url" value="{{ old('instagram_url') }}">
                                        @error('instagram_url')
                                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('dashboard.partners.create.linkedin_url') }}</label>
                                        <input type="url" class="form-control @error('linkedin_url') is-invalid @enderror" name="linkedin_url" value="{{ old('linkedin_url') }}">
                                        @error('linkedin_url')
                                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Status -->
                            <h3 class="card-title mb-3 mt-4">{{ __('dashboard.partners.create.status') }}</h3>
                            <div class="form-label">{{ __('dashboard.partners.create.is_active') }}</div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" checked>
                                <label class="form-check-label" for="is_active">{{ __('dashboard.partners.create.active_label') }}</label>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="ti ti-device-floppy me-2"></i>{{ __('dashboard.partners.create.save') }}
                                </button>
                                <a href="{{ route('dashboard.partners.index') }}" class="btn btn-link">
                                    {{ __('dashboard.partners.create.cancel') }}
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection