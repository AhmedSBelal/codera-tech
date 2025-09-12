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
<script
  src="{{ asset('AdminLTE-3.2.0/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
<!-- Summernote -->
<script src="{{ asset('AdminLTE-3.2.0/plugins/summernote/summernote-bs4.min.js') }}"></script>
<!-- overlayScrollbars -->
<script src="{{ asset('AdminLTE-3.2.0/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
<!-- AdminLTE App -->
<script src="{{ asset('AdminLTE-3.2.0/dist/js/adminlte.js') }}"></script>
<!-- AdminLTE for demo purposes -->
<script src="{{ asset('AdminLTE-3.2.0/dist/js/demo.js') }}"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="{{ asset('AdminLTE-3.2.0/dist/js/pages/dashboard.js') }}"></script>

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

// Global error handler for AJAX requests
$(document).ajaxError(function(event, xhr, settings, error) {
    if (xhr.status === 419) {
        Swal.fire({
            title: 'Session Expired',
            text: 'Your session has expired. Please refresh the page.',
            icon: 'warning',
            confirmButtonText: 'Refresh',
        }).then(() => {
            location.reload();
        });
    } else if (xhr.status === 403) {
        Swal.fire('Access Denied', 'You do not have permission to perform this action.', 'error');
    } else if (xhr.status >= 500) {
        Swal.fire('Server Error', 'An internal server error occurred. Please try again later.', 'error');
    }
});
</script>

@stack('scripts')