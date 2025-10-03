{{-- reset password --}}
@extends('layouts.guest')
@section('page-title', 'Reset Password')

@section('content')
  <div class="page page-center">
    <div class="container container-tight py-4">
      <div class="text-center mb-4">
        <a href="{{ route('home') }}" class="navbar-brand">
          <div style="background-color: var(--tblr-primary);">
            <img src="{{ asset('defaults/images/picsvg_download.svg') }}" alt="Codera Tech" width="110" height="32">
          </div>
        </a>
      </div>

      <form class="card card-md" action="{{ route('password.update') }}" method="post" autocomplete="off" novalidate>
        @csrf
        <!-- Hidden token from URL -->
        <input type="hidden" name="token" value="{{ $token ?? request()->route('token') }}">

        <div class="card-body">
          <h2 class="card-title text-center mb-4">Reset password</h2>
          <p class="text-secondary text-center mb-4">
            You are only one step away from your new password.
          </p>

          <!-- Session Status (Success Message) -->
          @if (session('status'))
            <div class="alert alert-success mb-4" role="alert">
              {{ session('status') }}
            </div>
          @endif

          <!-- Email (Read-only, pre-filled) -->
          <div class="mb-3">
            <label class="form-label">Email address</label>
            <input
              type="email"
              class="form-control @error('email') is-invalid @enderror"
              name="email"
              value="{{ request('email') ?: old('email') }}"
              readonly
              required
            />
            @error('email')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
          </div>

          <!-- New Password -->
          <div class="mb-3">
            <label class="form-label">New password</label>
            <div class="input-group input-group-flat">
              <input
                type="password"
                class="form-control @error('password') is-invalid @enderror"
                name="password"
                placeholder="••••••••"
                required
              />
              <span class="input-group-text">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                  stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                  class="icon icon-tabler icons-tabler-outline icon-tabler-lock">
                  <path d="M5 13a2 2 0 0 1 2 -2h6a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-6a2 2 0 0 1 -2 -2v-6z" />
                  <path d="M11 16a1 1 0 1 0 2 0a1 1 0 0 0 -2 0" />
                  <path d="M8 11v-4a4 4 0 1 1 8 0v4" />
                </svg>
              </span>
            </div>
            @error('password')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
          </div>

          <!-- Confirm Password -->
          <div class="mb-3">
            <label class="form-label">Confirm password</label>
            <div class="input-group input-group-flat">
              <input
                type="password"
                class="form-control @error('password_confirmation') is-invalid @enderror"
                name="password_confirmation"
                placeholder="••••••••"
                required
              />
              <span class="input-group-text">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                  stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                  class="icon icon-tabler icons-tabler-outline icon-tabler-lock">
                  <path d="M5 13a2 2 0 0 1 2 -2h6a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-6a2 2 0 0 1 -2 -2v-6z" />
                  <path d="M11 16a1 1 0 1 0 2 0a1 1 0 0 0 -2 0" />
                  <path d="M8 11v-4a4 4 0 1 1 8 0v4" />
                </svg>
              </span>
            </div>
            @error('password_confirmation')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
          </div>

          <div class="form-footer">
            <button type="submit" class="btn btn-primary w-100">
              <!-- Reset icon -->
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="icon icon-tabler icons-tabler-outline icon-tabler-refresh me-2">
                <path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4" />
                <path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4" />
              </svg>
              Reset password
            </button>
          </div>
        </div>
      </form>

      <div class="text-center text-secondary mt-3">
        Remember your password? <a href="{{ route('login') }}">Sign in</a>
      </div>
    </div>
  </div>
@endsection