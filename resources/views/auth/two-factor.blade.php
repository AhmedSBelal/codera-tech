{{-- two factor --}}
@extends('layouts.guest')
@section('page-title', 'Two-Factor Authentication')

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

      <div class="card card-md">
        <div class="card-body">
          <h2 class="card-title text-center mb-3">Two-Factor Authentication</h2>
          <p class="text-secondary text-center mb-4">
            Please confirm access to your account by entering the authentication code provided by your authenticator app.
          </p>

          @if (session('status'))
            <div class="alert alert-success mb-4" role="alert">
              {{ session('status') }}
            </div>
          @endif

          <!-- Authentication Code Form -->
          <form id="code-form" action="{{ route('two-factor.login') }}" method="post" novalidate>
            @csrf

            <div class="mb-3">
              <label class="form-label">Authentication Code</label>
              <div class="input-group input-group-flat">
                <input
                  type="text"
                  name="code"
                  class="form-control @error('code') is-invalid @enderror"
                  placeholder="000000"
                  inputmode="numeric"
                  maxlength="6"
                  pattern="[0-9]{6}"
                  autocomplete="one-time-code"
                  value="{{ old('code') }}"
                  required
                />
                <span class="input-group-text">
                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="icon icon-tabler icons-tabler-outline icon-tabler-shield-lock">
                    <path d="M12 3a9 9 0 0 0 -9 9c0 2.5 1.3 4.7 3.3 6.1l1 -1.1c-1.6 -1.2 -2.6 -3 -2.6 -5a7 7 0 0 1 13.8 0c0 2 .8 3.8 2.4 5l1 -1.1c2 -1.4 3.3 -3.6 3.3 -6.1a9 9 0 0 0 -9 -9z" />
                    <path d="M12 8v3" />
                    <path d="M12 14v.01" />
                  </svg>
                </span>
              </div>
              @error('code')
                <div class="text-danger small mt-1">{{ $message }}</div>
              @enderror
            </div>

            <div class="form-footer">
              <button type="submit" class="btn btn-primary w-100">Verify</button>
            </div>
          </form>

          <hr class="my-4">

          <!-- Recovery Code Toggle -->
          <div class="text-center">
            <p class="text-muted small mb-2">Lost your authenticator device?</p>
            <button type="button" style="color:  var(--tblr-primary);" class="btn btn-link p-0" onclick="toggleRecoveryForm()">
              Use a recovery code instead
            </button>
          </div>

          <!-- Recovery Code Form (Hidden by default) -->
          <div id="recovery-form" style="display: none; margin-top: 1.5rem;">
            <form action="{{ route('two-factor.login') }}" method="post" novalidate>
              @csrf

              <div class="mb-3">
                <label class="form-label">Recovery Code</label>
                <div class="input-group input-group-flat">
                  <input
                    type="text"
                    name="recovery_code"
                    class="form-control @error('recovery_code') is-invalid @enderror"
                    placeholder="Enter recovery code"
                    value="{{ old('recovery_code') }}"
                  />
                  <span class="input-group-text">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                      stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                      class="icon icon-tabler icons-tabler-outline icon-tabler-key">
                      <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                      <path d="M12 7l0 5l5 0" />
                    </svg>
                  </span>
                </div>
                @error('recovery_code')
                  <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
              </div>

              <div class="row g-2">
                <div class="col-6">
                  <button type="button" class="btn w-100" onclick="toggleRecoveryForm()">
                    Back to Code
                  </button>
                </div>
                <div class="col-6">
                  <button type="submit" class="btn btn-warning w-100">Use Recovery Code</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>

      <div class="text-center text-secondary mt-3">
        <a href="{{ route('login') }}">Back to Login</a>
      </div>
    </div>
  </div>

  <script>
    function toggleRecoveryForm() {
      const recoveryForm = document.getElementById('recovery-form');
      const codeForm = document.getElementById('code-form');
      const isHidden = recoveryForm.style.display === 'none';

      recoveryForm.style.display = isHidden ? 'block' : 'none';
      codeForm.style.display = isHidden ? 'none' : 'block';

      // Clear inputs when switching
      if (isHidden) {
        document.querySelector('input[name="code"]').value = '';
      } else {
        document.querySelector('input[name="recovery_code"]').value = '';
      }
    }
  </script>
@endsection