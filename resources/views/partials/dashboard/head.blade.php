{{-- partials.dashboard.head --}}
{{-- <head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('page-title')</title>

  <!-- BEGIN PAGE LEVEL STYLES -->
  <link href="{{ asset('tabler/dist/dist/libs/jsvectormap/dist/jsvectormap.css?1759006247') }}" rel="stylesheet" />
  <!-- END PAGE LEVEL STYLES -->

  @if ($isRtl)
    <!-- BEGIN GLOBAL MANDATORY STYLES -->
    <link href="{{ asset('tabler/dist/dist/css/tabler.rtl.css?1759006247') }}" rel="stylesheet" />
    <!-- END GLOBAL MANDATORY STYLES -->
    <!-- BEGIN PLUGINS STYLES -->
    <link href="{{ asset('tabler/dist/dist/css/tabler-flags.rtl.css?1759006247" rel="stylesheet') }}" />
    <link href="{{ asset('tabler/dist/dist/css/tabler-socials.rtl.css?1759006247" rel="stylesheet') }}" />
    <link href="{{ asset('tabler/dist/dist/css/tabler-payments.rtl.css?1759006247" rel="stylesheet') }}" />
    <link href="{{ asset('tabler/dist/dist/css/tabler-vendors.rtl.css?1759006247" rel="stylesheet') }}" />
    <link href="{{ asset('tabler/dist/dist/css/tabler-marketing.rtl.css?1759006247" rel="stylesheet') }}" />
    <link href="{{ asset('tabler/dist/dist/css/tabler-themes.rtl.css?1759006247" rel="stylesheet') }}" />
    <!-- END PLUGINS STYLES -->
  @else
    <!-- BEGIN GLOBAL MANDATORY STYLES -->
    <link href="{{ asset('tabler/dist/dist/css/tabler.css?1759006247') }}" rel="stylesheet" />
    <!-- END GLOBAL MANDATORY STYLES -->
    <!-- BEGIN PLUGINS STYLES -->
    <link href="{{ asset('tabler/dist/dist/css/tabler-flags.css?1759006247') }}" rel="stylesheet" />
    <link href="{{ asset('tabler/dist/dist/css/tabler-socials.css?1759006247') }}" rel="stylesheet" />
    <link href="{{ asset('tabler/dist/dist/css/tabler-payments.css?1759006247') }}" rel="stylesheet" />
    <link href="{{ asset('tabler/dist/dist/css/tabler-vendors.css?1759006247') }}" rel="stylesheet" />
    <link href="{{ asset('tabler/dist/dist/css/tabler-marketing.css?1759006247') }}" rel="stylesheet" />
    <link href="{{ asset('tabler/dist/dist/css/tabler-themes.css?1759006247') }}" rel="stylesheet" />
    <!-- END PLUGINS STYLES -->
  @endif

  <!-- BEGIN DEMO STYLES -->
  <link href="{{ asset('tabler/dist/preview/css/demo.css?1759006247') }}" rel="stylesheet" />
  <!-- END DEMO STYLES -->
  <!-- BEGIN CUSTOM FONT -->
  <style>
    @import url("https://rsms.me/inter/inter.css");
  </style>
  <!-- END CUSTOM FONT -->
  @stack('css')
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

  <!-- BEGIN PAGE LEVEL STYLES -->
  @stack('page-styles')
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
  </style>

  @stack('css')
</head>