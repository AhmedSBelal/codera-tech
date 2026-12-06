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

  <!-- BEGIN PAGE LEVEL STYLES -->
  @stack('css')
  <!-- END PAGE LEVEL STYLES -->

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

    /* ===== ✅ Global Toast Stacking System ===== */
    .swal2-container.swal2-bottom-end {
      display: flex !important;
      flex-direction: column-reverse !important;
      align-items: flex-end !important;
      padding: 0 1.5rem 1.5rem 0 !important;
      z-index: 9999 !important;
    }

    .swal2-container.swal2-bottom-left {
      display: flex !important;
      flex-direction: column-reverse !important;
      align-items: flex-start !important;
      padding: 0 0 1.5rem 1.5rem !important;
      z-index: 9999 !important;
    }

    .swal2-container.swal2-bottom-end > .swal2-toast,
    .swal2-container.swal2-bottom-left > .swal2-toast {
      margin: 0.5em 0 !important;
      animation: slideInToast 0.3s ease-out;
    }

    @keyframes slideInToast {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .installment-toast {
      background: #ffffff !important;
      border: 1px solid #e2e8f0 !important;
      border-radius: 10px !important;
      box-shadow: 0 8px 24px rgba(15, 23, 42, 0.12) !important;
      padding: 14px 18px !important;
      min-width: 320px !important;
      max-width: 440px !important;
      width: auto !important;
      margin: 0 !important;
      overflow: hidden !important;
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

    .swal2-toast .swal2-success { border-color: #2fb344 !important; }
    .swal2-toast .swal2-error   { border-color: #d63939 !important; }
    .swal2-toast .swal2-warning { border-color: #f76b15 !important; }
    .swal2-toast .swal2-info    { border-color: #206bc4 !important; }


    @media (max-width: 989px) {
      .logo-visible-above-990 {
        display: none !important;
      }
    }
  </style>

</head> --}}


{{-- partials.dashboard.head --}}
<head>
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
</style>

  <!-- BEGIN PAGE LEVEL STYLES (بعد الـ global عشان يقدر يعمل override) -->
  @stack('css')
  <!-- END PAGE LEVEL STYLES -->

</head>