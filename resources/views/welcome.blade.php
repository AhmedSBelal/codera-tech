{{-- <!-- resources/views/welcome.blade.php -->
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" 
      dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}"
      class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('welcome.meta.title') }} - Codera Tech</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="icon" type="image/x-icon" href="{{ asset('defaults/images/codera-logo.jpeg') }}">
    <!-- Fontsource - IBM Plex Sans Arabic -->
    <link href="https://cdn.jsdelivr.net/fontsource/fonts/ibm-plex-sans-arabic@4.0.0/arabic-400-normal.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/fontsource/fonts/ibm-plex-sans-arabic@4.0.0/arabic-500-normal.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/fontsource/fonts/ibm-plex-sans-arabic@4.0.0/arabic-600-normal.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/fontsource/fonts/ibm-plex-sans-arabic@4.0.0/arabic-700-normal.min.css" rel="stylesheet">
    
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"IBM Plex Sans Arabic"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eef2ff', 100: '#e0e7ff', 200: '#c7d2fe', 300: '#a5b4fc',
                            400: '#818cf8', 500: '#6366f1', 600: '#4f46e5', 700: '#4338ca',
                            800: '#3730a3', 900: '#312e81', 950: '#1e1b4b',
                        }
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'float-delayed': 'float 6s ease-in-out 2s infinite',
                        'gradient': 'gradient 8s ease infinite',
                        'slide-up': 'slideUp 0.6s ease-out',
                        'fade-in': 'fadeIn 1s ease-out',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-20px)' },
                        },
                        gradient: {
                            '0%, 100%': { 'background-position': '0% 50%' },
                            '50%': { 'background-position': '100% 50%' },
                        },
                        slideUp: {
                            '0%': { transform: 'translateY(30px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        },
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                    }
                }
            }
        }
    </script>
    
    <style>
        * { font-family: 'IBM Plex Sans Arabic', sans-serif; }
        
        .gradient-text {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #ec4899 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .gradient-bg {
            background: linear-gradient(-45deg, #6366f1, #8b5cf6, #ec4899, #f59e0b);
            background-size: 400% 400%;
            animation: gradient 8s ease infinite;
        }
        
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .dark .glass {
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .glass-dark {
            background: rgba(17, 24, 39, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .hero-pattern {
            background-image: 
                radial-gradient(circle at 25% 25%, rgba(99, 102, 241, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(236, 72, 153, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(139, 92, 246, 0.1) 0%, transparent 70%);
        }
        
        .dark .hero-pattern {
            background-image: 
                radial-gradient(circle at 25% 25%, rgba(99, 102, 241, 0.2) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(236, 72, 153, 0.2) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(139, 92, 246, 0.15) 0%, transparent 70%);
        }
        
        .card-hover { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px -10px rgba(99, 102, 241, 0.25);
        }
        .dark .card-hover:hover {
            box-shadow: 0 20px 40px -10px rgba(99, 102, 241, 0.4);
        }
        
        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.5;
            animation: float 8s ease-in-out infinite;
        }
        
        .grid-pattern {
            background-image: 
                linear-gradient(rgba(99, 102, 241, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(99, 102, 241, 0.05) 1px, transparent 1px);
            background-size: 50px 50px;
        }
        
        .btn-shine { position: relative; overflow: hidden; }
        .btn-shine::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }
        .btn-shine:hover::before { left: 100%; }
        
        .scroll-reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease-out;
        }
        .scroll-reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        @keyframes gradient {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }
        
        ::-webkit-scrollbar { width: 10px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #6366f1, #8b5cf6);
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #4f46e5, #7c3aed);
        }
        .dark ::-webkit-scrollbar-track { background: #1e293b; }
    </style>
</head>
<body class="bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 overflow-x-hidden transition-colors duration-300">

    <!-- Navbar -->
    <nav class="fixed top-0 left-0 right-0 z-50 glass">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <!-- <div class="w-10 h-10 gradient-bg rounded-xl flex items-center justify-center shadow-lg">
                        <x-icon name="code" class="w-6 h-6 text-white" />
                    </div> -->
                    <div class="text-center mb-0">
                        <a href="{{ route('home') }}" class="navbar-brand">
                            <div style="background-color: var(--tblr-primary); padding: 0.02rem 0.05rem; border-radius: 0.05rem;">
                            <img src="{{ asset('defaults/images/utjsaT01.svg') }}" alt="Codera Tech" width="60" height="18">
                            </div>
                        </a>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold gradient-text">Codera Tech</h1>
                        <p class="text-xs text-gray-500 dark:text-gray-400 -mt-1">{{ __('welcome.nav.subtitle') }}</p>
                    </div>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden lg:flex items-center gap-8">
                    <a href="#features" class="text-gray-700 dark:text-gray-300 hover:text-brand-600 dark:hover:text-brand-400 transition-colors font-medium">{{ __('welcome.nav.features') }}</a>
                    <a href="#roles" class="text-gray-700 dark:text-gray-300 hover:text-brand-600 dark:hover:text-brand-400 transition-colors font-medium">{{ __('welcome.nav.roles') }}</a>
                    <a href="#stats" class="text-gray-700 dark:text-gray-300 hover:text-brand-600 dark:hover:text-brand-400 transition-colors font-medium">{{ __('welcome.nav.achievements') }}</a>
                    <a href="#why-us" class="text-gray-700 dark:text-gray-300 hover:text-brand-600 dark:hover:text-brand-400 transition-colors font-medium">{{ __('welcome.nav.why_us') }}</a>
                    <a href="#contact" class="text-gray-700 dark:text-gray-300 hover:text-brand-600 dark:hover:text-brand-400 transition-colors font-medium">{{ __('welcome.nav.contact') }}</a>
                </div>

                <!-- Right Side: Language + Theme + Auth -->
                <div class="flex items-center gap-2">
                    
                    <!-- Language Switcher -->
                    <div class="relative">
                        <button id="lang-toggle" 
                                class="inline-flex items-center gap-1 px-3 py-2 text-sm font-semibold text-gray-700 dark:text-gray-300 hover:text-brand-600 dark:hover:text-brand-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-xl transition-all"
                                title="{{ __('welcome.nav.language') }}">
                            <x-icon name="world" class="w-5 h-5" />
                            <span class="hidden sm:inline">{{ app()->getLocale() === 'ar' ? 'AR' : 'EN' }}</span>
                            <x-icon name="chevron-down" class="w-4 h-4" />
                        </button>
                        
                        <div id="lang-dropdown" class="hidden absolute top-full mt-2 {{ app()->getLocale() === 'ar' ? 'left-0' : 'right-0' }} w-40 bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden z-50">
                            @foreach(['ar' => ['🇪🇬', 'العربية'], 'en' => ['🇬🇧', 'English']] as $locale => [$flag, $label])
                                <a href="{{ LaravelLocalization::getLocalizedURL($locale, null, [], true) }}" 
                                   class="flex items-center gap-3 px-4 py-3 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors {{ app()->getLocale() === $locale ? 'bg-brand-50 dark:bg-brand-900/30 text-brand-600 dark:text-brand-400' : 'text-gray-700 dark:text-gray-300' }}">
                                    <span class="text-lg">{{ $flag }}</span>
                                    <span class="font-semibold">{{ $label }}</span>
                                    @if(app()->getLocale() === $locale)
                                        <x-icon name="check" class="w-4 h-4 ms-auto" />
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Dark Mode Toggle -->
                    <button id="theme-toggle" 
                            class="inline-flex items-center justify-center w-10 h-10 text-gray-700 dark:text-gray-300 hover:text-brand-600 dark:hover:text-brand-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-xl transition-all"
                            title="{{ __('welcome.nav.toggle_theme') }}">
                        <x-icon name="sun" class="w-5 h-5 hidden dark:block" />
                        <x-icon name="moon" class="w-5 h-5 block dark:hidden" />
                    </button>

                    <!-- Divider -->
                    <div class="hidden sm:block w-px h-6 bg-gray-300 dark:bg-gray-700 mx-1"></div>

                    <!-- Auth Buttons -->
                    @auth
                        <div class="hidden md:flex items-center gap-3">
                            <div class="flex items-center gap-2">
                                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-brand-500 to-purple-600 flex items-center justify-center text-white font-bold text-sm">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <div class="text-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}">
                                    <div class="text-sm font-semibold text-gray-800 dark:text-gray-100 leading-tight">{{ auth()->user()->name }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400 leading-tight">
                                        @if(auth()->user()->hasRole('super-admin'))
                                            {{ __('welcome.roles.super_admin') }}
                                        @elseif(auth()->user()->hasRole('admin'))
                                            {{ __('welcome.roles.admin') }}
                                        @elseif(auth()->user()->hasRole('instructor'))
                                            {{ __('welcome.roles.instructor') }}
                                        @else
                                            {{ __('welcome.roles.staff') }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <a href="{{ route('dashboard.index') }}" class="btn-shine inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-brand-600 to-purple-600 text-white font-semibold rounded-xl shadow-lg shadow-brand-500/30 hover:shadow-xl hover:shadow-brand-500/40 hover:scale-105 transition-all">
                                <x-icon name="layout-grid" class="w-5 h-5" />
                                {{ __('welcome.nav.dashboard') }}
                            </a>
                        </div>
                        <a href="{{ route('dashboard.index') }}" class="md:hidden btn-shine inline-flex items-center justify-center w-10 h-10 bg-gradient-to-r from-brand-600 to-purple-600 text-white rounded-xl shadow-lg">
                            <x-icon name="layout-grid" class="w-5 h-5" />
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-shine inline-flex items-center gap-2 px-6 py-2.5 bg-gradient-to-r from-brand-600 to-purple-600 text-white font-semibold rounded-xl shadow-lg shadow-brand-500/30 hover:shadow-xl hover:shadow-brand-500/40 hover:scale-105 transition-all">
                            <x-icon name="login" class="w-5 h-5" />
                            <span class="hidden sm:inline">{{ __('welcome.nav.staff_login') }}</span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative min-h-screen flex items-center pt-20 hero-pattern grid-pattern overflow-hidden bg-white dark:bg-gray-900">
        <div class="blob bg-brand-400 w-96 h-96 top-20 -right-20"></div>
        <div class="blob bg-pink-400 w-80 h-80 bottom-20 -left-20" style="animation-delay: 2s;"></div>
        <div class="blob bg-purple-400 w-72 h-72 top-1/2 left-1/2" style="animation-delay: 4s;"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- Text Content -->
                <div class="space-y-8 animate-slide-up">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-brand-50 dark:bg-brand-900/30 border border-brand-200 dark:border-brand-700 rounded-full">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-600"></span>
                        </span>
                        <span class="text-sm font-semibold text-brand-700 dark:text-brand-300">{{ __('welcome.hero.badge') }}</span>
                    </div>

                    <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold leading-tight">
                        {{ __('welcome.hero.headline_1') }}
                        <br>
                        <span class="gradient-text">{{ __('welcome.hero.headline_2') }}</span>
                    </h1>

                    <p class="text-xl text-gray-600 dark:text-gray-300 leading-relaxed max-w-xl">
                        {{ __('welcome.hero.description') }}
                    </p>

                    <div class="flex flex-wrap gap-4">
                        @auth
                            <a href="{{ route('dashboard.index') }}" class="btn-shine group inline-flex items-center gap-3 px-8 py-4 bg-gradient-to-r from-brand-600 to-purple-600 text-white font-bold rounded-2xl shadow-xl shadow-brand-500/30 hover:shadow-2xl hover:shadow-brand-500/50 hover:scale-105 transition-all">
                                <x-icon name="layout-grid" class="w-6 h-6" />
                                <span>{{ __('welcome.hero.cta_dashboard') }}</span>
                            </a>
                            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="inline-flex items-center gap-3 px-8 py-4 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 font-bold rounded-2xl border-2 border-gray-200 dark:border-gray-700 hover:border-red-500 hover:text-red-600 dark:hover:text-red-400 transition-all">
                                <x-icon name="logout" class="w-5 h-5" />
                                <span>{{ __('welcome.hero.cta_logout') }}</span>
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                        @else
                            <a href="{{ route('login') }}" class="btn-shine group inline-flex items-center gap-3 px-8 py-4 bg-gradient-to-r from-brand-600 to-purple-600 text-white font-bold rounded-2xl shadow-xl shadow-brand-500/30 hover:shadow-2xl hover:shadow-brand-500/50 hover:scale-105 transition-all">
                                <span>{{ __('welcome.hero.cta_login') }}</span>
                                <x-icon name="arrow-left" class="w-5 h-5 group-hover:-translate-x-1 transition-transform" />
                            </a>
                            <a href="#contact" class="inline-flex items-center gap-3 px-8 py-4 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 font-bold rounded-2xl border-2 border-gray-200 dark:border-gray-700 hover:border-brand-500 hover:text-brand-600 dark:hover:text-brand-400 transition-all">
                                <x-icon name="phone" class="w-5 h-5" />
                                <span>{{ __('welcome.hero.cta_contact') }}</span>
                            </a>
                        @endauth
                    </div>

                    <!-- Trust Indicators -->
                    <div class="flex items-center gap-6 pt-4">
                        <div class="flex -space-x-3 {{ app()->getLocale() === 'ar' ? 'space-x-reverse' : '' }}">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-brand-400 to-brand-600 border-2 border-white dark:border-gray-900 flex items-center justify-center text-white font-bold text-sm">أ</div>
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-purple-400 to-pink-600 border-2 border-white dark:border-gray-900 flex items-center justify-center text-white font-bold text-sm">م</div>
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-pink-400 to-red-600 border-2 border-white dark:border-gray-900 flex items-center justify-center text-white font-bold text-sm">س</div>
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-amber-400 to-orange-600 border-2 border-white dark:border-gray-900 flex items-center justify-center text-white font-bold text-sm">+</div>
                        </div>
                        <div>
                            <div class="flex items-center gap-1">
                                @for($i = 0; $i < 5; $i++)
                                    <x-icon name="star-filled" class="w-5 h-5 text-amber-400" />
                                @endfor
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ __('welcome.hero.trust_text') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Hero Visual -->
                <div class="relative animate-fade-in">
                    <div class="relative glass rounded-3xl p-8 shadow-2xl animate-float">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 gradient-bg rounded-xl"></div>
                                    <div>
                                        <div class="h-3 w-24 bg-gray-800 dark:bg-gray-300 rounded"></div>
                                        <div class="h-2 w-16 bg-gray-400 dark:bg-gray-500 rounded mt-1"></div>
                                    </div>
                                </div>
                                <div class="flex gap-1">
                                    <div class="w-2 h-2 rounded-full bg-red-400"></div>
                                    <div class="w-2 h-2 rounded-full bg-amber-400"></div>
                                    <div class="w-2 h-2 rounded-full bg-green-400"></div>
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-3">
                                <div class="bg-gradient-to-br from-brand-500 to-brand-600 rounded-2xl p-4 text-white">
                                    <div class="text-2xl font-bold">+250</div>
                                    <div class="text-xs opacity-80 mt-1">{{ __('welcome.hero.stat_courses') }}</div>
                                </div>
                                <div class="bg-gradient-to-br from-purple-500 to-pink-600 rounded-2xl p-4 text-white">
                                    <div class="text-2xl font-bold">+1.5K</div>
                                    <div class="text-xs opacity-80 mt-1">{{ __('welcome.hero.stat_students') }}</div>
                                </div>
                                <div class="bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl p-4 text-white">
                                    <div class="text-2xl font-bold">+50</div>
                                    <div class="text-xs opacity-80 mt-1">{{ __('welcome.hero.stat_instructors') }}</div>
                                </div>
                            </div>

                            <div class="bg-white/50 dark:bg-gray-800/50 rounded-2xl p-4 space-y-3">
                                <div class="flex justify-between text-sm">
                                    <span class="font-semibold text-gray-900 dark:text-gray-100">{{ __('welcome.hero.progress_label') }}</span>
                                    <span class="text-brand-600 dark:text-brand-400 font-bold">87%</span>
                                </div>
                                <div class="h-2 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                                    <div class="h-full w-[87%] gradient-bg rounded-full"></div>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <div class="flex items-center gap-3 p-3 bg-white/50 dark:bg-gray-800/50 rounded-xl">
                                    <div class="w-8 h-8 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center">
                                        <x-icon name="coin" class="w-4 h-4 text-green-600 dark:text-green-400" />
                                    </div>
                                    <div class="flex-1">
                                        <div class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ __('welcome.hero.activity_payment') }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ __('welcome.hero.activity_payment_time') }}</div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 p-3 bg-white/50 dark:bg-gray-800/50 rounded-xl">
                                    <div class="w-8 h-8 bg-brand-100 dark:bg-brand-900/30 rounded-lg flex items-center justify-center">
                                        <x-icon name="clipboard-check" class="w-4 h-4 text-brand-600 dark:text-brand-400" />
                                    </div>
                                    <div class="flex-1">
                                        <div class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ __('welcome.hero.activity_attendance') }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ __('welcome.hero.activity_attendance_time') }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="absolute -top-6 -right-6 glass rounded-2xl p-4 shadow-xl animate-float-delayed">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-green-100 dark:bg-green-900/30 rounded-xl flex items-center justify-center">
                                <x-icon name="trending-up" class="w-6 h-6 text-green-600 dark:text-green-400" />
                            </div>
                            <div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">{{ __('welcome.hero.float_growth') }}</div>
                                <div class="font-bold text-green-600 dark:text-green-400">+45%</div>
                            </div>
                        </div>
                    </div>

                    <div class="absolute -bottom-6 -left-6 glass rounded-2xl p-4 shadow-xl animate-float" style="animation-delay: 1s;">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-brand-100 dark:bg-brand-900/30 rounded-xl flex items-center justify-center">
                                <x-icon name="shield-check" class="w-6 h-6 text-brand-600 dark:text-brand-400" />
                            </div>
                            <div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">{{ __('welcome.hero.float_secure') }}</div>
                                <div class="font-bold text-gray-900 dark:text-gray-100">{{ __('welcome.hero.float_ssl') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce">
            <x-icon name="chevron-down" class="w-6 h-6 text-gray-400" />
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-24 bg-gradient-to-b from-white to-gray-50 dark:from-gray-900 dark:to-gray-800 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 scroll-reveal">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-brand-50 dark:bg-brand-900/30 border border-brand-200 dark:border-brand-700 rounded-full mb-4">
                    <span class="text-sm font-semibold text-brand-700 dark:text-brand-300">{{ __('welcome.features.badge') }}</span>
                </div>
                <h2 class="text-4xl md:text-5xl font-bold mb-6 text-gray-900 dark:text-white">
                    {{ __('welcome.features.title_1') }}
                    <span class="gradient-text">{{ __('welcome.features.title_2') }}</span>
                </h2>
                <p class="text-xl text-gray-600 dark:text-gray-300">{{ __('welcome.features.subtitle') }}</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach([
                    ['icon' => 'book', 'color' => 'from-brand-500 to-brand-600', 'title' => __('welcome.features.f1_title'), 'desc' => __('welcome.features.f1_desc')],
                    ['icon' => 'users', 'color' => 'from-purple-500 to-pink-600', 'title' => __('welcome.features.f2_title'), 'desc' => __('welcome.features.f2_desc'), 'delay' => '0.1s'],
                    ['icon' => 'calendar', 'color' => 'from-amber-500 to-orange-600', 'title' => __('welcome.features.f3_title'), 'desc' => __('welcome.features.f3_desc'), 'delay' => '0.2s'],
                    ['icon' => 'wallet', 'color' => 'from-green-500 to-emerald-600', 'title' => __('welcome.features.f4_title'), 'desc' => __('welcome.features.f4_desc')],
                    ['icon' => 'building', 'color' => 'from-red-500 to-rose-600', 'title' => __('welcome.features.f5_title'), 'desc' => __('welcome.features.f5_desc'), 'delay' => '0.1s'],
                    ['icon' => 'chart-bar', 'color' => 'from-cyan-500 to-blue-600', 'title' => __('welcome.features.f6_title'), 'desc' => __('welcome.features.f6_desc'), 'delay' => '0.2s'],
                ] as $feature)
                    <div class="scroll-reveal card-hover group bg-white dark:bg-gray-800 rounded-3xl p-8 border border-gray-100 dark:border-gray-700 shadow-sm" style="{{ isset($feature['delay']) ? 'transition-delay: ' . $feature['delay'] : '' }}">
                        <div class="w-14 h-14 bg-gradient-to-br {{ $feature['color'] }} rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                            <x-icon name="{{ $feature['icon'] }}" class="w-7 h-7 text-white" />
                        </div>
                        <h3 class="text-xl font-bold mb-3 text-gray-900 dark:text-white">{{ $feature['title'] }}</h3>
                        <p class="text-gray-600 dark:text-gray-400 leading-relaxed">{{ $feature['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Roles Section -->
    <section id="roles" class="py-24 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 scroll-reveal">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-purple-50 dark:bg-purple-900/30 border border-purple-200 dark:border-purple-700 rounded-full mb-4">
                    <span class="text-sm font-semibold text-purple-700 dark:text-purple-300">{{ __('welcome.roles.badge') }}</span>
                </div>
                <h2 class="text-4xl md:text-5xl font-bold mb-6 text-gray-900 dark:text-white">
                    {{ __('welcome.roles.title_1') }}
                    <span class="gradient-text">{{ __('welcome.roles.title_2') }}</span>
                </h2>
                <p class="text-xl text-gray-600 dark:text-gray-300">{{ __('welcome.roles.subtitle') }}</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Admin Role -->
                <div class="scroll-reveal card-hover bg-gradient-to-br from-brand-50 to-purple-50 dark:from-brand-900/20 dark:to-purple-900/20 rounded-3xl p-8 border border-brand-100 dark:border-brand-800">
                    <div class="w-16 h-16 bg-gradient-to-br from-brand-500 to-purple-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                        <x-icon name="settings" class="w-8 h-8 text-white" />
                    </div>
                    <h3 class="text-2xl font-bold mb-3 text-gray-900 dark:text-white">{{ __('welcome.roles.admin_title') }}</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-6">{{ __('welcome.roles.admin_desc') }}</p>
                    <ul class="space-y-3">
                        @foreach([__('welcome.roles.admin_f1'), __('welcome.roles.admin_f2'), __('welcome.roles.admin_f3'), __('welcome.roles.admin_f4')] as $feature)
                            <li class="flex items-start gap-2">
                                <x-icon name="check" class="w-5 h-5 text-green-600 dark:text-green-400 flex-shrink-0 mt-0.5" />
                                <span class="text-gray-700 dark:text-gray-300">{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Instructor Role -->
                <div class="scroll-reveal card-hover bg-gradient-to-br from-purple-50 to-pink-50 dark:from-purple-900/20 dark:to-pink-900/20 rounded-3xl p-8 border border-purple-100 dark:border-purple-800" style="transition-delay: 0.1s;">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-pink-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                        <x-icon name="graduation-cap" class="w-8 h-8 text-white" />
                    </div>
                    <h3 class="text-2xl font-bold mb-3 text-gray-900 dark:text-white">{{ __('welcome.roles.instructor_title') }}</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-6">{{ __('welcome.roles.instructor_desc') }}</p>
                    <ul class="space-y-3">
                        @foreach([__('welcome.roles.instructor_f1'), __('welcome.roles.instructor_f2'), __('welcome.roles.instructor_f3'), __('welcome.roles.instructor_f4')] as $feature)
                            <li class="flex items-start gap-2">
                                <x-icon name="check" class="w-5 h-5 text-green-600 dark:text-green-400 flex-shrink-0 mt-0.5" />
                                <span class="text-gray-700 dark:text-gray-300">{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Staff Role -->
                <div class="scroll-reveal card-hover bg-gradient-to-br from-amber-50 to-orange-50 dark:from-amber-900/20 dark:to-orange-900/20 rounded-3xl p-8 border border-amber-100 dark:border-amber-800" style="transition-delay: 0.2s;">
                    <div class="w-16 h-16 bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                        <x-icon name="briefcase" class="w-8 h-8 text-white" />
                    </div>
                    <h3 class="text-2xl font-bold mb-3 text-gray-900 dark:text-white">{{ __('welcome.roles.staff_title') }}</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-6">{{ __('welcome.roles.staff_desc') }}</p>
                    <ul class="space-y-3">
                        @foreach([__('welcome.roles.staff_f1'), __('welcome.roles.staff_f2'), __('welcome.roles.staff_f3'), __('welcome.roles.staff_f4')] as $feature)
                            <li class="flex items-start gap-2">
                                <x-icon name="check" class="w-5 h-5 text-green-600 dark:text-green-400 flex-shrink-0 mt-0.5" />
                                <span class="text-gray-700 dark:text-gray-300">{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section id="stats" class="py-24 relative overflow-hidden">
        <div class="absolute inset-0 gradient-bg opacity-95"></div>
        <div class="absolute inset-0 grid-pattern opacity-10"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 scroll-reveal">
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">{{ __('welcome.stats.title') }}</h2>
                <p class="text-xl text-white/80">{{ __('welcome.stats.subtitle') }}</p>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach([
                    ['count' => 50, 'label' => __('welcome.stats.s1')],
                    ['count' => 250, 'label' => __('welcome.stats.s2'), 'delay' => '0.1s'],
                    ['count' => 500, 'label' => __('welcome.stats.s3'), 'delay' => '0.2s'],
                    ['count' => 98, 'label' => __('welcome.stats.s4'), 'delay' => '0.3s'],
                ] as $stat)
                    <div class="scroll-reveal glass-dark rounded-3xl p-8 text-center" style="{{ isset($stat['delay']) ? 'transition-delay: ' . $stat['delay'] : '' }}">
                        <div class="text-5xl font-bold text-white mb-2" data-count="{{ $stat['count'] }}">0</div>
                        <div class="text-white/80 font-medium">{{ $stat['label'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Why Us Section -->
    <section id="why-us" class="py-24 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="scroll-reveal">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-brand-50 dark:bg-brand-900/30 border border-brand-200 dark:border-brand-700 rounded-full mb-4">
                        <span class="text-sm font-semibold text-brand-700 dark:text-brand-300">{{ __('welcome.why.badge') }}</span>
                    </div>
                    <h2 class="text-4xl md:text-5xl font-bold mb-6 leading-tight text-gray-900 dark:text-white">
                        {{ __('welcome.why.title_1') }}
                        <span class="gradient-text">{{ __('welcome.why.title_2') }}</span>
                    </h2>
                    <p class="text-xl text-gray-600 dark:text-gray-300 mb-8 leading-relaxed">{{ __('welcome.why.description') }}</p>

                    <div class="space-y-6">
                        @foreach([
                            ['color' => 'green', 'title' => __('welcome.why.f1_title'), 'desc' => __('welcome.why.f1_desc')],
                            ['color' => 'brand', 'title' => __('welcome.why.f2_title'), 'desc' => __('welcome.why.f2_desc')],
                            ['color' => 'purple', 'title' => __('welcome.why.f3_title'), 'desc' => __('welcome.why.f3_desc')],
                            ['color' => 'amber', 'title' => __('welcome.why.f4_title'), 'desc' => __('welcome.why.f4_desc')],
                        ] as $feature)
                            <div class="flex gap-4">
                                <div class="flex-shrink-0 w-12 h-12 bg-{{ $feature['color'] }}-100 dark:bg-{{ $feature['color'] }}-900/30 rounded-2xl flex items-center justify-center">
                                    <x-icon name="check" class="w-6 h-6 text-{{ $feature['color'] }}-600 dark:text-{{ $feature['color'] }}-400" />
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold mb-1 text-gray-900 dark:text-white">{{ $feature['title'] }}</h3>
                                    <p class="text-gray-600 dark:text-gray-400">{{ $feature['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="relative scroll-reveal">
                    <div class="relative">
                        <div class="bg-gradient-to-br from-brand-500 via-purple-500 to-pink-500 rounded-3xl p-1 shadow-2xl">
                            <div class="bg-white dark:bg-gray-800 rounded-3xl p-8">
                                <div class="space-y-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-16 h-16 gradient-bg rounded-2xl flex items-center justify-center text-white text-2xl font-bold">C</div>
                                        <div>
                                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Codera Tech</h3>
                                            <p class="text-gray-500 dark:text-gray-400">{{ __('welcome.why.card_subtitle') }}</p>
                                        </div>
                                    </div>

                                    <div class="space-y-4">
                                        @foreach([
                                            ['label' => __('welcome.why.bar1_label'), 'value' => 98, 'color' => 'from-brand-500 to-brand-600', 'text' => 'text-brand-600 dark:text-brand-400'],
                                            ['label' => __('welcome.why.bar2_label'), 'value' => 99, 'color' => 'from-purple-500 to-pink-500', 'text' => 'text-purple-600 dark:text-purple-400'],
                                            ['label' => __('welcome.why.bar3_label'), 'value' => 97, 'color' => 'from-amber-500 to-orange-500', 'text' => 'text-amber-600 dark:text-amber-400'],
                                        ] as $bar)
                                            <div>
                                                <div class="flex justify-between text-sm mb-2">
                                                    <span class="font-semibold text-gray-900 dark:text-gray-100">{{ $bar['label'] }}</span>
                                                    <span class="{{ $bar['text'] }} font-bold">{{ $bar['value'] }}%</span>
                                                </div>
                                                <div class="h-3 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                                                    <div class="h-full w-[{{ $bar['value'] }}%] bg-gradient-to-r {{ $bar['color'] }} rounded-full"></div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="flex flex-wrap gap-2 pt-4 border-t border-gray-200 dark:border-gray-700">
                                        <span class="px-3 py-1 bg-brand-50 dark:bg-brand-900/30 text-brand-700 dark:text-brand-300 text-xs font-semibold rounded-full">{{ __('welcome.why.badge1') }}</span>
                                        <span class="px-3 py-1 bg-green-50 dark:bg-green-900/30 text-green-700 dark:text-green-300 text-xs font-semibold rounded-full">{{ __('welcome.why.badge2') }}</span>
                                        <span class="px-3 py-1 bg-purple-50 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 text-xs font-semibold rounded-full">{{ __('welcome.why.badge3') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="absolute -top-4 -right-4 w-20 h-20 gradient-bg rounded-2xl opacity-50 animate-float"></div>
                        <div class="absolute -bottom-4 -left-4 w-16 h-16 bg-gradient-to-br from-pink-500 to-rose-500 rounded-2xl opacity-50 animate-float-delayed"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 relative overflow-hidden">
        <div class="absolute inset-0 bg-gray-900 dark:bg-black"></div>
        <div class="absolute inset-0 hero-pattern opacity-30"></div>
        <div class="blob bg-brand-500 w-96 h-96 top-0 right-0 opacity-30"></div>
        <div class="blob bg-pink-500 w-96 h-96 bottom-0 left-0 opacity-30" style="animation-delay: 3s;"></div>

        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="scroll-reveal">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 border border-white/20 rounded-full mb-6">
                    <span class="text-sm font-semibold text-white">{{ __('welcome.cta.badge') }}</span>
                </div>
                <h2 class="text-4xl md:text-6xl font-bold text-white mb-6 leading-tight">
                    @auth
                        {{ __('welcome.cta.title_auth_1') }}
                        <br>
                        <span class="gradient-text">{{ __('welcome.cta.title_auth_2') }}</span>
                    @else
                        {{ __('welcome.cta.title_guest_1') }}
                        <br>
                        <span class="gradient-text">{{ __('welcome.cta.title_guest_2') }}</span>
                    @endauth
                </h2>
                <p class="text-xl text-gray-300 mb-10 max-w-2xl mx-auto">
                    @auth
                        {{ __('welcome.cta.desc_auth') }}
                    @else
                        {{ __('welcome.cta.desc_guest') }}
                    @endauth
                </p>

                <div class="flex flex-wrap gap-4 justify-center">
                    @auth
                        <a href="{{ route('dashboard.index') }}" class="btn-shine group inline-flex items-center gap-3 px-10 py-5 bg-white text-gray-900 font-bold rounded-2xl shadow-2xl hover:scale-105 transition-all">
                            <x-icon name="layout-grid" class="w-6 h-6" />
                            <span>{{ __('welcome.cta.btn_dashboard') }}</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-shine group inline-flex items-center gap-3 px-10 py-5 bg-white text-gray-900 font-bold rounded-2xl shadow-2xl hover:scale-105 transition-all">
                            <span>{{ __('welcome.cta.btn_login') }}</span>
                            <x-icon name="arrow-left" class="w-5 h-5 group-hover:-translate-x-1 transition-transform" />
                        </a>
                        <a href="#contact" class="inline-flex items-center gap-3 px-10 py-5 bg-white/10 backdrop-blur border border-white/20 text-white font-bold rounded-2xl hover:bg-white/20 transition-all">
                            <span>{{ __('welcome.cta.btn_contact') }}</span>
                        </a>
                    @endauth
                </div>

                <div class="flex flex-wrap justify-center gap-8 mt-12 text-white/60">
                    @foreach([
                        ['icon' => 'shield-check', 'text' => __('welcome.cta.trust1')],
                        ['icon' => 'bolt', 'text' => __('welcome.cta.trust2')],
                        ['icon' => 'key', 'text' => __('welcome.cta.trust3')],
                    ] as $trust)
                        <div class="flex items-center gap-2">
                            <x-icon name="{{ $trust['icon'] }}" class="w-5 h-5" />
                            <span class="text-sm">{{ $trust['text'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="bg-gray-900 dark:bg-black text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-12 mb-12">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 gradient-bg rounded-xl flex items-center justify-center">
                            <x-icon name="code" class="w-6 h-6 text-white" />
                        </div>
                        <h3 class="text-2xl font-bold">Codera Tech</h3>
                    </div>
                    <p class="text-gray-400 leading-relaxed mb-6 max-w-md">{{ __('welcome.footer.description') }}</p>
                    <div class="flex gap-3">
                        @foreach([
                            ['icon' => 'brand-twitter', 'label' => 'Twitter'],
                            ['icon' => 'brand-facebook', 'label' => 'Facebook'],
                            ['icon' => 'brand-instagram', 'label' => 'Instagram'],
                            ['icon' => 'brand-linkedin', 'label' => 'LinkedIn'],
                        ] as $social)
                            <a href="#" aria-label="{{ $social['label'] }}" class="w-10 h-10 bg-white/10 hover:bg-brand-600 rounded-xl flex items-center justify-center transition-colors">
                                <x-icon name="{{ $social['icon'] }}" class="w-5 h-5" />
                            </a>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h4 class="text-lg font-bold mb-4">{{ __('welcome.footer.quick_links') }}</h4>
                    <ul class="space-y-3">
                        <li><a href="#features" class="text-gray-400 hover:text-white transition-colors">{{ __('welcome.nav.features') }}</a></li>
                        <li><a href="#roles" class="text-gray-400 hover:text-white transition-colors">{{ __('welcome.nav.roles') }}</a></li>
                        <li><a href="#stats" class="text-gray-400 hover:text-white transition-colors">{{ __('welcome.nav.achievements') }}</a></li>
                        <li><a href="#why-us" class="text-gray-400 hover:text-white transition-colors">{{ __('welcome.nav.why_us') }}</a></li>
                        @auth
                            <li><a href="{{ route('dashboard.index') }}" class="text-brand-400 hover:text-brand-300 transition-colors font-semibold">← {{ __('welcome.nav.dashboard') }}</a></li>
                        @else
                            <li><a href="{{ route('login') }}" class="text-brand-400 hover:text-brand-300 transition-colors font-semibold">← {{ __('welcome.nav.login') }}</a></li>
                        @endauth
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-bold mb-4">{{ __('welcome.footer.contact_us') }}</h4>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-2 text-gray-400">
                            <x-icon name="mail" class="w-5 h-5" />
                            <span>info@codera.tech</span>
                        </li>
                        <li class="flex items-center gap-2 text-gray-400">
                            <x-icon name="phone" class="w-5 h-5" />
                            <span dir="ltr">+20 100 000 0000</span>
                        </li>
                        <li class="flex items-start gap-2 text-gray-400">
                            <x-icon name="map-pin" class="w-5 h-5 mt-1" />
                            <span>{{ __('welcome.footer.location') }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pt-8 border-t border-white/10 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-gray-400 text-sm">{{ __('welcome.footer.copyright') }}</p>
                <div class="flex gap-6 text-sm text-gray-400">
                    <a href="#" class="hover:text-white transition-colors">{{ __('welcome.footer.privacy') }}</a>
                    <a href="#" class="hover:text-white transition-colors">{{ __('welcome.footer.terms') }}</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
    document.addEventListener('DOMContentLoaded', () => {

        // ═══════════════════════════════════════════════════
        // 🌙 Dark Mode Toggle
        // ═══════════════════════════════════════════════════
        const themeToggle = document.getElementById('theme-toggle');
        const html = document.documentElement;

        const initTheme = () => {
            const saved = localStorage.getItem('theme');
            if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                html.classList.add('dark');
            } else {
                html.classList.remove('dark');
            }
        };
        initTheme();

        themeToggle?.addEventListener('click', () => {
            html.classList.toggle('dark');
            const isDark = html.classList.contains('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            
            themeToggle.classList.add('scale-125');
            setTimeout(() => themeToggle.classList.remove('scale-125'), 200);
        });

        // ═══════════════════════════════════════════════════
        // 🌐 Language Dropdown
        // ═══════════════════════════════════════════════════
        const langToggle = document.getElementById('lang-toggle');
        const langDropdown = document.getElementById('lang-dropdown');

        langToggle?.addEventListener('click', (e) => {
            e.stopPropagation();
            langDropdown.classList.toggle('hidden');
        });

        document.addEventListener('click', (e) => {
            if (!langDropdown?.contains(e.target) && !langToggle?.contains(e.target)) {
                langDropdown?.classList.add('hidden');
            }
        });

        // ═══════════════════════════════════════════════════
        // 📜 Scroll Reveal
        // ═══════════════════════════════════════════════════
        const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    
                    if (entry.target.querySelector('[data-count]')) {
                        const counters = entry.target.querySelectorAll('[data-count]');
                        counters.forEach(counter => {
                            const target = parseInt(counter.getAttribute('data-count'));
                            const duration = 2000;
                            const step = target / (duration / 16);
                            let current = 0;
                            
                            const updateCounter = () => {
                                current += step;
                                if (current < target) {
                                    counter.textContent = Math.floor(current) + '+';
                                    requestAnimationFrame(updateCounter);
                                } else {
                                    counter.textContent = target + '+';
                                }
                            };
                            updateCounter();
                        });
                    }
                }
            });
        }, observerOptions);

        document.querySelectorAll('.scroll-reveal').forEach(el => observer.observe(el));

        // ═══════════════════════════════════════════════════
        // 🔗 Smooth Scroll
        // ═══════════════════════════════════════════════════
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (href === '#') return;
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    langDropdown?.classList.add('hidden');
                }
            });
        });

        // ═══════════════════════════════════════════════════
        // 📊 Navbar Shadow
        // ═══════════════════════════════════════════════════
        const navbar = document.querySelector('nav');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('shadow-lg');
            } else {
                navbar.classList.remove('shadow-lg');
            }
        });
    });
    </script>
</body>
</html> --}}



{{-- resources/views/welcome.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" 
      dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}"
      class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('welcome.meta.title') }} - Codera Tech</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="icon" type="image/x-icon" href="{{ asset('defaults/images/codera-logo.jpeg') }}">
    <!-- Fontsource - IBM Plex Sans Arabic -->
    <link href="https://cdn.jsdelivr.net/fontsource/fonts/ibm-plex-sans-arabic@4.0.0/arabic-400-normal.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/fontsource/fonts/ibm-plex-sans-arabic@4.0.0/arabic-500-normal.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/fontsource/fonts/ibm-plex-sans-arabic@4.0.0/arabic-600-normal.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/fontsource/fonts/ibm-plex-sans-arabic@4.0.0/arabic-700-normal.min.css" rel="stylesheet">
    
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"IBM Plex Sans Arabic"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eef2ff', 100: '#e0e7ff', 200: '#c7d2fe', 300: '#a5b4fc',
                            400: '#818cf8', 500: '#6366f1', 600: '#4f46e5', 700: '#4338ca',
                            800: '#3730a3', 900: '#312e81', 950: '#1e1b4b',
                            // Codera Tech Blue
                            primary: '#0066cc',
                        }
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'float-delayed': 'float 6s ease-in-out 2s infinite',
                        'gradient': 'gradient 8s ease infinite',
                        'slide-up': 'slideUp 0.6s ease-out',
                        'fade-in': 'fadeIn 1s ease-out',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-20px)' },
                        },
                        gradient: {
                            '0%, 100%': { 'background-position': '0% 50%' },
                            '50%': { 'background-position': '100% 50%' },
                        },
                        slideUp: {
                            '0%': { transform: 'translateY(30px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        },
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                    }
                }
            }
        }
    </script>
    
    <style>
        * { font-family: 'IBM Plex Sans Arabic', sans-serif; }
        
        .gradient-text {
            background: linear-gradient(135deg, #0066cc 0%, #6366f1 50%, #ec4899 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .gradient-bg {
            background: linear-gradient(-45deg, #0066cc, #6366f1, #8b5cf6, #ec4899);
            background-size: 400% 400%;
            animation: gradient 8s ease infinite;
        }
        
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .dark .glass {
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .glass-dark {
            background: rgba(17, 24, 39, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .hero-pattern {
            background-image: 
                radial-gradient(circle at 25% 25%, rgba(0, 102, 204, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(99, 102, 241, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(139, 92, 246, 0.1) 0%, transparent 70%);
        }
        
        .dark .hero-pattern {
            background-image: 
                radial-gradient(circle at 25% 25%, rgba(0, 102, 204, 0.2) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(99, 102, 241, 0.2) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(139, 92, 246, 0.15) 0%, transparent 70%);
        }
        
        .card-hover { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px -10px rgba(0, 102, 204, 0.25);
        }
        .dark .card-hover:hover {
            box-shadow: 0 20px 40px -10px rgba(0, 102, 204, 0.4);
        }
        
        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.5;
            animation: float 8s ease-in-out infinite;
        }
        
        .grid-pattern {
            background-image: 
                linear-gradient(rgba(0, 102, 204, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 102, 204, 0.05) 1px, transparent 1px);
            background-size: 50px 50px;
        }
        
        .btn-shine { position: relative; overflow: hidden; }
        .btn-shine::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }
        .btn-shine:hover::before { left: 100%; }
        
        .scroll-reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease-out;
        }
        .scroll-reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        @keyframes gradient {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }
        
        ::-webkit-scrollbar { width: 10px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #0066cc, #6366f1);
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #0052a3, #4f46e5);
        }
        .dark ::-webkit-scrollbar-track { background: #1e293b; }
    </style>
</head>
<body class="bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 overflow-x-hidden transition-colors duration-300">

    <!-- Navbar -->
    <nav class="fixed top-0 left-0 right-0 z-50 glass">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        <img src="{{ asset('defaults/images/utjsaT01.svg') }}" alt="Codera Tech" class="h-10 w-auto">
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden lg:flex items-center gap-8">
                    <a href="#features" class="text-gray-700 dark:text-gray-300 hover:text-brand-primary dark:hover:text-brand-400 transition-colors font-medium">{{ __('welcome.nav.features') }}</a>
                    <a href="#roles" class="text-gray-700 dark:text-gray-300 hover:text-brand-primary dark:hover:text-brand-400 transition-colors font-medium">{{ __('welcome.nav.roles') }}</a>
                    <a href="#why-us" class="text-gray-700 dark:text-gray-300 hover:text-brand-primary dark:hover:text-brand-400 transition-colors font-medium">{{ __('welcome.nav.why_us') }}</a>
                    <a href="#contact" class="text-gray-700 dark:text-gray-300 hover:text-brand-primary dark:hover:text-brand-400 transition-colors font-medium">{{ __('welcome.nav.contact') }}</a>
                </div>

                <!-- Right Side: Language + Theme + Auth -->
                <div class="flex items-center gap-2">
                    
                    <!-- Language Switcher -->
                    <div class="relative">
                        <button id="lang-toggle" 
                                class="inline-flex items-center gap-1 px-3 py-2 text-sm font-semibold text-gray-700 dark:text-gray-300 hover:text-brand-primary dark:hover:text-brand-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-xl transition-all"
                                title="{{ __('welcome.nav.language') }}">
                            <x-icon name="world" class="w-5 h-5" />
                            <span class="hidden sm:inline">{{ app()->getLocale() === 'ar' ? 'AR' : 'EN' }}</span>
                            <x-icon name="chevron-down" class="w-4 h-4" />
                        </button>
                        
                        <div id="lang-dropdown" class="hidden absolute top-full mt-2 {{ app()->getLocale() === 'ar' ? 'left-0' : 'right-0' }} w-40 bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden z-50">
                            @foreach(['ar' => ['🇪🇬', 'العربية'], 'en' => ['🇬🇧', 'English']] as $locale => [$flag, $label])
                                <a href="{{ LaravelLocalization::getLocalizedURL($locale, null, [], true) }}" 
                                   class="flex items-center gap-3 px-4 py-3 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors {{ app()->getLocale() === $locale ? 'bg-brand-50 dark:bg-brand-900/30 text-brand-600 dark:text-brand-400' : 'text-gray-700 dark:text-gray-300' }}">
                                    <span class="text-lg">{{ $flag }}</span>
                                    <span class="font-semibold">{{ $label }}</span>
                                    @if(app()->getLocale() === $locale)
                                        <x-icon name="check" class="w-4 h-4 ms-auto" />
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Dark Mode Toggle -->
                    <button id="theme-toggle" 
                            class="inline-flex items-center justify-center w-10 h-10 text-gray-700 dark:text-gray-300 hover:text-brand-primary dark:hover:text-brand-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-xl transition-all"
                            title="{{ __('welcome.nav.toggle_theme') }}">
                        <x-icon name="sun" class="w-5 h-5 hidden dark:block" />
                        <x-icon name="moon" class="w-5 h-5 block dark:hidden" />
                    </button>

                    <!-- Divider -->
                    <div class="hidden sm:block w-px h-6 bg-gray-300 dark:bg-gray-700 mx-1"></div>

                    <!-- Auth Buttons -->
                    @auth
                        <div class="hidden md:flex items-center gap-3">
                            <div class="flex items-center gap-2">
                                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-brand-primary to-purple-600 flex items-center justify-center text-white font-bold text-sm">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <div class="text-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}">
                                    <div class="text-sm font-semibold text-gray-800 dark:text-gray-100 leading-tight">{{ auth()->user()->name }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400 leading-tight">
                                        @if(auth()->user()->hasRole('super-admin'))
                                            {{ __('welcome.roles.super_admin') }}
                                        @elseif(auth()->user()->hasRole('admin'))
                                            {{ __('welcome.roles.admin') }}
                                        @elseif(auth()->user()->hasRole('instructor'))
                                            {{ __('welcome.roles.instructor') }}
                                        @else
                                            {{ __('welcome.roles.staff') }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <a href="{{ route('dashboard.index') }}" class="btn-shine inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-brand-primary to-purple-600 text-white font-semibold rounded-xl shadow-lg shadow-brand-primary/30 hover:shadow-xl hover:shadow-brand-primary/40 hover:scale-105 transition-all">
                                <x-icon name="layout-grid" class="w-5 h-5" />
                                {{ __('welcome.nav.dashboard') }}
                            </a>
                        </div>
                        <a href="{{ route('dashboard.index') }}" class="md:hidden btn-shine inline-flex items-center justify-center w-10 h-10 bg-gradient-to-r from-brand-primary to-purple-600 text-white rounded-xl shadow-lg">
                            <x-icon name="layout-grid" class="w-5 h-5" />
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-shine inline-flex items-center gap-2 px-6 py-2.5 bg-gradient-to-r from-brand-primary to-purple-600 text-white font-semibold rounded-xl shadow-lg shadow-brand-primary/30 hover:shadow-xl hover:shadow-brand-primary/40 hover:scale-105 transition-all">
                            <x-icon name="login" class="w-5 h-5" />
                            <span class="hidden sm:inline">{{ __('welcome.nav.staff_login') }}</span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative min-h-screen flex items-center pt-20 hero-pattern grid-pattern overflow-hidden bg-white dark:bg-gray-900">
        <div class="blob bg-brand-primary w-96 h-96 top-20 -right-20 opacity-30"></div>
        <div class="blob bg-pink-400 w-80 h-80 bottom-20 -left-20 opacity-30" style="animation-delay: 2s;"></div>
        <div class="blob bg-purple-400 w-72 h-72 top-1/2 left-1/2 opacity-30" style="animation-delay: 4s;"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- Text Content -->
                <div class="space-y-8 animate-slide-up">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-brand-50 dark:bg-brand-900/30 border border-brand-200 dark:border-brand-700 rounded-full">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-primary opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-primary"></span>
                        </span>
                        <span class="text-sm font-semibold text-brand-primary dark:text-brand-300">{{ __('welcome.hero.badge') }}</span>
                    </div>

                    <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold leading-tight">
                        {{ __('welcome.hero.headline_1') }}
                        <br>
                        <span class="gradient-text">{{ __('welcome.hero.headline_2') }}</span>
                    </h1>

                    <p class="text-xl text-gray-600 dark:text-gray-300 leading-relaxed max-w-xl">
                        {{ __('welcome.hero.description') }}
                    </p>

                    <div class="flex flex-wrap gap-4">
                        @auth
                            <a href="{{ route('dashboard.index') }}" class="btn-shine group inline-flex items-center gap-3 px-8 py-4 bg-gradient-to-r from-brand-primary to-purple-600 text-white font-bold rounded-2xl shadow-xl shadow-brand-primary/30 hover:shadow-2xl hover:shadow-brand-primary/50 hover:scale-105 transition-all">
                                <x-icon name="layout-grid" class="w-6 h-6" />
                                <span>{{ __('welcome.hero.cta_dashboard') }}</span>
                            </a>
                            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="inline-flex items-center gap-3 px-8 py-4 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 font-bold rounded-2xl border-2 border-gray-200 dark:border-gray-700 hover:border-red-500 hover:text-red-600 dark:hover:text-red-400 transition-all">
                                <x-icon name="logout" class="w-5 h-5" />
                                <span>{{ __('welcome.hero.cta_logout') }}</span>
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                        @else
                            <a href="{{ route('login') }}" class="btn-shine group inline-flex items-center gap-3 px-8 py-4 bg-gradient-to-r from-brand-primary to-purple-600 text-white font-bold rounded-2xl shadow-xl shadow-brand-primary/30 hover:shadow-2xl hover:shadow-brand-primary/50 hover:scale-105 transition-all">
                                <span>{{ __('welcome.hero.cta_login') }}</span>
                                <x-icon name="arrow-left" class="w-5 h-5 group-hover:-translate-x-1 transition-transform" />
                            </a>
                            <a href="#contact" class="inline-flex items-center gap-3 px-8 py-4 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 font-bold rounded-2xl border-2 border-gray-200 dark:border-gray-700 hover:border-brand-primary hover:text-brand-primary dark:hover:text-brand-400 transition-all">
                                <x-icon name="phone" class="w-5 h-5" />
                                <span>{{ __('welcome.hero.cta_contact') }}</span>
                            </a>
                        @endauth
                    </div>

                    <!-- Trust Indicators -->
                    <div class="flex items-center gap-6 pt-4">
                        <div class="flex -space-x-3 {{ app()->getLocale() === 'ar' ? 'space-x-reverse' : '' }}">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-brand-primary to-brand-600 border-2 border-white dark:border-gray-900 flex items-center justify-center text-white font-bold text-sm">أ</div>
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-purple-400 to-pink-600 border-2 border-white dark:border-gray-900 flex items-center justify-center text-white font-bold text-sm">م</div>
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-pink-400 to-red-600 border-2 border-white dark:border-gray-900 flex items-center justify-center text-white font-bold text-sm">س</div>
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-amber-400 to-orange-600 border-2 border-white dark:border-gray-900 flex items-center justify-center text-white font-bold text-sm">+</div>
                        </div>
                        <div>
                            <div class="flex items-center gap-1">
                                @for($i = 0; $i < 5; $i++)
                                    <x-icon name="star-filled" class="w-5 h-5 text-amber-400" />
                                @endfor
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ __('welcome.hero.trust_text') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Hero Visual -->
                <div class="relative animate-fade-in">
                    <div class="relative glass rounded-3xl p-8 shadow-2xl animate-float">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <img src="{{ asset('defaults/images/utjsaT01.svg') }}" alt="Codera Tech" class="h-10 w-auto">
                                </div>
                                <div class="flex gap-1">
                                    <div class="w-2 h-2 rounded-full bg-red-400"></div>
                                    <div class="w-2 h-2 rounded-full bg-amber-400"></div>
                                    <div class="w-2 h-2 rounded-full bg-green-400"></div>
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-3">
                                <div class="bg-gradient-to-br from-brand-primary to-brand-600 rounded-2xl p-4 text-white">
                                    <div class="text-2xl font-bold">+250</div>
                                    <div class="text-xs opacity-80 mt-1">{{ __('welcome.hero.stat_courses') }}</div>
                                </div>
                                <div class="bg-gradient-to-br from-purple-500 to-pink-600 rounded-2xl p-4 text-white">
                                    <div class="text-2xl font-bold">+1.5K</div>
                                    <div class="text-xs opacity-80 mt-1">{{ __('welcome.hero.stat_students') }}</div>
                                </div>
                                <div class="bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl p-4 text-white">
                                    <div class="text-2xl font-bold">+50</div>
                                    <div class="text-xs opacity-80 mt-1">{{ __('welcome.hero.stat_instructors') }}</div>
                                </div>
                            </div>

                            <div class="bg-white/50 dark:bg-gray-800/50 rounded-2xl p-4 space-y-3">
                                <div class="flex justify-between text-sm">
                                    <span class="font-semibold text-gray-900 dark:text-gray-100">{{ __('welcome.hero.progress_label') }}</span>
                                    <span class="text-brand-primary dark:text-brand-400 font-bold">87%</span>
                                </div>
                                <div class="h-2 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                                    <div class="h-full w-[87%] gradient-bg rounded-full"></div>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <div class="flex items-center gap-3 p-3 bg-white/50 dark:bg-gray-800/50 rounded-xl">
                                    <div class="w-8 h-8 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center">
                                        <x-icon name="coin" class="w-4 h-4 text-green-600 dark:text-green-400" />
                                    </div>
                                    <div class="flex-1">
                                        <div class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ __('welcome.hero.activity_payment') }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ __('welcome.hero.activity_payment_time') }}</div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 p-3 bg-white/50 dark:bg-gray-800/50 rounded-xl">
                                    <div class="w-8 h-8 bg-brand-100 dark:bg-brand-900/30 rounded-lg flex items-center justify-center">
                                        <x-icon name="clipboard-check" class="w-4 h-4 text-brand-primary dark:text-brand-400" />
                                    </div>
                                    <div class="flex-1">
                                        <div class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ __('welcome.hero.activity_attendance') }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ __('welcome.hero.activity_attendance_time') }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="absolute -top-6 -right-6 glass rounded-2xl p-4 shadow-xl animate-float-delayed">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-green-100 dark:bg-green-900/30 rounded-xl flex items-center justify-center">
                                <x-icon name="trending-up" class="w-6 h-6 text-green-600 dark:text-green-400" />
                            </div>
                            <div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">{{ __('welcome.hero.float_growth') }}</div>
                                <div class="font-bold text-green-600 dark:text-green-400">+45%</div>
                            </div>
                        </div>
                    </div>

                    <div class="absolute -bottom-6 -left-6 glass rounded-2xl p-4 shadow-xl animate-float" style="animation-delay: 1s;">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-brand-100 dark:bg-brand-900/30 rounded-xl flex items-center justify-center">
                                <x-icon name="shield-check" class="w-6 h-6 text-brand-primary dark:text-brand-400" />
                            </div>
                            <div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">{{ __('welcome.hero.float_secure') }}</div>
                                <div class="font-bold text-gray-900 dark:text-gray-100">{{ __('welcome.hero.float_ssl') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce">
            <x-icon name="chevron-down" class="w-6 h-6 text-gray-400" />
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-24 bg-gradient-to-b from-white to-gray-50 dark:from-gray-900 dark:to-gray-800 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 scroll-reveal">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-brand-50 dark:bg-brand-900/30 border border-brand-200 dark:border-brand-700 rounded-full mb-4">
                    <span class="text-sm font-semibold text-brand-primary dark:text-brand-300">{{ __('welcome.features.badge') }}</span>
                </div>
                <h2 class="text-4xl md:text-5xl font-bold mb-6 text-gray-900 dark:text-white">
                    {{ __('welcome.features.title_1') }}
                    <span class="gradient-text">{{ __('welcome.features.title_2') }}</span>
                </h2>
                <p class="text-xl text-gray-600 dark:text-gray-300">{{ __('welcome.features.subtitle') }}</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach([
                    ['icon' => 'book', 'color' => 'from-brand-primary to-brand-600', 'title' => __('welcome.features.f1_title'), 'desc' => __('welcome.features.f1_desc')],
                    ['icon' => 'users', 'color' => 'from-purple-500 to-pink-600', 'title' => __('welcome.features.f2_title'), 'desc' => __('welcome.features.f2_desc'), 'delay' => '0.1s'],
                    ['icon' => 'calendar', 'color' => 'from-amber-500 to-orange-600', 'title' => __('welcome.features.f3_title'), 'desc' => __('welcome.features.f3_desc'), 'delay' => '0.2s'],
                    ['icon' => 'wallet', 'color' => 'from-green-500 to-emerald-600', 'title' => __('welcome.features.f4_title'), 'desc' => __('welcome.features.f4_desc')],
                    ['icon' => 'building', 'color' => 'from-red-500 to-rose-600', 'title' => __('welcome.features.f5_title'), 'desc' => __('welcome.features.f5_desc'), 'delay' => '0.1s'],
                    ['icon' => 'chart-bar', 'color' => 'from-cyan-500 to-blue-600', 'title' => __('welcome.features.f6_title'), 'desc' => __('welcome.features.f6_desc'), 'delay' => '0.2s'],
                ] as $feature)
                    <div class="scroll-reveal card-hover group bg-white dark:bg-gray-800 rounded-3xl p-8 border border-gray-100 dark:border-gray-700 shadow-sm" style="{{ isset($feature['delay']) ? 'transition-delay: ' . $feature['delay'] : '' }}">
                        <div class="w-14 h-14 bg-gradient-to-br {{ $feature['color'] }} rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                            <x-icon name="{{ $feature['icon'] }}" class="w-7 h-7 text-white" />
                        </div>
                        <h3 class="text-xl font-bold mb-3 text-gray-900 dark:text-white">{{ $feature['title'] }}</h3>
                        <p class="text-gray-600 dark:text-gray-400 leading-relaxed">{{ $feature['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Roles Section -->
    <section id="roles" class="py-24 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 scroll-reveal">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-purple-50 dark:bg-purple-900/30 border border-purple-200 dark:border-purple-700 rounded-full mb-4">
                    <span class="text-sm font-semibold text-purple-700 dark:text-purple-300">{{ __('welcome.roles.badge') }}</span>
                </div>
                <h2 class="text-4xl md:text-5xl font-bold mb-6 text-gray-900 dark:text-white">
                    {{ __('welcome.roles.title_1') }}
                    <span class="gradient-text">{{ __('welcome.roles.title_2') }}</span>
                </h2>
                <p class="text-xl text-gray-600 dark:text-gray-300">{{ __('welcome.roles.subtitle') }}</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Admin Role -->
                <div class="scroll-reveal card-hover bg-gradient-to-br from-brand-50 to-purple-50 dark:from-brand-900/20 dark:to-purple-900/20 rounded-3xl p-8 border border-brand-100 dark:border-brand-800">
                    <div class="w-16 h-16 bg-gradient-to-br from-brand-primary to-purple-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                        <x-icon name="settings" class="w-8 h-8 text-white" />
                    </div>
                    <h3 class="text-2xl font-bold mb-3 text-gray-900 dark:text-white">{{ __('welcome.roles.admin_title') }}</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-6">{{ __('welcome.roles.admin_desc') }}</p>
                    <ul class="space-y-3">
                        @foreach([__('welcome.roles.admin_f1'), __('welcome.roles.admin_f2'), __('welcome.roles.admin_f3'), __('welcome.roles.admin_f4')] as $feature)
                            <li class="flex items-start gap-2">
                                <x-icon name="check" class="w-5 h-5 text-green-600 dark:text-green-400 flex-shrink-0 mt-0.5" />
                                <span class="text-gray-700 dark:text-gray-300">{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Instructor Role -->
                <div class="scroll-reveal card-hover bg-gradient-to-br from-purple-50 to-pink-50 dark:from-purple-900/20 dark:to-pink-900/20 rounded-3xl p-8 border border-purple-100 dark:border-purple-800" style="transition-delay: 0.1s;">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-pink-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                        <x-icon name="graduation-cap" class="w-8 h-8 text-white" />
                    </div>
                    <h3 class="text-2xl font-bold mb-3 text-gray-900 dark:text-white">{{ __('welcome.roles.instructor_title') }}</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-6">{{ __('welcome.roles.instructor_desc') }}</p>
                    <ul class="space-y-3">
                        @foreach([__('welcome.roles.instructor_f1'), __('welcome.roles.instructor_f2'), __('welcome.roles.instructor_f3'), __('welcome.roles.instructor_f4')] as $feature)
                            <li class="flex items-start gap-2">
                                <x-icon name="check" class="w-5 h-5 text-green-600 dark:text-green-400 flex-shrink-0 mt-0.5" />
                                <span class="text-gray-700 dark:text-gray-300">{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Staff Role -->
                <div class="scroll-reveal card-hover bg-gradient-to-br from-amber-50 to-orange-50 dark:from-amber-900/20 dark:to-orange-900/20 rounded-3xl p-8 border border-amber-100 dark:border-amber-800" style="transition-delay: 0.2s;">
                    <div class="w-16 h-16 bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                        <x-icon name="briefcase" class="w-8 h-8 text-white" />
                    </div>
                    <h3 class="text-2xl font-bold mb-3 text-gray-900 dark:text-white">{{ __('welcome.roles.staff_title') }}</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-6">{{ __('welcome.roles.staff_desc') }}</p>
                    <ul class="space-y-3">
                        @foreach([__('welcome.roles.staff_f1'), __('welcome.roles.staff_f2'), __('welcome.roles.staff_f3'), __('welcome.roles.staff_f4')] as $feature)
                            <li class="flex items-start gap-2">
                                <x-icon name="check" class="w-5 h-5 text-green-600 dark:text-green-400 flex-shrink-0 mt-0.5" />
                                <span class="text-gray-700 dark:text-gray-300">{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Us Section -->
    <section id="why-us" class="py-24 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="scroll-reveal">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-brand-50 dark:bg-brand-900/30 border border-brand-200 dark:border-brand-700 rounded-full mb-4">
                        <span class="text-sm font-semibold text-brand-primary dark:text-brand-300">{{ __('welcome.why.badge') }}</span>
                    </div>
                    <h2 class="text-4xl md:text-5xl font-bold mb-6 leading-tight text-gray-900 dark:text-white">
                        {{ __('welcome.why.title_1') }}
                        <span class="gradient-text">{{ __('welcome.why.title_2') }}</span>
                    </h2>
                    <p class="text-xl text-gray-600 dark:text-gray-300 mb-8 leading-relaxed">{{ __('welcome.why.description') }}</p>

                    <div class="space-y-6">
                        @foreach([
                            ['color' => 'green', 'title' => __('welcome.why.f1_title'), 'desc' => __('welcome.why.f1_desc')],
                            ['color' => 'brand', 'title' => __('welcome.why.f2_title'), 'desc' => __('welcome.why.f2_desc')],
                            ['color' => 'purple', 'title' => __('welcome.why.f3_title'), 'desc' => __('welcome.why.f3_desc')],
                            ['color' => 'amber', 'title' => __('welcome.why.f4_title'), 'desc' => __('welcome.why.f4_desc')],
                        ] as $feature)
                            <div class="flex gap-4">
                                <div class="flex-shrink-0 w-12 h-12 bg-{{ $feature['color'] }}-100 dark:bg-{{ $feature['color'] }}-900/30 rounded-2xl flex items-center justify-center">
                                    <x-icon name="check" class="w-6 h-6 text-{{ $feature['color'] }}-600 dark:text-{{ $feature['color'] }}-400" />
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold mb-1 text-gray-900 dark:text-white">{{ $feature['title'] }}</h3>
                                    <p class="text-gray-600 dark:text-gray-400">{{ $feature['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="relative scroll-reveal">
                    <div class="relative">
                        <div class="bg-gradient-to-br from-brand-primary via-purple-500 to-pink-500 rounded-3xl p-1 shadow-2xl">
                            <div class="bg-white dark:bg-gray-800 rounded-3xl p-8">
                                <div class="space-y-6">
                                    <div class="flex items-center gap-4">
                                        <img src="{{ asset('defaults/images/utjsaT01.svg') }}" alt="Codera Tech" class="h-16 w-auto">
                                        <div>
                                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Codera Tech</h3>
                                            <p class="text-gray-500 dark:text-gray-400">{{ __('welcome.why.card_subtitle') }}</p>
                                        </div>
                                    </div>

                                    <div class="space-y-4">
                                        @foreach([
                                            ['label' => __('welcome.why.bar1_label'), 'value' => 98, 'color' => 'from-brand-primary to-brand-600', 'text' => 'text-brand-primary dark:text-brand-400'],
                                            ['label' => __('welcome.why.bar2_label'), 'value' => 99, 'color' => 'from-purple-500 to-pink-500', 'text' => 'text-purple-600 dark:text-purple-400'],
                                            ['label' => __('welcome.why.bar3_label'), 'value' => 97, 'color' => 'from-amber-500 to-orange-500', 'text' => 'text-amber-600 dark:text-amber-400'],
                                        ] as $bar)
                                            <div>
                                                <div class="flex justify-between text-sm mb-2">
                                                    <span class="font-semibold text-gray-900 dark:text-gray-100">{{ $bar['label'] }}</span>
                                                    <span class="{{ $bar['text'] }} font-bold">{{ $bar['value'] }}%</span>
                                                </div>
                                                <div class="h-3 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                                                    <div class="h-full w-[{{ $bar['value'] }}%] bg-gradient-to-r {{ $bar['color'] }} rounded-full"></div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="flex flex-wrap gap-2 pt-4 border-t border-gray-200 dark:border-gray-700">
                                        <span class="px-3 py-1 bg-brand-50 dark:bg-brand-900/30 text-brand-primary dark:text-brand-300 text-xs font-semibold rounded-full">{{ __('welcome.why.badge1') }}</span>
                                        <span class="px-3 py-1 bg-green-50 dark:bg-green-900/30 text-green-700 dark:text-green-300 text-xs font-semibold rounded-full">{{ __('welcome.why.badge2') }}</span>
                                        <span class="px-3 py-1 bg-purple-50 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 text-xs font-semibold rounded-full">{{ __('welcome.why.badge3') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="absolute -top-4 -right-4 w-20 h-20 gradient-bg rounded-2xl opacity-50 animate-float"></div>
                        <div class="absolute -bottom-4 -left-4 w-16 h-16 bg-gradient-to-br from-pink-500 to-rose-500 rounded-2xl opacity-50 animate-float-delayed"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 relative overflow-hidden">
        <div class="absolute inset-0 bg-gray-900 dark:bg-black"></div>
        <div class="absolute inset-0 hero-pattern opacity-30"></div>
        <div class="blob bg-brand-primary w-96 h-96 top-0 right-0 opacity-30"></div>
        <div class="blob bg-pink-500 w-96 h-96 bottom-0 left-0 opacity-30" style="animation-delay: 3s;"></div>

        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="scroll-reveal">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 border border-white/20 rounded-full mb-6">
                    <span class="text-sm font-semibold text-white">{{ __('welcome.cta.badge') }}</span>
                </div>
                <h2 class="text-4xl md:text-6xl font-bold text-white mb-6 leading-tight">
                    @auth
                        {{ __('welcome.cta.title_auth_1') }}
                        <br>
                        <span class="gradient-text">{{ __('welcome.cta.title_auth_2') }}</span>
                    @else
                        {{ __('welcome.cta.title_guest_1') }}
                        <br>
                        <span class="gradient-text">{{ __('welcome.cta.title_guest_2') }}</span>
                    @endauth
                </h2>
                <p class="text-xl text-gray-300 mb-10 max-w-2xl mx-auto">
                    @auth
                        {{ __('welcome.cta.desc_auth') }}
                    @else
                        {{ __('welcome.cta.desc_guest') }}
                    @endauth
                </p>

                <div class="flex flex-wrap gap-4 justify-center">
                    @auth
                        <a href="{{ route('dashboard.index') }}" class="btn-shine group inline-flex items-center gap-3 px-10 py-5 bg-white text-gray-900 font-bold rounded-2xl shadow-2xl hover:scale-105 transition-all">
                            <x-icon name="layout-grid" class="w-6 h-6" />
                            <span>{{ __('welcome.cta.btn_dashboard') }}</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-shine group inline-flex items-center gap-3 px-10 py-5 bg-white text-gray-900 font-bold rounded-2xl shadow-2xl hover:scale-105 transition-all">
                            <span>{{ __('welcome.cta.btn_login') }}</span>
                            <x-icon name="arrow-left" class="w-5 h-5 group-hover:-translate-x-1 transition-transform" />
                        </a>
                        <a href="#contact" class="inline-flex items-center gap-3 px-10 py-5 bg-white/10 backdrop-blur border border-white/20 text-white font-bold rounded-2xl hover:bg-white/20 transition-all">
                            <span>{{ __('welcome.cta.btn_contact') }}</span>
                        </a>
                    @endauth
                </div>

                <div class="flex flex-wrap justify-center gap-8 mt-12 text-white/60">
                    @foreach([
                        ['icon' => 'shield-check', 'text' => __('welcome.cta.trust1')],
                        ['icon' => 'bolt', 'text' => __('welcome.cta.trust2')],
                        ['icon' => 'key', 'text' => __('welcome.cta.trust3')],
                    ] as $trust)
                        <div class="flex items-center gap-2">
                            <x-icon name="{{ $trust['icon'] }}" class="w-5 h-5" />
                            <span class="text-sm">{{ $trust['text'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="bg-gray-900 dark:bg-black text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-12 mb-12">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <img src="{{ asset('defaults/images/utjsaT01.svg') }}" alt="Codera Tech" class="h-12 w-auto">
                    </div>
                    <p class="text-gray-400 leading-relaxed mb-6 max-w-md">{{ __('welcome.footer.description') }}</p>
                    <div class="flex gap-3">
                        @foreach([
                            ['icon' => 'brand-facebook', 'label' => 'Facebook', 'url' => 'https://tr.ee/y3LD8mqbVX'],
                            ['icon' => 'brand-instagram', 'label' => 'Instagram', 'url' => 'https://www.instagram.com/coderatechacademy'],
                            ['icon' => 'brand-twitter', 'label' => 'Twitter', 'url' => 'https://x.com/coderatechacademy'],
                            ['icon' => 'brand-whatsapp', 'label' => 'WhatsApp', 'url' => 'https://wa.me/201004728742'],
                        ] as $social)
                            <a href="{{ $social['url'] }}" target="_blank" aria-label="{{ $social['label'] }}" class="w-10 h-10 bg-white/10 hover:bg-brand-primary rounded-xl flex items-center justify-center transition-colors">
                                <x-icon name="{{ $social['icon'] }}" class="w-5 h-5" />
                            </a>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h4 class="text-lg font-bold mb-4">{{ __('welcome.footer.quick_links') }}</h4>
                    <ul class="space-y-3">
                        <li><a href="#features" class="text-gray-400 hover:text-white transition-colors">{{ __('welcome.nav.features') }}</a></li>
                        <li><a href="#roles" class="text-gray-400 hover:text-white transition-colors">{{ __('welcome.nav.roles') }}</a></li>
                        <li><a href="#why-us" class="text-gray-400 hover:text-white transition-colors">{{ __('welcome.nav.why_us') }}</a></li>
                        @auth
                            <li><a href="{{ route('dashboard.index') }}" class="text-brand-400 hover:text-brand-300 transition-colors font-semibold">← {{ __('welcome.nav.dashboard') }}</a></li>
                        @else
                            <li><a href="{{ route('login') }}" class="text-brand-400 hover:text-brand-300 transition-colors font-semibold">← {{ __('welcome.nav.login') }}</a></li>
                        @endauth
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-bold mb-4">{{ __('welcome.footer.contact_us') }}</h4>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-2 text-gray-400">
                            <x-icon name="mail" class="w-5 h-5" />
                            <span>coderatechacademy@gmail.com</span>
                        </li>
                        <li class="flex items-center gap-2 text-gray-400">
                            <x-icon name="phone" class="w-5 h-5" />
                            <span dir="ltr">01004728742</span>
                        </li>
                        <li class="flex items-start gap-2 text-gray-400">
                            <x-icon name="map-pin" class="w-5 h-5 mt-1" />
                            <span>{{ __('welcome.footer.location') }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pt-8 border-t border-white/10 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-gray-400 text-sm">{{ __('welcome.footer.copyright') }}</p>
                <div class="flex gap-6 text-sm text-gray-400">
                    <a href="#" class="hover:text-white transition-colors">{{ __('welcome.footer.privacy') }}</a>
                    <a href="#" class="hover:text-white transition-colors">{{ __('welcome.footer.terms') }}</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
    document.addEventListener('DOMContentLoaded', () => {

        // Dark Mode Toggle
        const themeToggle = document.getElementById('theme-toggle');
        const html = document.documentElement;

        const initTheme = () => {
            const saved = localStorage.getItem('theme');
            if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                html.classList.add('dark');
            } else {
                html.classList.remove('dark');
            }
        };
        initTheme();

        themeToggle?.addEventListener('click', () => {
            html.classList.toggle('dark');
            const isDark = html.classList.contains('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            
            themeToggle.classList.add('scale-125');
            setTimeout(() => themeToggle.classList.remove('scale-125'), 200);
        });

        // Language Dropdown
        const langToggle = document.getElementById('lang-toggle');
        const langDropdown = document.getElementById('lang-dropdown');

        langToggle?.addEventListener('click', (e) => {
            e.stopPropagation();
            langDropdown.classList.toggle('hidden');
        });

        document.addEventListener('click', (e) => {
            if (!langDropdown?.contains(e.target) && !langToggle?.contains(e.target)) {
                langDropdown?.classList.add('hidden');
            }
        });

        // Scroll Reveal
        const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.scroll-reveal').forEach(el => observer.observe(el));

        // Smooth Scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (href === '#') return;
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    langDropdown?.classList.add('hidden');
                }
            });
        });

        // Navbar Shadow
        const navbar = document.querySelector('nav');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('shadow-lg');
            } else {
                navbar.classList.remove('shadow-lg');
            }
        });
    });
    </script>
</body>
</html>