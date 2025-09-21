@php
  use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
  $isRtl = LaravelLocalization::getCurrentLocaleDirection() === 'rtl';
@endphp
<!DOCTYPE html>
<html lang="{{ LaravelLocalization::getCurrentLocale() }}">

<head>
  @include('partials.dashboard.head')
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="hold-transition sidebar-mini layout-fixed {{ $isRtl ? 'rtl' : '' }}">
  @include('sweetalert2::index')
  <div class="wrapper">

    <!-- Preloader -->
    <div class="preloader flex-column justify-content-center align-items-center">
      {{-- dist/img/AdminLTELogo.png --}}
      <img class="animation__shake" src="{{ asset('defaults/images/codera-logo.jpeg') }}" alt="AdminLTELogo" height="60"
        width="60">
    </div>

    <!-- Navbar -->
    @include('partials.dashboard.navbar')
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    @include('partials.dashboard.sidebar')

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      @include('partials.dashboard.breadcrumbs')
      <!-- /.content-header -->

      <!-- Main content -->
      @yield('content')
      <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
    @include('partials.dashboard.footer')

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
      <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->
  </div>
  <!-- ./wrapper -->
  @include('partials.dashboard.scripts')
</body>

</html>