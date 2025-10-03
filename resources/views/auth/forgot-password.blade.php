{{-- forgot password --}}
@extends('layouts.guest')
@section('page-title', 'Forgot Password')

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

      <form class="card card-md" action="{{ route('password.email') }}" method="post" autocomplete="off" novalidate>
        @csrf <!-- ✅ Add CSRF token -->

        <div class="card-body">
          <h2 class="card-title text-center mb-4">Forgot password</h2>
          <p class="text-secondary mb-4">Enter your email address and your password will be reset and emailed to you.</p>

          <div class="mb-3">
            <label class="form-label">Email address</label>
            <input name="email" type="email" class="form-control @error('email') is-invalid @enderror" placeholder="Enter email" value="{{ old('email') }}" required />
            @error('email')
              <span class="text-danger small mt-1 d-block">{{ $message }}</span>
            @enderror
          </div>

          <div class="form-footer">
            <!-- ✅ Changed from <a> to <button> -->
            <button type="submit" class="btn btn-primary w-100">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
                focusable="false" class="icon icon-2">
                <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" />
                <path d="M3 7l9 6l9 -6" />
              </svg>
              Send me new password
            </button>
          </div>
        </div>
      </form>

      <div class="text-center text-secondary mt-3">
        Forget it, <a href="{{ route('login') }}">send me back</a> to the sign in screen.
      </div>
    </div>
  </div>
@endsection