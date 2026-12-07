{{-- partials.dashboard.head --}}
{{-- <head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge" />
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>@yield('page-title', config('app.name', 'Dashboard'))</title>
  <meta name="description" content="@yield('page-description', 'Dashboard Application')">

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="{{ asset('defaults/images/codera-logo.jpeg') }}">

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />

  @if ($isRtl)
    <!-- RTL STYLES -->
    <link href="{{ asset('tabler/dist/dist/css/tabler.rtl.css?1759006247') }}" rel="stylesheet" />
    <link href="{{ asset('tabler/dist/dist/css/tabler-flags.rtl.css?1759006247') }}" rel="stylesheet" />
    <link href="{{ asset('tabler/dist/dist/css/tabler-socials.rtl.css?1759006247') }}" rel="stylesheet" />
    <link href="{{ asset('tabler/dist/dist/css/tabler-payments.rtl.css?1759006247') }}" rel="stylesheet" />
    <link href="{{ asset('tabler/dist/dist/css/tabler-vendors.rtl.css?1759006247') }}" rel="stylesheet" />
    <link href="{{ asset('tabler/dist/dist/css/tabler-marketing.rtl.css?1759006247') }}" rel="stylesheet" />
    <link href="{{ asset('tabler/dist/dist/css/tabler-themes.rtl.css?1759006247') }}" rel="stylesheet" />
  @else
    <!-- LTR STYLES -->
    <link href="{{ asset('tabler/dist/dist/css/tabler.css?1759006247') }}" rel="stylesheet" />
    <link href="{{ asset('tabler/dist/dist/css/tabler-flags.css?1759006247') }}" rel="stylesheet" />
    <link href="{{ asset('tabler/dist/dist/css/tabler-socials.css?1759006247') }}" rel="stylesheet" />
    <link href="{{ asset('tabler/dist/dist/css/tabler-payments.css?1759006247') }}" rel="stylesheet" />
    <link href="{{ asset('tabler/dist/dist/css/tabler-vendors.css?1759006247') }}" rel="stylesheet" />
    <link href="{{ asset('tabler/dist/dist/css/tabler-marketing.css?1759006247') }}" rel="stylesheet" />
    <link href="{{ asset('tabler/dist/dist/css/tabler-themes.css?1759006247') }}" rel="stylesheet" />
  @endif

  <!-- Vector Map CSS -->
  <link href="{{ asset('tabler/dist/dist/libs/jsvectormap/dist/jsvectormap.css?1759006247') }}" rel="stylesheet" />

<!-- Custom CSS -->
<style>
    :root {
      --tblr-font-sans-serif: "Inter", -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
    }

    body {
      font-feature-settings: "cv03", "cv04", "cv11";
    }

    /* Custom improvements */
    .page-wrapper {
      min-height: calc(100vh - 3.5rem);
    }

    .skip-link {
      position: absolute;
      top: -40px;
      left: 6px;
      background: var(--tblr-primary);
      color: white;
      padding: 8px;
      text-decoration: none;
      border-radius: 0 0 4px 4px;
      z-index: 1000;
      transition: top 0.3s;
    }

    .skip-link:focus {
      top: 0;
    }

    /* Loading states */
    .btn.loading {
      pointer-events: none;
    }

    /* Custom alert styles */
    .alert {
      border-left: 4px solid;
    }

    .alert-success {
      border-left-color: var(--tblr-success);
    }

    .alert-danger {
      border-left-color: var(--tblr-danger);
    }

    .alert-warning {
      border-left-color: var(--tblr-warning);
    }

    .alert-info {
      border-left-color: var(--tblr-info);
    }

    /* =========================================================
       ✅ Global Toast System — Styling فقط (بدون positioning)
       SweetAlert2 بيدير الـ position / animation / stacking بنفسه
       ========================================================= */

    /* 1) الـ container مش يحجب الـ clicks (مهم للـ close button) */
    .swal2-container.swal2-toast-shown {
      pointer-events: none !important;
      background: transparent !important;
    }
    .swal2-container.swal2-toast-shown .swal2-toast {
      pointer-events: auto !important;
    }

    /* 2) مسافة بين الـ toasts المتكدسة */
    .swal2-container.swal2-toast-shown .swal2-toast {
      margin: 0.4em 0 !important;
    }

    /* 3) Toast Box — Styling فقط */
    .installment-toast {
      background: #ffffff !important;
      border: 1px solid #e2e8f0 !important;
      border-radius: 10px !important;
      box-shadow: 0 8px 24px rgba(15, 23, 42, 0.12) !important;
      padding: 14px 18px !important;
      min-width: 320px !important;
      max-width: 440px !important;
    }
    .installment-toast-title {
      color: #0f172a !important;
      font-size: 1rem !important;
      font-weight: 700 !important;
    }
    .installment-toast-content {
      color: #475569 !important;
      font-size: 0.95rem !important;
      font-weight: 500 !important;
      line-height: 1.5 !important;
      margin-top: 2px !important;
    }
    .installment-toast-close {
      color: #64748b !important;
      top: 0.25rem !important;
      inset-inline-end: 0.5rem !important;
    }
    .installment-toast-close:hover {
      color: #0f172a !important;
    }
    .installment-toast-progress {
      background: #206bc4 !important;
      height: 3px !important;
    }

    /* 4) Dark Mode */
    [data-bs-theme="dark"] .installment-toast {
      background: #1e293b !important;
      border: 1px solid #334155 !important;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.45) !important;
    }
    [data-bs-theme="dark"] .installment-toast-title {
      color: #f8fafc !important;
    }
    [data-bs-theme="dark"] .installment-toast-content {
      color: #e2e8f0 !important;
    }
    [data-bs-theme="dark"] .installment-toast-close {
      color: #94a3b8 !important;
    }
    [data-bs-theme="dark"] .installment-toast-close:hover {
      color: #f8fafc !important;
    }

    /* 5) Icons */
    .swal2-toast .swal2-success { border-color: #2fb344 !important; }
    .swal2-toast .swal2-error   { border-color: #d63939 !important; }
    .swal2-toast .swal2-warning { border-color: #f76b15 !important; }
    .swal2-toast .swal2-info    { border-color: #206bc4 !important; }

    @media (max-width: 989px) {
      .logo-visible-above-990 {
        display: none !important;
      }
    }


    /* SweetAlert2 dark mode — يتبع data-bs-theme بتاع Tabler */
[data-bs-theme="dark"] .swal2-popup {
    background: #182433;          /* نفس لون الكروت عندك، عدّله لو مختلف */
    color: #e6e8eb;
    border: 1px solid rgba(255, 255, 255, .08);
}

[data-bs-theme="dark"] .swal2-title,
[data-bs-theme="dark"] .swal2-html-container {
    color: #e6e8eb;
}

[data-bs-theme="dark"] .swal2-input,
[data-bs-theme="dark"] .swal2-textarea,
[data-bs-theme="dark"] .swal2-select {
    background: #111827;
    color: #e6e8eb;
    border: 1px solid rgba(255, 255, 255, .15);
}

[data-bs-theme="dark"] .swal2-input::placeholder,
[data-bs-theme="dark"] .swal2-textarea::placeholder {
    color: #8b95a5;
}

[data-bs-theme="dark"] .swal2-input:focus,
[data-bs-theme="dark"] .swal2-textarea:focus {
    border-color: #6366f1;
    box-shadow: 0 0 0 3px rgba(99, 102, 241, .25);
}

[data-bs-theme="dark"] .swal2-validation-message {
    background: #111827;
    color: #f87171;
}

[data-bs-theme="dark"] .swal2-footer {
    border-top-color: rgba(255, 255, 255, .08);
}

[data-bs-theme="dark"] .swal2-timer-progress-bar {
    background: rgba(255, 255, 255, .3);
}

</style>

  <!-- BEGIN PAGE LEVEL STYLES (بعد الـ global عشان يقدر يعمل override) -->
  @stack('css')
  <!-- END PAGE LEVEL STYLES -->

</head> --}}




{{-- partials.dashboard.head --}}
@php
    // غيّر الرقم ده (أو اربطه بـ config) كل ما تعدل في ملفات الـ CSS عشان المتصفح يحدّث الـ cache
    $v = config('app.asset_version', '1759006247');
    $rtl = $isRtl ? '.rtl' : '';
@endphp
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>@yield('page-title', config('app.name', 'Dashboard'))</title>
  <meta name="description" content="@yield('page-description', 'Dashboard Application')">

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="{{ asset('defaults/images/codera-logo.jpeg') }}">

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />

  <!-- Tabler (RTL / LTR تلقائي) -->
  <link href="{{ asset("tabler/dist/dist/css/tabler{$rtl}.css?{$v}") }}" rel="stylesheet" />
  <link href="{{ asset("tabler/dist/dist/css/tabler-vendors{$rtl}.css?{$v}") }}" rel="stylesheet" />
  <link href="{{ asset("tabler/dist/dist/css/tabler-themes{$rtl}.css?{$v}") }}" rel="stylesheet" />

  {{-- ملفات اختيارية: فعّلها بس لو بتستخدمها فعلاً في أي صفحة --}}
  {{--
  <link href="{{ asset("tabler/dist/dist/css/tabler-flags{$rtl}.css?{$v}") }}" rel="stylesheet" />
  <link href="{{ asset("tabler/dist/dist/css/tabler-socials{$rtl}.css?{$v}") }}" rel="stylesheet" />
  <link href="{{ asset("tabler/dist/dist/css/tabler-payments{$rtl}.css?{$v}") }}" rel="stylesheet" />
  <link href="{{ asset("tabler/dist/dist/css/tabler-marketing{$rtl}.css?{$v}") }}" rel="stylesheet" />
  --}}

  <!-- Vector Map CSS -->
  <link href="{{ asset("tabler/dist/dist/libs/jsvectormap/dist/jsvectormap.css?{$v}") }}" rel="stylesheet" />

  <!-- Custom CSS -->
  <style>
    :root {
      --tblr-font-sans-serif: "Inter", -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;

      /* SweetAlert2 — Light */
      --swal-bg: #ffffff;
      --swal-border: #e2e8f0;
      --swal-title: #0f172a;
      --swal-text: #475569;
      --swal-muted: #64748b;
      --swal-input-bg: #ffffff;
      --swal-input-border: #cbd5e1;
      --swal-shadow: 0 8px 24px rgba(15, 23, 42, .12);
    }

    /* SweetAlert2 — Dark (يتبع data-bs-theme بتاع Tabler) */
    [data-bs-theme="dark"] {
      --swal-bg: #1e293b;
      --swal-border: #334155;
      --swal-title: #f8fafc;
      --swal-text: #e2e8f0;
      --swal-muted: #94a3b8;
      --swal-input-bg: #111827;
      --swal-input-border: rgba(255, 255, 255, .15);
      --swal-shadow: 0 8px 24px rgba(0, 0, 0, .45);
    }

    body {
      font-feature-settings: "cv03", "cv04", "cv11";
    }

    /* ---------- Layout helpers ---------- */
    .page-wrapper {
      min-height: calc(100vh - 3.5rem);
    }

    .skip-link {
      position: absolute;
      top: -40px;
      inset-inline-start: 6px;
      background: var(--tblr-primary);
      color: #fff;
      padding: 8px;
      text-decoration: none;
      border-radius: 0 0 4px 4px;
      z-index: 1000;
      transition: top .3s;
    }
    .skip-link:focus { top: 0; }

    .btn.loading { pointer-events: none; }

    @media (max-width: 989px) {
      .logo-visible-above-990 { display: none !important; }
    }

    /* ---------- Alerts ---------- */
    .alert { border-inline-start: 4px solid var(--alert-accent, currentColor); }
    .alert-success { --alert-accent: var(--tblr-success); }
    .alert-danger  { --alert-accent: var(--tblr-danger); }
    .alert-warning { --alert-accent: var(--tblr-warning); }
    .alert-info    { --alert-accent: var(--tblr-info); }

    /* =========================================================
       SweetAlert2 — Popup + Toast (نفس الألوان من متغيرات واحدة)
       ========================================================= */
    /* !important هنا لأن ملف SweetAlert2 (أو الـ theme بتاعه) بيتحمل بعدنا بـ specificity أعلى */
    .swal2-container .swal2-popup,
    .swal2-container .swal2-popup.swal2-toast {
      background: var(--swal-bg) !important;
      color: var(--swal-text) !important;
      border: 1px solid var(--swal-border) !important;
      box-shadow: var(--swal-shadow) !important;
    }
    .swal2-container .swal2-title { color: var(--swal-title) !important; }
    .swal2-container .swal2-html-container { color: var(--swal-text) !important; }

    .swal2-input,
    .swal2-textarea,
    .swal2-select {
      background: var(--swal-input-bg);
      color: var(--swal-text);
      border: 1px solid var(--swal-input-border);
    }
    .swal2-input::placeholder,
    .swal2-textarea::placeholder { color: var(--swal-muted); }
    .swal2-input:focus,
    .swal2-textarea:focus {
      border-color: var(--tblr-primary);
      box-shadow: 0 0 0 3px rgba(var(--tblr-primary-rgb), .25);
    }

    .swal2-validation-message {
      background: var(--swal-input-bg);
      color: var(--tblr-danger);
    }
    .swal2-footer { border-top-color: var(--swal-border); }
    .swal2-close { color: var(--swal-muted); }
    .swal2-close:hover { color: var(--swal-title); }

    /* ---------- Toast فقط ---------- */
    /* الـ container مايحجبش الـ clicks (مهم للـ close button) */
    .swal2-container.swal2-toast-shown {
      pointer-events: none !important;
      background: transparent !important;
    }
    .swal2-container.swal2-toast-shown .swal2-toast {
      pointer-events: auto !important;
      margin: .4em 0 !important; /* مسافة بين الـ toasts المتكدسة */
    }

    .swal2-popup.swal2-toast {
      border-radius: 10px;
      padding: 14px 18px;
      min-width: 320px;
      max-width: 440px;
    }
    .swal2-toast .swal2-title { font-size: 1rem; font-weight: 700; }
    .swal2-toast .swal2-html-container {
      font-size: .95rem;
      font-weight: 500;
      line-height: 1.5;
      margin-top: 2px;
    }
    .swal2-toast .swal2-close { top: .25rem; inset-inline-end: .5rem; }
    .swal2-toast .swal2-timer-progress-bar {
      background: var(--tblr-primary);
      height: 3px;
    }

    /* Icons */
    .swal2-toast .swal2-icon.swal2-success [class^='swal2-success-circular-line'],
    .swal2-toast .swal2-icon.swal2-success .swal2-success-fix {
      background: var(--swal-bg) !important;
    }
    .swal2-toast .swal2-success { border-color: var(--tblr-success); }
    .swal2-toast .swal2-error   { border-color: var(--tblr-danger); }
    .swal2-toast .swal2-warning { border-color: var(--tblr-warning); }
    .swal2-toast .swal2-info    { border-color: var(--tblr-info); }
  </style>

  <!-- BEGIN PAGE LEVEL STYLES (بعد الـ global عشان يقدر يعمل override) -->
  @stack('css')
  <!-- END PAGE LEVEL STYLES -->