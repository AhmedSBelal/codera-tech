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

    .skip-link:focus {
        top: 0;
    }

    .btn.loading {
        pointer-events: none;
    }

    @media (max-width: 989px) {
        .logo-visible-above-990 {
            display: none !important;
        }
    }

    /* ---------- Alerts ---------- */
    .alert {
        border-inline-start: 4px solid var(--alert-accent, currentColor);
    }

    .alert-success {
        --alert-accent: var(--tblr-success);
    }

    .alert-danger {
        --alert-accent: var(--tblr-danger);
    }

    .alert-warning {
        --alert-accent: var(--tblr-warning);
    }

    .alert-info {
        --alert-accent: var(--tblr-info);
    }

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

    .swal2-container .swal2-title {
        color: var(--swal-title) !important;
    }

    .swal2-container .swal2-html-container {
        color: var(--swal-text) !important;
    }

    .swal2-input,
    .swal2-textarea,
    .swal2-select {
        background: var(--swal-input-bg);
        color: var(--swal-text);
        border: 1px solid var(--swal-input-border);
    }

    .swal2-input::placeholder,
    .swal2-textarea::placeholder {
        color: var(--swal-muted);
    }

    .swal2-input:focus,
    .swal2-textarea:focus {
        border-color: var(--tblr-primary);
        box-shadow: 0 0 0 3px rgba(var(--tblr-primary-rgb), .25);
    }

    .swal2-validation-message {
        background: var(--swal-input-bg);
        color: var(--tblr-danger);
    }

    .swal2-footer {
        border-top-color: var(--swal-border);
    }

    .swal2-close {
        color: var(--swal-muted);
    }

    .swal2-close:hover {
        color: var(--swal-title);
    }

    /* ---------- Toast فقط ---------- */
    /* الـ container مايحجبش الـ clicks (مهم للـ close button) */
    .swal2-container.swal2-toast-shown {
        pointer-events: none !important;
        background: transparent !important;
    }

    .swal2-container.swal2-toast-shown .swal2-toast {
        pointer-events: auto !important;
        margin: .4em 0 !important;
        /* مسافة بين الـ toasts المتكدسة */
    }

    .swal2-popup.swal2-toast {
        border-radius: 10px;
        padding: 14px 18px;
        min-width: 320px;
        max-width: 440px;
    }

    .swal2-toast .swal2-title {
        font-size: 1rem;
        font-weight: 700;
    }

    .swal2-toast .swal2-html-container {
        font-size: .95rem;
        font-weight: 500;
        line-height: 1.5;
        margin-top: 2px;
    }

    .swal2-toast .swal2-close {
        top: .25rem;
        inset-inline-end: .5rem;
    }

    .swal2-toast .swal2-timer-progress-bar {
        background: var(--tblr-primary);
        height: 3px;
    }

    /* Icons */
    .swal2-toast .swal2-icon.swal2-success [class^='swal2-success-circular-line'],
    .swal2-toast .swal2-icon.swal2-success .swal2-success-fix {
        background: var(--swal-bg) !important;
    }

    .swal2-toast .swal2-success {
        border-color: var(--tblr-success);
    }

    .swal2-toast .swal2-error {
        border-color: var(--tblr-danger);
    }

    .swal2-toast .swal2-warning {
        border-color: var(--tblr-warning);
    }

    .swal2-toast .swal2-info {
        border-color: var(--tblr-info);
    }


    /* ---------- Theme settings button: opposite side of the sidebar ---------- */
    .settings .btn-floating {
        position: fixed !important;
        bottom: 1.5rem !important;
        z-index: 1030;
        inset-inline-start: auto !important;
        inset-inline-end: auto !important;
    }

    /* English (LTR): sidebar on the left → button on the right */
    html[dir="ltr"] .settings .btn-floating {
        left: auto !important;
        right: 1.5rem !important;
    }

    /* Arabic (RTL): sidebar on the right → button on the left */
    html[dir="rtl"] .settings .btn-floating {
        right: auto !important;
        left: 1.5rem !important;
    }
</style>

<!-- BEGIN PAGE LEVEL STYLES (بعد الـ global عشان يقدر يعمل override) -->
@stack('css')
<!-- END PAGE LEVEL STYLES -->
