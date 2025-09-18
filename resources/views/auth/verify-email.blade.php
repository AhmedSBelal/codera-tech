{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Email Verification - {{ config('app.name') }}</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/css/adminlte.min.css">
    <!-- Toastr -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    
    <style>
        .verification-page {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .verification-box {
            width: 100%;
            max-width: 500px;
            margin: 20px;
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .card-header {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            border: none;
            padding: 30px;
            text-align: center;
        }
        
        .verification-icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            backdrop-filter: blur(10px);
        }
        
        .verification-icon i {
            font-size: 35px;
            color: white;
        }
        
        .card-title {
            color: white;
            font-weight: 600;
            font-size: 24px;
            margin: 0;
        }
        
        .card-body {
            padding: 40px 30px;
            text-align: center;
        }
        
        .status-badge {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 20px;
        }
        
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        .email-display {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
            font-family: monospace;
            font-size: 16px;
            color: #495057;
            word-break: break-all;
        }
        
        .btn-resend {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            color: white;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-resend:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            color: white;
            text-decoration: none;
        }
        
        .btn-resend:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        
        .logout-link {
            color: #6c757d;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s ease;
        }
        
        .logout-link:hover {
            color: #495057;
            text-decoration: none;
        }
        
        .instructions {
            background: #e8f4f8;
            border-left: 4px solid #17a2b8;
            padding: 20px;
            margin: 25px 0;
            border-radius: 0 8px 8px 0;
        }
        
        .instructions h5 {
            color: #117a8b;
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .instructions ul {
            margin: 0;
            padding-left: 20px;
        }
        
        .instructions li {
            margin-bottom: 8px;
            color: #0c5460;
        }
        
        .countdown-timer {
            font-size: 14px;
            color: #6c757d;
            margin-top: 10px;
        }
        
        .success-message {
            display: none;
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
        }
        
        @media (max-width: 576px) {
            .verification-box {
                margin: 10px;
            }
            
            .card-body {
                padding: 30px 20px;
            }
            
            .card-header {
                padding: 25px 20px;
            }
        }
    </style>
</head>
<body class="verification-page">
    <div class="verification-box">
        <div class="card">
            <div class="card-header">
                <div class="verification-icon">
                    <i class="fas fa-envelope-open"></i>
                </div>
                <h3 class="card-title">Email Verification Required</h3>
            </div>
            
            <div class="card-body">
                <div class="status-badge status-pending">
                    <i class="fas fa-clock me-2"></i>
                    Verification Pending
                </div>
                
                <p class="text-muted mb-4">
                    Hi <strong>{{ auth()->user()->name }}</strong>! 👋<br>
                    Your account has been created successfully, but you need to verify your email address to continue.
                </p>
                
                <div class="email-display">
                    <i class="fas fa-envelope me-2"></i>
                    {{ auth()->user()->email }}
                </div>
                
                <div class="instructions">
                    <h5><i class="fas fa-info-circle me-2"></i>What to do next:</h5>
                    <ul class="text-start">
                        <li>Check your email inbox (including spam/junk folder)</li>
                        <li>Look for an email from {{ config('app.name') }}</li>
                        <li>Click the "Verify Email Address" button in the email</li>
                        <li>Return here to access your account</li>
                    </ul>
                </div>
                
                @if (session('message'))
                    <div class="success-message" style="display: block;">
                        <i class="fas fa-check-circle me-2"></i>
                        {{ session('message') }}
                    </div>
                @endif
                
                <div class="mt-4">
                    <form method="POST" action="{{ route('verification.send') }}" id="resend-form">
                        @csrf
                        <button type="submit" class="btn-resend" id="resend-btn">
                            <i class="fas fa-paper-plane me-2"></i>
                            Resend Verification Email
                        </button>
                    </form>
                    
                    <div class="countdown-timer" id="countdown-timer" style="display: none;">
                        <i class="fas fa-hourglass-half me-1"></i>
                        Please wait <span id="countdown">60</span> seconds before requesting another email
                    </div>
                </div>
                
                <div class="mt-4 pt-3 border-top">
                    <p class="mb-2">
                        <i class="fas fa-question-circle me-2"></i>
                        <strong>Didn't receive the email?</strong>
                    </p>
                    <p class="text-muted small mb-3">
                        Check your spam folder, or make sure {{ auth()->user()->email }} is correct.
                    </p>
                    
                    <div class="d-flex justify-content-center align-items-center flex-wrap gap-3">
                        <a href="{{ route('dashboard.profile.show') ?? '#' }}" class="logout-link">
                            <i class="fas fa-user-edit me-1"></i>
                            Update Email
                        </a>
                        <span class="text-muted">•</span>
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="logout-link border-0 bg-transparent p-0">
                                <i class="fas fa-sign-out-alt me-1"></i>
                                Sign Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-3">
            <a href="{{ url('/') }}" class="text-white text-decoration-none">
                <i class="fas fa-arrow-left me-2"></i>
                Back to {{ config('app.name') }}
            </a>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <!-- Bootstrap -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <!-- Toastr -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
        $(document).ready(function() {
            let countdownActive = false;
            let countdownSeconds = 60;
            
            // Configure toastr
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toast-top-right",
                "timeOut": "5000"
            };
            
            // Handle form submission
            $('#resend-form').on('submit', function(e) {
                e.preventDefault();
                
                if (countdownActive) {
                    return false;
                }
                
                const form = $(this);
                const btn = $('#resend-btn');
                const originalText = btn.html();
                
                // Show loading state
                btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Sending...');
                
                // Submit form
                $.ajax({
                    url: form.attr('action'),
                    method: 'POST',
                    data: form.serialize(),
                    success: function(response) {
                        toastr.success('Verification email sent successfully! Please check your inbox.');
                        $('.success-message').show().html('<i class="fas fa-check-circle me-2"></i>A fresh verification link has been sent to your email address.');
                        startCountdown();
                    },
                    error: function(xhr) {
                        let message = 'An error occurred. Please try again.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        toastr.error(message);
                    },
                    complete: function() {
                        btn.prop('disabled', false).html(originalText);
                    }
                });
            });
            
            // Countdown timer
            function startCountdown() {
                countdownActive = true;
                countdownSeconds = 60;
                
                $('#resend-btn').prop('disabled', true);
                $('#countdown-timer').show();
                
                const timer = setInterval(function() {
                    countdownSeconds--;
                    $('#countdown').text(countdownSeconds);
                    
                    if (countdownSeconds <= 0) {
                        clearInterval(timer);
                        countdownActive = false;
                        $('#resend-btn').prop('disabled', false);
                        $('#countdown-timer').hide();
                    }
                }, 1000);
            }
            
            // Check if user just requested a resend (from session)
            @if(session('message'))
                startCountdown();
            @endif
            
            // Auto-refresh page when email is verified (optional)
            function checkVerificationStatus() {
                $.ajax({
                    url: '/email/verification-status',
                    method: 'GET',
                    success: function(response) {
                        if (response.verified) {
                            window.location.href = '{{ route('dashboard.index') }}';
                        }
                    },
                    error: function() {
                        // Silently fail
                    }
                });
            }
            
            // Check verification status every 30 seconds
            setInterval(checkVerificationStatus, 30000);
            
            // Add some animations
            $('.card').hide().fadeIn(800);
            
            // Animate status badge
            setTimeout(function() {
                $('.status-badge').addClass('animate__animated animate__pulse');
            }, 1000);
        });
    </script>
</body>
</html> --}}


@php
  use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
@endphp
<!DOCTYPE html>
<html lang="{{ LaravelLocalization::getCurrentLocale() }}">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Codera Tech | Email Verification</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet"
    href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ asset('AdminLTE-3.2.0/plugins/fontawesome-free/css/all.min.css') }}">
  <!-- AdminLTE -->
  <link rel="stylesheet" href="{{ asset('AdminLTE-3.2.0/dist/css/adminlte.min.css') }}">
  <!-- Custom theme -->
  <link rel="stylesheet" href="{{ asset('AdminLTE-3.2.0/dist/css/theme.css') }}">
  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="{{ asset('defaults/images/codera-logo.jpeg') }}">
  
  <style>
    :root {
      /* Codera Tech Color System - Light Mode */
      --background: #ffffff;
      --foreground: #0f172a;
      --card: #ffffff;
      --card-foreground: #0f172a;
      --primary: #007bff;
      --primary-foreground: #ffffff;
      --secondary: #f1f5f9;
      --secondary-foreground: #0f172a;
      --muted: #f8fafc;
      --muted-foreground: #64748b;
      --accent: #e2e8f0;
      --accent-foreground: #1e293b;
      --border: #e2e8f0;
      --input: #f1f5f9;
      --ring: #007bff;
      --destructive: #ef4444;
      --destructive-foreground: #ffffff;
      --hero-gradient: linear-gradient(135deg, #007bff, #0056b3);
      --tech-glow: rgba(0, 123, 255, 0.3);
      --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
      --card-shadow-hover: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }

    @media (prefers-color-scheme: dark) {
      :root {
        --background: #0f172a;
        --foreground: #f8fafc;
        --card: #1e293b;
        --card-foreground: #f8fafc;
        --primary: #3b82f6;
        --primary-foreground: #ffffff;
        --secondary: #334155;
        --secondary-foreground: #f8fafc;
        --muted: #374151;
        --muted-foreground: #9ca3af;
        --accent: #475569;
        --accent-foreground: #f8fafc;
        --border: #374151;
        --input: #374151;
        --ring: #3b82f6;
        --destructive: #dc2626;
        --destructive-foreground: #ffffff;
        --hero-gradient: linear-gradient(135deg, #3b82f6, #1d4ed8);
        --tech-glow: rgba(59, 130, 246, 0.4);
        --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3), 0 2px 4px -1px rgba(0, 0, 0, 0.2);
        --card-shadow-hover: 0 10px 15px -3px rgba(0, 0, 0, 0.4), 0 4px 6px -2px rgba(0, 0, 0, 0.3);
      }
    }
    
    .verification-page {
      background: var(--hero-gradient);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    
    .verification-box {
      width: 100%;
      max-width: 500px;
    }
    
    .card {
      background: var(--card);
      color: var(--card-foreground);
      border: 1px solid var(--border);
      border-radius: 15px;
      box-shadow: var(--card-shadow-hover);
      overflow: hidden;
      transition: all 0.3s ease;
    }
    
    .card-header {
      background: var(--hero-gradient);
      border: none;
      padding: 30px;
      text-align: center;
      border-bottom: 1px solid var(--border);
    }
    
    .verification-icon {
      width: 80px;
      height: 80px;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
      backdrop-filter: blur(10px);
      box-shadow: 0 0 20px var(--tech-glow);
    }
    
    .verification-icon i {
      font-size: 35px;
      color: var(--primary-foreground);
    }
    
    .card-title {
      color: var(--primary-foreground);
      font-weight: 600;
      font-size: 24px;
      margin: 0;
    }
    
    .card-body {
      padding: 40px 30px;
      text-align: center;
    }
    
    .status-badge {
      display: inline-block;
      padding: 8px 20px;
      border-radius: 25px;
      font-size: 14px;
      font-weight: 500;
      margin-bottom: 20px;
      background: var(--accent);
      color: var(--accent-foreground);
      border: 1px solid var(--border);
    }
    
    .email-display {
      background: var(--muted);
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 15px;
      margin: 20px 0;
      font-family: 'Courier New', monospace;
      font-size: 16px;
      color: var(--foreground);
      word-break: break-all;
    }
    
    .btn-resend {
      background: var(--hero-gradient);
      border: none;
      border-radius: 25px;
      padding: 12px 30px;
      color: var(--primary-foreground);
      font-weight: 500;
      transition: all 0.3s ease;
      text-decoration: none;
      display: inline-block;
      cursor: pointer;
      box-shadow: 0 0 10px var(--tech-glow);
    }
    
    .btn-resend:hover {
      transform: translateY(-2px);
      box-shadow: var(--card-shadow-hover);
      color: var(--primary-foreground);
      text-decoration: none;
      filter: brightness(110%);
    }
    
    .btn-resend:disabled {
      opacity: 0.6;
      cursor: not-allowed;
      transform: none;
      box-shadow: none;
    }
    
    .logout-link {
      color: var(--muted-foreground);
      text-decoration: none;
      font-size: 14px;
      transition: color 0.3s ease;
    }
    
    .logout-link:hover {
      color: var(--primary);
      text-decoration: none;
    }
    
    .instructions {
      background: var(--accent);
      border-left: 4px solid var(--primary);
      padding: 20px;
      margin: 25px 0;
      border-radius: 0 8px 8px 0;
    }
    
    .instructions h5 {
      color: var(--primary);
      margin-bottom: 10px;
      font-weight: 600;
    }
    
    .instructions ul {
      margin: 0;
      padding-left: 20px;
      text-align: left;
    }
    
    .instructions li {
      margin-bottom: 8px;
      color: var(--accent-foreground);
    }
    
    .countdown-timer {
      font-size: 14px;
      color: var(--muted-foreground);
      margin-top: 10px;
    }
    
    .success-message {
      display: none;
      background: var(--secondary);
      color: var(--secondary-foreground);
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 15px;
      margin: 20px 0;
    }

    .toast-container {
      position: fixed;
      top: 20px;
      right: 20px;
      z-index: 9999;
    }

    .toast {
      background: var(--card);
      color: var(--card-foreground);
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 15px 20px;
      margin-bottom: 10px;
      box-shadow: var(--card-shadow);
      opacity: 0;
      transform: translateX(100%);
      transition: all 0.3s ease;
      max-width: 350px;
    }

    .toast.show {
      opacity: 1;
      transform: translateX(0);
    }

    .toast.success {
      border-left: 4px solid var(--primary);
    }

    .toast.error {
      border-left: 4px solid var(--destructive);
    }

    .toast-close {
      background: none;
      border: none;
      color: var(--muted-foreground);
      cursor: pointer;
      float: right;
      font-size: 18px;
      line-height: 1;
      margin: -5px -5px -5px 10px;
    }
    
    .back-link {
      color: rgba(255, 255, 255, 0.8);
      text-decoration: none;
      transition: color 0.3s ease;
    }
    
    .back-link:hover {
      color: white;
      text-decoration: none;
    }
    
    @media (max-width: 576px) {
      .verification-page {
        padding: 10px;
      }
      
      .card-body {
        padding: 30px 20px;
      }
      
      .card-header {
        padding: 25px 20px;
      }
      
      .verification-box {
        margin: 0;
      }
    }

    /* Dark mode specific adjustments */
    @media (prefers-color-scheme: dark) {
      .email-display {
        background: hsl(var(--muted));
        color: hsl(var(--foreground));
      }
    }
  </style>
</head>

<body class="verification-page">
    @include('sweetalert2::index')
    <div class="verification-box">
        <div class="card">
            <div class="card-header">
                <div class="verification-icon">
                    <i class="fas fa-envelope-open"></i>
                </div>
                <h3 class="card-title">Email Verification Required</h3>
            </div>
            
            <div class="card-body">
                <div class="status-badge">
                    <i class="fas fa-clock me-2"></i>
                    Verification Pending
                </div>
                
                <p class="mb-4" style="color: var(--muted-foreground);">
                    Hi <strong style="color: var(--foreground);">{{ auth()->user()->name }}</strong>! 👋<br>
                    Your account has been created successfully, but you need to verify your email address to continue.
                </p>
                
                <div class="email-display">
                    <i class="fas fa-envelope me-2"></i>
                    {{ auth()->user()->email }}
                </div>
                
                <div class="instructions">
                    <h5><i class="fas fa-info-circle me-2"></i>What to do next:</h5>
                    <ul>
                        <li>Check your email inbox (including spam/junk folder)</li>
                        <li>Look for an email from Codera Tech</li>
                        <li>Click the "Verify Email Address" button in the email</li>
                        <li>Return here to access your account</li>
                    </ul>
                </div>
                
                @if (session('message'))
                    <div class="success-message" style="display: block;">
                        <i class="fas fa-check-circle me-2"></i>
                        {{ session('message') }}
                    </div>
                @endif
                
                <div class="mt-4">
                    <form method="POST" action="{{ route('verification.send') }}" id="resend-form">
                        @csrf
                        <button type="submit" class="btn-resend" id="resend-btn">
                            <i class="fas fa-paper-plane me-2"></i>
                            Resend Verification Email
                        </button>
                    </form>
                    
                    <div class="countdown-timer" id="countdown-timer" style="display: none;">
                        <i class="fas fa-hourglass-half me-1"></i>
                        Please wait <span id="countdown">60</span> seconds before requesting another email
                    </div>
                </div>
                
                <div class="mt-4 pt-3" style="border-top: 1px solid var(--border);">
                    <p class="mb-2">
                        <i class="fas fa-question-circle me-2"></i>
                        <strong>Didn't receive the email?</strong>
                    </p>
                    <p class="mb-3" style="color: var(--muted-foreground); font-size: 14px;">
                        Check your spam folder, or make sure {{ auth()->user()->email }} is correct.
                    </p>
                    
                    <div class="d-flex justify-content-center align-items-center flex-wrap" style="gap: 15px;">
                        <a href="{{ route('dashboard.profile.show') ?? '#' }}" class="logout-link">
                            <i class="fas fa-user-edit me-1"></i>
                            Update Email
                        </a>
                        <span style="color: var(--muted-foreground);">•</span>
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="logout-link border-0 bg-transparent p-0" style="background: none !important;">
                                <i class="fas fa-sign-out-alt me-1"></i>
                                Sign Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-3">
            <a href="{{ url('/') }}" class="back-link">
                <i class="fas fa-arrow-left me-2"></i>
                Back to Codera Tech
            </a>
        </div>
    </div>

    <!-- Toast Container -->
    <div class="toast-container" id="toast-container"></div>

    <!-- jQuery (Local) -->
    <script src="{{ asset('AdminLTE-3.2.0/plugins/jquery/jquery.min.js') }}"></script>
    <!-- Bootstrap (Local) -->
    <script src="{{ asset('AdminLTE-3.2.0/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            let countdownActive = false;
            let countdownSeconds = 60;
            
            // Toast notification function
            function showToast(message, type = 'success') {
                const toastContainer = document.getElementById('toast-container');
                const toast = document.createElement('div');
                toast.className = `toast ${type}`;
                
                toast.innerHTML = `
                    <button class="toast-close" onclick="this.parentElement.remove()">&times;</button>
                    <div>
                        <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'} me-2"></i>
                        ${message}
                    </div>
                `;
                
                toastContainer.appendChild(toast);
                
                // Show toast
                setTimeout(() => toast.classList.add('show'), 100);
                
                // Auto remove after 5 seconds
                setTimeout(() => {
                    toast.classList.remove('show');
                    setTimeout(() => toast.remove(), 300);
                }, 5000);
            }
            
            // Handle form submission
            $('#resend-form').on('submit', function(e) {
                e.preventDefault();
                
                if (countdownActive) {
                    return false;
                }
                
                const form = $(this);
                const btn = $('#resend-btn');
                const originalText = btn.html();
                
                // Show loading state
                btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Sending...');
                
                // Submit form
                $.ajax({
                    url: form.attr('action'),
                    method: 'POST',
                    data: form.serialize(),
                    success: function(response) {
                        showToast('Verification email sent successfully! Please check your inbox.', 'success');
                        $('.success-message').show().html('<i class="fas fa-check-circle me-2"></i>A fresh verification link has been sent to your email address.');
                        startCountdown();
                    },
                    error: function(xhr) {
                        let message = 'An error occurred. Please try again.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        showToast(message, 'error');
                    },
                    complete: function() {
                        btn.prop('disabled', false).html(originalText);
                    }
                });
            });
            
            // Countdown timer
            function startCountdown() {
                countdownActive = true;
                countdownSeconds = 60;
                
                $('#resend-btn').prop('disabled', true);
                $('#countdown-timer').show();
                
                const timer = setInterval(function() {
                    countdownSeconds--;
                    $('#countdown').text(countdownSeconds);
                    
                    if (countdownSeconds <= 0) {
                        clearInterval(timer);
                        countdownActive = false;
                        $('#resend-btn').prop('disabled', false);
                        $('#countdown-timer').hide();
                    }
                }, 1000);
            }
            
            // Check if user just requested a resend (from session)
            @if(session('message'))
                startCountdown();
            @endif
            
            // Auto-refresh page when email is verified (optional)
            function checkVerificationStatus() {
                $.ajax({
                    url: '/email/verification-status',
                    method: 'GET',
                    success: function(response) {
                        if (response.verified) {
                            window.location.href = '{{ route('dashboard.index') }}';
                        }
                    },
                    error: function() {
                        // Silently fail
                    }
                });
            }
            
            // Check verification status every 30 seconds
            setInterval(checkVerificationStatus, 30000);
            
            // Add entrance animation
            $('.card').hide().fadeIn(800);
            
            // Animate status badge with pulse effect
            setInterval(function() {
                $('.status-badge').css('transform', 'scale(1.05)');
                setTimeout(() => $('.status-badge').css('transform', 'scale(1)'), 200);
            }, 3000);
        });
    </script>
</body>
</html>