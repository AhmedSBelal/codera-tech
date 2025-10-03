{{-- layouts.guest --}}
<!doctype html>
<html lang="en" dir="ltr">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge" />
  @stack('meta')
  <!-- BEGIN GLOBAL MANDATORY STYLES -->
  <link href="./dist/css/tabler.css?1759006240" rel="stylesheet" />
  <!-- END GLOBAL MANDATORY STYLES -->
  <!-- BEGIN PLUGINS STYLES -->
  <link href="{{ asset('tabler/dist/dist/css/tabler.css?1759006247') }}" rel="stylesheet" />
  <link href="{{ asset('tabler/dist/dist/css/tabler-flags.css?1759006247') }}" rel="stylesheet" />
  <link href="{{ asset('tabler/dist/dist/css/tabler-socials.css?1759006247') }}" rel="stylesheet" />
  <link href="{{ asset('tabler/dist/dist/css/tabler-payments.css?1759006247') }}" rel="stylesheet" />
  <link href="{{ asset('tabler/dist/dist/css/tabler-vendors.css?1759006247') }}" rel="stylesheet" />
  <link href="{{ asset('tabler/dist/dist/css/tabler-marketing.css?1759006247') }}" rel="stylesheet" />
  <link href="{{ asset('tabler/dist/dist/css/tabler-themes.css?1759006247') }}" rel="stylesheet" />
  <!-- END PLUGINS STYLES -->
  <!-- BEGIN DEMO STYLES -->
  <link href="./preview/css/demo.css?1759006240" rel="stylesheet" />
  <!-- END DEMO STYLES -->
  <!-- BEGIN CUSTOM FONT -->
  <style>
    @import url("https://rsms.me/inter/inter.css");
  </style>
  <!-- END CUSTOM FONT -->
  <title>Codera Teck | @yield('page-title')</title>
  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="{{ asset('defaults/images/codera-logo.jpeg') }}">
  @stack('css')
</head>

<body>
  <!-- BEGIN GLOBAL THEME SCRIPT -->
  <script src="{{ asset('tabler/dist/dist/js/tabler-theme.min.js?1759006247') }}"></script>
  <!-- END GLOBAL THEME SCRIPT -->
  @include('sweetalert2::index')
  @yield('content')
  @include('partials.dashboard.theme-settings')
  <!-- BEGIN GLOBAL MANDATORY SCRIPTS -->
  <script src="{{ asset('tabler/dist/dist/js/tabler.min.js?1759006247') }}" defer></script>
  <!-- END GLOBAL MANDATORY SCRIPTS -->
  <!-- BEGIN DEMO SCRIPTS -->
  <script src="{{ asset('tabler/dist/preview/js/demo.min.js?1759006247') }}" defer></script>
  <!-- END DEMO SCRIPTS -->
  <!-- BEGIN PAGE SCRIPTS -->
  <script>
    /*
This script handles the theme settings offcanvas functionality
It saves the selected settings to localStorage and applies them to the document
It also updates the URL with the selected settings as query parameters
It also has a reset button to clear all settings and revert to default
This is just a demo script to show how to implement theme settings. You can modify it as needed.
*/
    document.addEventListener("DOMContentLoaded", function () {
      var themeConfig = {
        theme: "light",
        "theme-base": "gray",
        "theme-font": "sans-serif",
        "theme-primary": "blue",
        "theme-radius": "1",
      };
      var url = new URL(window.location);
      var form = document.getElementById("offcanvasSettings");
      var resetButton = document.getElementById("reset-changes");
      var checkItems = function () {
        for (var key in themeConfig) {
          var value = window.localStorage["tabler-" + key] || themeConfig[key];
          if (!!value) {
            var radios = form.querySelectorAll(`[name="${key}"]`);
            if (!!radios) {
              radios.forEach((radio) => {
                radio.checked = radio.value === value;
              });
            }
          }
        }
      };
      form.addEventListener("change", function (event) {
        var target = event.target,
          name = target.name,
          value = target.value;
        for (var key in themeConfig) {
          if (name === key) {
            document.documentElement.setAttribute("data-bs-" + key, value);
            window.localStorage.setItem("tabler-" + key, value);
            url.searchParams.set(key, value);
          }
        }
        window.history.pushState({}, "", url);
      });
      resetButton.addEventListener("click", function () {
        for (var key in themeConfig) {
          var value = themeConfig[key];
          document.documentElement.removeAttribute("data-bs-" + key);
          window.localStorage.removeItem("tabler-" + key);
          url.searchParams.delete(key);
        }
        checkItems();
        window.history.pushState({}, "", url);
      });
      checkItems();
    });
  </script>
  <!-- END PAGE SCRIPTS -->
</body>

</html>