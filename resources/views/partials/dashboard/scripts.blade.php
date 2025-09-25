{{-- partials.dashboard.scripts --}}
<!-- jQuery -->
<script src="{{ asset('AdminLTE-3.2.0/plugins/jquery/jquery.min.js') }}"></script>
<!-- jQuery UI 1.11.4 -->
<script src="{{ asset('AdminLTE-3.2.0/plugins/jquery-ui/jquery-ui.min.js') }}"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="{{ asset('AdminLTE-3.2.0/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- ChartJS -->
<script src="{{ asset('AdminLTE-3.2.0/plugins/chart.js/Chart.min.js') }}"></script>
<!-- Sparkline -->
<script src="{{ asset('AdminLTE-3.2.0/plugins/sparklines/sparkline.js') }}"></script>
<!-- JQVMap -->
<script src="{{ asset('AdminLTE-3.2.0/plugins/jqvmap/jquery.vmap.min.js') }}"></script>
<script src="{{ asset('AdminLTE-3.2.0/plugins/jqvmap/maps/jquery.vmap.usa.js') }}"></script>
<!-- jQuery Knob Chart -->
<script src="{{ asset('AdminLTE-3.2.0/plugins/jquery-knob/jquery.knob.min.js') }}"></script>
<!-- daterangepicker -->
<script src="{{ asset('AdminLTE-3.2.0/plugins/moment/moment.min.js') }}"></script>
<script src="{{ asset('AdminLTE-3.2.0/plugins/daterangepicker/daterangepicker.js') }}"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="{{ asset('AdminLTE-3.2.0/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
<!-- Summernote -->
<script src="{{ asset('AdminLTE-3.2.0/plugins/summernote/summernote-bs4.min.js') }}"></script>
<!-- overlayScrollbars -->
<script src="{{ asset('AdminLTE-3.2.0/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
<!-- AdminLTE App -->
<script src="{{ asset('AdminLTE-3.2.0/dist/js/adminlte.js') }}"></script>
<!-- SweetAlert2 -->
<script src="{{ asset('AdminLTE-3.2.0/plugins/sweetalert2/sweetalert2.min.js') }}"></script>
<!-- Toastr -->
<script src="{{ asset('AdminLTE-3.2.0/plugins/toastr/toastr.min.js') }}"></script>

<script>
  $(document).ready(function () {
    // Check if jQuery is loaded
    if (typeof jQuery === 'undefined') {
      console.error('jQuery is not loaded.');
      return;
    }

    // Check if Bootstrap modal is available
    if (typeof $.fn.modal === 'undefined') {
      console.error('Bootstrap JavaScript is not loaded.');
      return;
    }

    // Debug modal open
    $('#logoutModal').on('show.bs.modal', function () {
      console.log('Logout modal is opening');
    });

    // Debug form submission
    $('#logoutForm').on('submit', function () {
      console.log('Form is submitting');
      return true;
    });
  });
  
  $(document).ready(function () {
    $('#confirmLogoutBtn').on('click', function () {
      console.log('Logout button clicked');
      $('#logoutForm').submit();
    });
    $('.btn-secondary').on('click', function () {
      console.log('Cancel button clicked');
      $('#logoutModal').modal('hide');
    });
  });
</script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
      const themeToggle = document.getElementById('theme-toggle');
      const themeIcon = document.getElementById('theme-icon');
      const body = document.body;
      const navbar = document.querySelector('.navbar');

      // Check for saved theme preference or default to 'light'
      const currentTheme = localStorage.getItem('theme') || 'light';
      
      // Apply the saved theme on page load
      if (currentTheme === 'dark') {
          body.classList.add('dark-mode');
          navbar.classList.remove('navbar-white', 'navbar-light');
          navbar.classList.add('navbar-dark');
          themeIcon.classList.remove('fa-sun');
          themeIcon.classList.add('fa-moon');
      }

      // Theme toggle functionality
      themeToggle.addEventListener('click', function(e) {
          e.preventDefault();
          
          // Toggle dark mode class on body
          body.classList.toggle('dark-mode');
          
          // Toggle navbar classes
          if (body.classList.contains('dark-mode')) {
              // Switch to dark mode
              navbar.classList.remove('navbar-white', 'navbar-light');
              navbar.classList.add('navbar-dark');
              themeIcon.classList.remove('fa-sun');
              themeIcon.classList.add('fa-moon');
              localStorage.setItem('theme', 'dark');
          } else {
              // Switch to light mode
              navbar.classList.remove('navbar-dark');
              navbar.classList.add('navbar-white', 'navbar-light');
              themeIcon.classList.remove('fa-moon');
              themeIcon.classList.add('fa-sun');
              localStorage.setItem('theme', 'light');
          }
      });
  });
</script>

<script>
  // Global AJAX setup for CSRF token
  $.ajaxSetup({
      headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
  });

  // Configure Toastr globally
  if (typeof toastr !== 'undefined') {
      toastr.options = {
          closeButton: true,
          debug: false,
          newestOnTop: true,
          progressBar: true,
          positionClass: "toast-top-right",
          preventDuplicates: false,
          onclick: null,
          showDuration: "300",
          hideDuration: "1000",
          timeOut: "5000",
          extendedTimeOut: "1000",
          showEasing: "swing",
          hideEasing: "linear",
          showMethod: "fadeIn",
          hideMethod: "fadeOut"
      };
  }

  // SINGLE EmailUtils definition - Remove the duplicate
  window.EmailUtils = {
      showSuccess: function(message, title = 'Success') {
          console.log('EmailUtils.showSuccess called:', message); // Debug log
          if (typeof toastr !== 'undefined') {
              toastr.success(message, title);
          } else if (typeof Swal !== 'undefined') {
              Swal.fire({
                  toast: true,
                  position: 'top-end',
                  icon: 'success',
                  title: message,
                  showConfirmButton: false,
                  timer: 3000,
                  timerProgressBar: true
              });
          } else {
              alert(title + ': ' + message);
          }
      },
      
      showError: function(message, title = 'Error') {
          console.log('EmailUtils.showError called:', message); // Debug log
          if (typeof toastr !== 'undefined') {
              toastr.error(message, title);
          } else if (typeof Swal !== 'undefined') {
              Swal.fire({
                  toast: true,
                  position: 'top-end',
                  icon: 'error',
                  title: message,
                  showConfirmButton: false,
                  timer: 5000,
                  timerProgressBar: true
              });
          } else {
              alert(title + ': ' + message);
          }
      },
      
      showWarning: function(message, title = 'Warning') {
          if (typeof toastr !== 'undefined') {
              toastr.warning(message, title);
          } else {
              alert(title + ': ' + message);
          }
      },
      
      isValidEmail: function(email) {
          const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
          return re.test(email);
      },

      formatError: function(xhr) {
          let message = 'An unexpected error occurred.';
          
          try {
              if (xhr.responseJSON) {
                  const response = xhr.responseJSON;
                  
                  if (response.message) {
                      message = response.message;
                  } else if (response.errors) {
                      const errors = Object.values(response.errors).flat();
                      message = errors.length > 0 ? errors[0] : message;
                  }
              } else if (xhr.responseText) {
                  try {
                      const parsed = JSON.parse(xhr.responseText);
                      message = parsed.message || message;
                  } catch (e) {
                      // Keep default message
                  }
              }
          } catch (e) {
              console.error('Error parsing response:', e);
          }
          
          return message;
      }
  };

  // Global error handler for AJAX requests
  $(document).ajaxError(function(event, xhr, settings, error) {
      console.log('AJAX Error:', xhr.status, xhr.responseText); // Debug log
      
      // Skip handling for expected 422 validation errors (handled by forms)
      if (xhr.status === 422) {
          return;
      }
      
      if (xhr.status === 419) {
          EmailUtils.showError('Your session has expired. Please refresh the page.');
          setTimeout(() => location.reload(), 2000);
      } else if (xhr.status === 403) {
          EmailUtils.showError('You do not have permission to perform this action.');
      } else if (xhr.status >= 500) {
          EmailUtils.showError('Server error occurred. Please try again later.');
      }
  });

  // Show Laravel session messages on page load
  $(document).ready(function() {
      @if(session('success'))
          EmailUtils.showSuccess('{{ session('success') }}');
      @endif

      @if(session('error'))
          EmailUtils.showError('{{ session('error') }}');
      @endif

      @if(session('warning'))
          EmailUtils.showWarning('{{ session('warning') }}');
      @endif

      @if($errors->any())
          @foreach($errors->all() as $error)
              EmailUtils.showError('{{ $error }}');
          @endforeach
      @endif
      
      // Initialize tooltips and popovers globally
      $('[data-toggle="tooltip"]').tooltip();
      $('[data-toggle="popover"]').popover();
  });
</script>

@stack('js')