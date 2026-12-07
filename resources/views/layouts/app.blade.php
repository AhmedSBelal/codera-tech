{{-- layouts.app --}}
{{-- @php
  use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
  $isRtl = LaravelLocalization::getCurrentLocaleDirection() === 'rtl';
@endphp
<!DOCTYPE html>
<html lang="{{ LaravelLocalization::getCurrentLocale() }}" dir="{{ LaravelLocalization::getCurrentLocaleDirection() }}">

<head>
  @vite(['resources/js/app.js'])
  @include('partials.dashboard.head')
</head>

  <body class="layout-fluid {{ $isRtl ? 'rtl' : '' }}"></body>
  @include('sweetalert2::index')

  <!-- BEGIN GLOBAL THEME SCRIPT -->
  <script src="{{ asset('tabler/dist/dist/js/tabler-theme.min.js?1759006247') }}"></script>
  <!-- END GLOBAL THEME SCRIPT -->
  <div class="page">
    <!-- BEGIN NAVBAR  -->
    @include('partials.dashboard.navbar')
    <!-- END NAVBAR  -->
    <!--  BEGIN SIDEBAR  -->
    @include('partials.dashboard.sidebar')
    <!--  END SIDEBAR  -->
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
    <a href="#" class="btn btn-floating btn-icon btn-primary" data-bs-toggle="offcanvas"
      data-bs-target="#offcanvasSettings" aria-controls="offcanvasSettings" aria-label="{{ __('Theme Settings') }}">
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
        <path d="M3 21v-4a4 4 0 1 1 4 4h-4" />
        <path d="M21 3a16 16 0 0 0 -12.8 10.2" />
        <path d="M21 3a16 16 0 0 1 -10.2 12.8" />
        <path d="M10.6 9a9 9 0 0 1 4.4 4.4" />
      </svg>
    </a>
    @include('partials.dashboard.theme-settings')
  </div>
  <!-- END THEME SETTINGS -->

  @include('partials.dashboard.scripts')
  @stack('js')
  <!-- Show SweetAlert for session messages -->
  @if(session('success'))
    <script>
      document.addEventListener('DOMContentLoaded', function () {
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
      document.addEventListener('DOMContentLoaded', function () {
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
      document.addEventListener('DOMContentLoaded', function () {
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
      document.addEventListener('DOMContentLoaded', function () {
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

</html> --}}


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

<body class="layout-fluid {{ $isRtl ? 'rtl' : '' }}">
  @include('sweetalert2::index')

  <!-- BEGIN GLOBAL THEME SCRIPT -->
  <script src="{{ asset('tabler/dist/dist/js/tabler-theme.min.js?1759006247') }}"></script>
  <!-- END GLOBAL THEME SCRIPT -->

  <div class="page">
    <!-- BEGIN NAVBAR  -->
    @include('partials.dashboard.navbar')
    <!-- END NAVBAR  -->
    <!--  BEGIN SIDEBAR  -->
    @include('partials.dashboard.sidebar')
    <!--  END SIDEBAR  -->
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
    <a href="#" class="btn btn-floating btn-icon btn-primary" data-bs-toggle="offcanvas"
      data-bs-target="#offcanvasSettings" aria-controls="offcanvasSettings" aria-label="{{ __('Theme Settings') }}">
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
        <path d="M3 21v-4a4 4 0 1 1 4 4h-4" />
        <path d="M21 3a16 16 0 0 0 -12.8 10.2" />
        <path d="M21 3a16 16 0 0 1 -10.2 12.8" />
        <path d="M10.6 9a9 9 0 0 1 4.4 4.4" />
      </svg>
    </a>
    @include('partials.dashboard.theme-settings')
  </div>
  <!-- END THEME SETTINGS -->

  @include('partials.dashboard.scripts')

  {{-- Global Toast Helper (متاح لكل الصفحات) --}}
  <script>
    window.showToast = function (type, title, text = '', options = {}) {
      const config = {
        toast: true,
        position: "{{ app()->getLocale() === 'ar' ? 'bottom-left' : 'bottom-right' }}",
        showConfirmButton: false,
        showCloseButton: true,
        timer: type === 'error' ? 0 : 5000,
        timerProgressBar: type !== 'error',
        width: 'auto',
        padding: '0.75em',
        title: title,
        text: text,
        // اسماء الـ keys دي هي بتاعت SweetAlert2 v11 (content → htmlContainer, progressbar → timerProgressBar)
        customClass: {
          popup: 'app-toast',
          title: 'app-toast-title',
          htmlContainer: 'app-toast-content',
          closeButton: 'app-toast-close',
          timerProgressBar: 'app-toast-progress',
        },
        ...options,
      };

      if (['success', 'error', 'warning', 'info'].includes(type)) {
        config.icon = type;
      }

      return Swal.fire(config);
    };
  </script>

  {{-- Session Messages as Stacked Toasts --}}
  @if(session('success') || session('error') || session('warning') || session('info'))
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const messages = [
        @if(session('success'))
          { type: 'success', title: @json(__('dashboard.common.success')), text: @json(session('success')) },
        @endif
        @if(session('error'))
          { type: 'error', title: @json(__('dashboard.common.error')), text: @json(session('error')) },
        @endif
        @if(session('warning'))
          { type: 'warning', title: @json(__('dashboard.common.warning')), text: @json(session('warning')) },
        @endif
        @if(session('info'))
          { type: 'info', title: @json(__('dashboard.common.info')), text: @json(session('info')) },
        @endif
      ];

      messages.forEach((msg, idx) => {
        setTimeout(() => showToast(msg.type, msg.title, msg.text), idx * 300);
      });
    });
  </script>
  @endif

  {{-- Validation Errors as Stacked Toasts --}}
  @if($errors->any())
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const serverErrors = @json($errors->all());
      const serverTitle = @json(__('dashboard.common.validation_error'));

      serverErrors.forEach((msg, idx) => {
        setTimeout(() => {
          showToast('error', idx === 0 ? serverTitle : '', msg, { timer: 0 });
        }, idx * 250);
      });

      // تظليل الحقول الغلط (بيدعم أسماء زي items.0.name → items[0][name])
      const errorFields = @json(array_keys($errors->getMessages()));
      errorFields.forEach(field => {
        const parts = field.split('.');
        const base = parts[0];
        const bracketed = base + parts.slice(1).map(p => `[${p}]`).join('');
        [bracketed, bracketed + '[]', field].forEach(name => {
          document.querySelectorAll(`[name="${CSS.escape(name)}"]`)
            .forEach(el => el.classList.add('is-invalid'));
        });
      });
    });
  </script>
  @endif

  @stack('js')
</body>

</html>