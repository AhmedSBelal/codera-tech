@extends('layouts.guest')
@section('page-title', 'Two-Factor Authentication')
@section('content')

  <div class="login-box">
    <div class="login-logo">
      <a href="{{ route('home') }}"><b>Codera</b>Tech</a>
    </div>
    <!-- /.login-logo -->
    <div class="card">
      <div class="card-body login-card-body">
        <p class="login-box-msg">Please confirm access to your account by entering the authentication code provided by
          your authenticator application.</p>

        <!-- Session Status -->
        @if (session('status'))
          <div class="alert alert-success" role="alert">
            {{ session('status') }}
          </div>
        @endif

        <form action="{{ route('two-factor.login') }}" method="post">
          @csrf

          <div class="input-group mb-3">
            <input name="code" type="text" class="form-control @error('code') is-invalid @enderror"
              placeholder="Authentication Code" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}"
              value="{{ old('code') }}" required>
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-shield-alt"></span>
              </div>
            </div>
          </div>
          @error('code')
            <span class="text-danger small mt-1 d-block mb-3">{{ $message }}</span>
          @enderror

          <div class="row">
            <div class="col-12">
              <button type="submit" class="btn btn-primary btn-block">Verify</button>
            </div>
            <!-- /.col -->
          </div>
        </form>

        <hr>

        <!-- Recovery Code Option -->
        <div class="text-center">
          <p class="text-muted small">Lost your authenticator device?</p>
          <button type="button" class="btn btn-link btn-sm" onclick="toggleRecoveryForm()">
            Use a recovery code instead
          </button>
        </div>

        <!-- Recovery Code Form (Hidden by default) -->
        <div id="recovery-form" style="display: none;">
          <form action="{{ route('two-factor.login') }}" method="post">
            @csrf

            <div class="input-group mb-3">
              <input name="recovery_code" type="text" class="form-control @error('recovery_code') is-invalid @enderror"
                placeholder="Recovery Code" value="{{ old('recovery_code') }}">
              <div class="input-group-append">
                <div class="input-group-text">
                  <span class="fas fa-key"></span>
                </div>
              </div>
            </div>
            @error('recovery_code')
              <span class="text-danger small mt-1 d-block mb-3">{{ $message }}</span>
            @enderror

            <div class="row">
              <div class="col-6">
                <button type="button" class="btn btn-secondary btn-block" onclick="toggleRecoveryForm()">
                  Back to Code
                </button>
              </div>
              <div class="col-6">
                <button type="submit" class="btn btn-warning btn-block">Use Recovery Code</button>
              </div>
            </div>
          </form>
        </div>

        <p class="mt-3 mb-1">
          <a href="{{ route('login') }}">Back to Login</a>
        </p>
      </div>
      <!-- /.login-card-body -->
    </div>
  </div>
  <!-- /.login-box -->

  <script>
    function toggleRecoveryForm() {
      const recoveryForm = document.getElementById('recovery-form');
      const isHidden = recoveryForm.style.display === 'none';

      recoveryForm.style.display = isHidden ? 'block' : 'none';

      // Clear form fields when switching
      if (isHidden) {
        document.querySelector('input[name="code"]').value = '';
      } else {
        document.querySelector('input[name="recovery_code"]').value = '';
      }
    }
  </script>

@endsection