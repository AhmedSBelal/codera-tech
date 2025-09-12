@extends('layouts.guest')
@section('page-title', 'Recover Password')
@section('content')
  <div class="login-box">
    <div class="login-logo">
      <a href="{{ route('home') }}"><b>Codera</b>Tech</a>
    </div>
    <!-- /.login-logo -->
    <div class="card">
      <div class="card-body login-card-body">
        <p class="login-box-msg">You are only one step away from your new password, recover your password now.</p>

        <!-- Session Status -->
        @if (session('status'))
          <div class="alert alert-success" role="alert">
            {{ session('status') }}
          </div>
        @endif

        <form action="{{ route('password.update') }}" method="post">
          @csrf
          <input type="hidden" name="token" value="{{ request()->route('token') }}">

          <!-- Email Field (Fixed) -->
          <div class="input-group mb-3">
            <input name="email" value="{{ request()->email ?? old('email') }}" type="email"
              class="form-control @error('email') is-invalid @enderror" placeholder="Email" readonly>
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-envelope"></span>
              </div>
            </div>
          </div>
          @error('email')
            <span class="text-danger small mt-1 d-block mb-3">{{ $message }}</span>
          @enderror

          <div class="input-group mb-3">
            <input name="password" type="password" class="form-control @error('password') is-invalid @enderror"
              placeholder="Password" required>
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-lock"></span>
              </div>
            </div>
          </div>
          @error('password')
            <span class="text-danger small mt-1 d-block mb-3">{{ $message }}</span>
          @enderror

          <div class="input-group mb-3">
            <input name="password_confirmation" type="password"
              class="form-control @error('password_confirmation') is-invalid @enderror" placeholder="Confirm Password"
              required>
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-lock"></span>
              </div>
            </div>
          </div>
          @error('password_confirmation')
            <span class="text-danger small mt-1 d-block mb-3">{{ $message }}</span>
          @enderror

          <div class="row">
            <div class="col-12">
              <button type="submit" class="btn btn-primary btn-block">Change password</button>
            </div>
            <!-- /.col -->
          </div>
        </form>

        <p class="mt-3 mb-1">
          <a href="{{ route('login') }}">Login</a>
        </p>
      </div>
      <!-- /.login-card-body -->
    </div>
  </div>
  <!-- /.login-box -->
@endsection