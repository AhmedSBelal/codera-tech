{{-- partials.dashboard.head --}}
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('page-title')</title>

<!-- Google Font: Source Sans Pro -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
<!-- Font Awesome -->
<link rel="stylesheet" href="{{ asset('AdminLTE-3.2.0/plugins/fontawesome-free/css/all.min.css') }}">
<!-- Ionicons -->
<link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
<!-- Tempusdominus Bootstrap 4 -->
<link rel="stylesheet"
  href="{{ asset('AdminLTE-3.2.0/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css') }}">
<!-- iCheck -->
<link rel="stylesheet" href="{{ asset('AdminLTE-3.2.0/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
<!-- JQVMap -->
<link rel="stylesheet" href="{{ asset('AdminLTE-3.2.0/plugins/jqvmap/jqvmap.min.css') }}">
<!-- Theme style -->
<link rel="stylesheet" href="{{ asset('AdminLTE-3.2.0/dist/css/adminlte.min.css') }}">
{{-- custom style --}}
<link rel="stylesheet" href="{{ asset('AdminLTE-3.2.0/dist/css/theme.css') }}">
<!-- overlayScrollbars -->
<link rel="stylesheet" href="{{ asset('AdminLTE-3.2.0/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
<!-- Daterange picker -->
<link rel="stylesheet" href="{{ asset('AdminLTE-3.2.0/plugins/daterangepicker/daterangepicker.css') }}">
<!-- summernote -->
<link rel="stylesheet" href="{{ asset('AdminLTE-3.2.0/plugins/summernote/summernote-bs4.min.css') }}">
<!-- fivacon -->
<link rel="icon" type="image/x-icon" href="{{ asset('defaults/images/codera-logo.jpeg') }}">
<!-- SweetAlert2 -->
<link rel="stylesheet" href="{{ asset('AdminLTE-3.2.0/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css') }}">
<!-- Add Toastr CSS in your head section -->
<link rel="stylesheet" href="{{ asset('AdminLTE-3.2.0/plugins/toastr/toastr.min.css') }}">
<style>
  /* Custom modal backdrop */
  .modal-backdrop {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 1040;
    display: none;
  }

  /* Ensure modal is above backdrop */
  .modal {
    z-index: 1050;
  }

  /* Ensure modal is hidden by default */
  .modal.fade {
    display: none;
  }

  /* Show modal when .show is added */
  .modal.show {
    display: block;
  }
</style>
<style>
  /* Preloader Styling */
  .preloader {
    background-color: var(--background) !important;
    color: var(--foreground) !important;
  }

  /* لو عايز تأثير خاص للصورة نفسها */
  .preloader img {
    border-radius: 50%; /* لو حابب تخليها دايرة */
    box-shadow: var(--tech-glow); /* يديها جلو بنفس التوكين بتاعك */
  }                                                                 
</style>
@stack('css')