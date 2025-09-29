{{-- layouts.app --}}
@php
  use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
  $isRtl = LaravelLocalization::getCurrentLocaleDirection() === 'rtl';
@endphp
<!DOCTYPE html>
<html lang="{{ LaravelLocalization::getCurrentLocale() }}" dir="{{ LaravelLocalization::getCurrentLocaleDirection() }}">

<head>
  @vite(['resources/js/app.js'])
  @include('partials.dashboard.head')
</head>

<body class="hold-transition sidebar-mini layout-fixed {{ $isRtl ? 'rtl' : '' }}">
  @include('sweetalert2::index')

  <a href="#content" class="visually-hidden skip-link">{{ __('Skip to main content') }}</a>
    <!-- BEGIN GLOBAL THEME SCRIPT -->
    <script src="{{ asset('tabler/dist/dist/js/tabler-theme.min.js?1759006247') }}"></script>
    <!-- END GLOBAL THEME SCRIPT -->
    <div class="page">
      <!-- BEGIN NAVBAR  -->
      @include('partials.dashboard.navbar')
      <!-- END NAVBAR  -->
      <div class="page-wrapper">
        <!-- BEGIN PAGE HEADER -->
        @hasSection('page-header')
        <div class="page-header d-print-none">
          <div class="container-xl">
            <div class="row g-2 align-items-center">
              <div class="col">
                @hasSection('page-pretitle')
                <div class="page-pretitle">@yield('page-pretitle')</div>
                @endif
                <h1 class="page-title">@yield('page-title')</h1>
              </div>
              @hasSection('page-actions')
              <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                  @yield('page-actions')
                </div>
              </div>
              @endif
            </div>
          </div>
        </div>
        @endif
        <!-- END PAGE HEADER -->
        
        <!-- BEGIN PAGE BODY -->
        <div class="page-body">
          <div class="container-xl">
            <!-- BEGIN FLASH MESSAGES -->
            @if (session('success'))
              <div class="alert alert-success alert-dismissible fade show" role="alert">
                <div class="d-flex">
                  <div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                      <path d="M5 12l5 5l10 -10"/>
                    </svg>
                  </div>
                  <div>{{ session('success') }}</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            @endif

            @if (session('error'))
              <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <div class="d-flex">
                  <div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                      <path d="M10.24 3.957l-8.422 14.06a1.989 1.989 0 0 0 1.7 2.983h16.845a1.989 1.989 0 0 0 1.7 -2.983l-8.423 -14.06a1.989 1.989 0 0 0 -3.4 0z"/>
                      <path d="M12 9v4"/>
                      <path d="M12 17h.01"/>
                    </svg>
                  </div>
                  <div>{{ session('error') }}</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            @endif

            @if (session('warning'))
              <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <div class="d-flex">
                  <div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                      <path d="M10.24 3.957l-8.422 14.06a1.989 1.989 0 0 0 1.7 2.983h16.845a1.989 1.989 0 0 0 1.7 -2.983l-8.423 -14.06a1.989 1.989 0 0 0 -3.4 0z"/>
                      <path d="M12 9v4"/>
                      <path d="M12 17h.01"/>
                    </svg>
                  </div>
                  <div>{{ session('warning') }}</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            @endif
            <!-- END FLASH MESSAGES -->

            @yield('content')
          </div>
        </div>
        <!-- END PAGE BODY -->
        
        <!-- BEGIN FOOTER -->
        @include('partials.dashboard.footer')
        <!-- END FOOTER -->
      </div>
    </div>
    
    <!-- BEGIN THEME SETTINGS -->
    <div class="settings">
      <a
        href="#"
        class="btn btn-floating btn-icon btn-primary"
        data-bs-toggle="offcanvas"
        data-bs-target="#offcanvasSettings"
        aria-controls="offcanvasSettings"
        aria-label="{{ __('Theme Settings') }}"
      >
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
          <path d="M3 21v-4a4 4 0 1 1 4 4h-4"/>
          <path d="M21 3a16 16 0 0 0 -12.8 10.2"/>
          <path d="M21 3a16 16 0 0 1 -10.2 12.8"/>
          <path d="M10.6 9a9 9 0 0 1 4.4 4.4"/>
        </svg>
      </a>
      @include('partials.dashboard.theme-settings')
    </div>
    <!-- END THEME SETTINGS -->

    @include('partials.dashboard.scripts')
    @stack('js')
    {{-- Show SweetAlert for session messages --}}
    @if(session('success'))
      <script>
        document.addEventListener('DOMContentLoaded', function() {
          Swal.fire({
            icon: 'success',
            title: '{{ __("Success") }}',
            text: '{{ session("success") }}',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
          });
        });
      </script>
    @endif

    @if(session('error'))
      <script>
        document.addEventListener('DOMContentLoaded', function() {
          Swal.fire({
            icon: 'error',
            title: '{{ __("Error") }}',
            text: '{{ session("error") }}',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 5000,
            timerProgressBar: true
          });
        });
      </script>
    @endif

    @if(session('warning'))
      <script>
        document.addEventListener('DOMContentLoaded', function() {
          Swal.fire({
            icon: 'warning',
            title: '{{ __("Warning") }}',
            text: '{{ session("warning") }}',
            text: '{{ session("warning") }}',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true
          });
        });
      </script>
    @endif

    @if($errors->any())
      <script>
        document.addEventListener('DOMContentLoaded', function() {
          Swal.fire({
            icon: 'error',
            title: '{{ __("Validation Error") }}',
            html: '<ul style="text-align: left;">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>',
            confirmButtonText: '{{ __("OK") }}'
          });
        });
      </script>
    @endif
</body>

</html>