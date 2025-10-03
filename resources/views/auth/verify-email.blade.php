{{-- verify email --}}
@extends('layouts.guest')
@section('page-title', 'Email Verification Required')

@push('meta')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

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
        <div class="card-body text-center">
          <!-- Icon -->
          <div class="mb-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
              class="icon icon-tabler icons-tabler-outline icon-tabler-mail-check text-primary"
              style="margin: 0 auto;">
              <path d="M12 19h-7a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v6" />
              <path d="M12 19v-7l-4 4" />
              <path d="M16 19l2 2l4 -4" />
            </svg>
          </div>

          <h2 class="card-title mb-2">Email Verification Required</h2>
          <p class="text-secondary mb-4">
            Hi <strong>{{ auth()->user()->name }}</strong>! 👋<br>
            Please verify your email address to access your account.
          </p>

          <!-- Email Display -->
          <div class="alert alert-info mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
              class="icon icon-tabler icons-tabler-outline icon-tabler-mail me-2">
              <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" />
              <path d="M3 7l9 6l9 -6" />
            </svg>
            {{ auth()->user()->email }}
          </div>

          <!-- Instructions -->
          <div class="alert alert-warning mb-4 text-start">
            <h3 class="alert-title mb-2">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="icon icon-tabler icons-tabler-outline icon-tabler-info-circle me-2">
                <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                <path d="M12 9h.01" />
                <path d="M11 12h1v4h1" />
              </svg>
              What to do next:
            </h3>
            <ul class="mb-0">
              <li>Check your inbox (and spam folder)</li>
              <li>Look for an email from Codera Tech</li>
              <li>Click the "Verify Email Address" button</li>
              <li>Return here to continue</li>
            </ul>
          </div>

          <!-- Success Message -->
          @if (session('status') == 'verification-link-sent')
            <div class="alert alert-success mb-4" role="alert">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="icon icon-tabler icons-tabler-outline icon-tabler-check me-2">
                <path d="M5 12l5 5l10 -10" />
              </svg>
              A fresh verification link has been sent to your email address.
            </div>
          @endif

          <!-- Resend Form -->
          <form id="resend-form" method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-primary w-100 mb-3" id="resend-btn">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="icon icon-tabler icons-tabler-outline icon-tabler-send me-2">
                <path d="M10 14l11 -11" />
                <path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5" />
              </svg>
              Resend Verification Email
            </button>
          </form>

          <!-- Countdown Timer -->
          <div id="countdown-timer" class="text-muted mb-4" style="display: none;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
              class="icon icon-tabler icons-tabler-outline icon-tabler-hourglass me-1">
              <path d="M6 20v-2a6 6 0 1 1 12 0v2a1 1 0 0 1 -1 1h-10a1 1 0 0 1 -1 -1z" />
              <path d="M6 4v2a6 6 0 1 0 12 0v-2a1 1 0 0 0 -1 -1h-10a1 1 0 0 0 -1 1z" />
            </svg>
            Please wait <span id="countdown">60</span> seconds before requesting another email
          </div>

          <!-- Footer Links -->
          <div class="mt-4 pt-3 border-top">
            <div class="d-flex justify-content-center gap-2 flex-wrap">
              <a href="{{ route('dashboard.profile.show') }}" class="link-secondary">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                  stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                  class="icon icon-tabler icons-tabler-outline icon-tabler-edit me-1">
                  <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                  <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                  <path d="M16 5l3 3" />
                </svg>
                Update Email
              </a>
              <span class="text-muted">•</span>
              <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="link-secondary border-0 bg-transparent p-0">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="icon icon-tabler icons-tabler-outline icon-tabler-logout me-1">
                    <path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2" />
                    <path d="M9 12h12l-3 -3" />
                    <path d="M18 15l3 -3" />
                  </svg>
                  Sign Out
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>

      <div class="text-center text-secondary mt-3">
        <a href="{{ route('home') }}">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
            class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-left me-1">
            <path d="M5 12l14 0" />
            <path d="M5 12l6 6" />
            <path d="M5 12l6 -6" />
          </svg>
          Back to Codera Tech
        </a>
      </div>
    </div>
  </div>

  <!-- Toast Container -->
  <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;" id="toast-container"></div>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      let countdownActive = false;
      let countdownSeconds = 60;

      // Toast helper
      function showToast(message, type = 'success') {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        toast.className = `toast show bg-${type === 'success' ? 'success' : 'danger'} text-white border-0`;
        toast.role = 'alert';
        toast.setAttribute('aria-live', 'assertive');
        toast.setAttribute('aria-atomic', 'true');

        toast.innerHTML = `
          <div class="toast-body d-flex align-items-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
              class="icon icon-tabler me-2">
              <path d="${type === 'success' 
                ? 'M5 12l5 5l10 -10' 
                : 'M12 9v2m0 4v.01'}" />
            </svg>
            ${message}
            <button type="button" class="btn-close btn-close-white ms-auto me-0" data-bs-dismiss="toast" aria-label="Close"></button>
          </div>
        `;

        container.appendChild(toast);

        // Auto-remove after 5s
        setTimeout(() => {
          toast.classList.remove('show');
          setTimeout(() => toast.remove(), 150);
        }, 5000);
      }

      // Resend form handler
      const resendForm = document.getElementById('resend-form');
      const resendBtn = document.getElementById('resend-btn');
      const countdownTimer = document.getElementById('countdown-timer');
      const countdownEl = document.getElementById('countdown');

      if (resendForm) {
        resendForm.addEventListener('submit', function (e) {
          e.preventDefault();

          if (countdownActive) return;

          const originalHTML = resendBtn.innerHTML;
          resendBtn.disabled = true;
          resendBtn.innerHTML = `
            <span class="spinner-border spinner-border-sm me-2" role="status"></span>
            Sending...
          `;

          fetch(this.action, {
            method: 'POST',
            headers: {
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
              'Content-Type': 'application/json',
              'Accept': 'application/json'
            },
            fetch(this.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    // Don't set Content-Type — let browser set it with boundary
                },
                body: new FormData(this) // ✅ Correct
            })
          })
          .then(response => response.json())
          .then(data => {
            if (data.success || data.status) {
              showToast('Verification email sent successfully! Please check your inbox.');
              startCountdown();
            } else {
              throw new Error(data.message || 'Failed to send email.');
            }
          })
          .catch(error => {
            showToast(error.message || 'An error occurred. Please try again.', 'error');
          })
          .finally(() => {
            resendBtn.disabled = false;
            resendBtn.innerHTML = originalHTML;
          });
        });
      }

      // Countdown
      function startCountdown() {
        countdownActive = true;
        countdownSeconds = 60;
        countdownTimer.style.display = 'block';
        countdownEl.textContent = countdownSeconds;

        const timer = setInterval(() => {
          countdownSeconds--;
          countdownEl.textContent = countdownSeconds;

          if (countdownSeconds <= 0) {
            clearInterval(timer);
            countdownActive = false;
            countdownTimer.style.display = 'none';
          }
        }, 1000);
      }

      // Auto-check if verified (optional)
      function checkVerification() {
        fetch('/email/verification-status')
          .then(res => res.json())
          .then(data => {
            if (data.verified) {
              window.location.href = '{{ route('dashboard.index') }}';
            }
          })
          .catch(() => {});
      }

      // Start countdown if session message exists
      @if (session('status') === 'verification-link-sent')
        startCountdown();
      @endif

      // Check every 30s
      setInterval(checkVerification, 30000);
    });
  </script>
@endsection