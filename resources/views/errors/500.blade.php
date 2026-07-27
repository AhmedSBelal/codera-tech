@extends('layouts.dashboard-errors')

@section('title', __('errors.500.title'))

@section('code', '500')

@section('content')
  <div class="page page-center">
    <div class="container-tight py-4">
      <div class="empty">
        <div class="empty-header">500</div>
        <p class="empty-title">{{ __('errors.500.title') }}</p>
        <p class="empty-subtitle text-secondary">{{ __('errors.500.subtitle') }}</p>
        <div class="empty-action">
          <a href="{{ route('home') }}" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
              focusable="false" class="icon icon-2">
              <path d="M5 12l14 0" />
              <path d="M5 12l6 6" />
              <path d="M5 12l6 -6" />
            </svg>
            {{ __('errors.500.back_home') }}
          </a>
        </div>
      </div>
    </div>
  </div>
@endsection