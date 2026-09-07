{{-- resources/views/dashboard/lead-sources/edit.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.lead_sources.edit.title'))
@section('page-pretitle', __('dashboard.lead_sources.edit.management'))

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
                        <h3 class="card-title">{{ __('dashboard.lead_sources.edit.edit_source', ['name' => $leadSource->name]) }}</h3>
                        @if($leadSource->leadsCount() > 0)
                            <div class="card-actions">
                                <span class="badge badge-sm bg-azure-lt">
                                    {{ __('dashboard.lead_sources.edit.used_by_leads', ['count' => $leadSource->leadsCount()]) }}
                                </span>
                            </div>
                        @endif
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('dashboard.lead-sources.update', $leadSource) }}">
                            @csrf @method('PUT')
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('dashboard.lead_sources.form.name_en') }} *</label>
                                    <input type="text" class="form-control @error('name_en') is-invalid @enderror" name="name_en" value="{{ old('name_en', $leadSource->name_en) }}" required>
                                    @error('name_en')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('dashboard.lead_sources.form.name_ar') }} *</label>
                                    <input type="text" class="form-control @error('name_ar') is-invalid @enderror" name="name_ar" value="{{ old('name_ar', $leadSource->name_ar) }}" required dir="rtl">
                                    @error('name_ar')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('dashboard.lead_sources.form.key') }} *</label>
                                    <input type="text" class="form-control @error('key') is-invalid @enderror" name="key" value="{{ old('key', $leadSource->key) }}" required>
                                    <small class="form-hint">{{ __('dashboard.lead_sources.form.key_hint') }}</small>
                                    @error('key')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('dashboard.lead_sources.form.sort_order') }}</label>
                                    <input type="number" class="form-control @error('sort_order') is-invalid @enderror" name="sort_order" value="{{ old('sort_order', $leadSource->sort_order) }}" min="0">
                                    @error('sort_order')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ old('is_active', $leadSource->is_active) ? 'checked' : '' }}>
                                    <span class="form-check-label">{{ __('dashboard.lead_sources.form.is_active') }}</span>
                                </label>
                                @if(!$leadSource->is_active)
                                    <small class="form-text text-muted d-block">{{ __('dashboard.lead_sources.form.inactive_hint') }}</small>
                                @endif
                            </div>
                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="ti ti-device-floppy me-2"></i>{{ __('dashboard.lead_sources.form.update') }}
                                </button>
                                <a href="{{ route('dashboard.lead-sources.index') }}" class="btn btn-link">{{ __('dashboard.lead_sources.form.cancel') }}</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection