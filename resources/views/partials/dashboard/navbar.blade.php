{{-- resource.views.partials.dashboard.navbar --}}
<header class="navbar navbar-expand-md d-print-none">
  <div class="container-xl">
    <!-- BEGIN NAVBAR TOGGLER -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu"
      aria-controls="navbar-menu" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
      <span class="navbar-toggler-icon"></span>
    </button>
    <!-- END NAVBAR TOGGLER -->

    <!-- BEGIN NAVBAR LOGO -->
    <div class="text-center mb-0">
      <a href="{{ route('home') }}" class="navbar-brand">
        <div style="background-color: var(--tblr-primary); padding: 0.02rem 0.05rem; border-radius: 0.05rem;">
          <img src="{{ asset('defaults/images/picsvg_download.svg') }}" alt="Codera Tech" width="30" height="9">
        </div>
      </a>
    </div>
    <!-- END NAVBAR LOGO -->

    <div class="navbar-nav flex-row order-md-last">
      <!-- Language Switcher -->
      <div class="nav-item dropdown me-3">
        <a href="#" class="nav-link px-0" data-bs-toggle="dropdown" tabindex="-1"
          aria-label="{{ __('Select Language') }}">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
            stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
            <circle cx="12" cy="12" r="9" />
            <line x1="3.6" y1="9" x2="20.4" y2="9" />
            <line x1="3.6" y1="15" x2="20.4" y2="15" />
            <path d="M11.5 3a17 17 0 0 0 0 18" />
            <path d="M12.5 3a17 17 0 0 1 0 18" />
          </svg>
          <span class="d-none d-md-inline">{{ strtoupper(LaravelLocalization::getCurrentLocale()) }}</span>
        </a>
        <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
          @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
            <a class="dropdown-item {{ $localeCode === LaravelLocalization::getCurrentLocale() ? 'active' : '' }}"
              href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
              {{ $properties['native'] }}
            </a>
          @endforeach
        </div>
      </div>

      <!-- Theme Switcher -->
      <div class="nav-item">
        <a href="?theme=dark" class="nav-link px-0 hide-theme-dark" title="{{ __('Enable dark mode') }}"
          data-bs-toggle="tooltip" data-bs-placement="bottom">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
            <path d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454z" />
          </svg>
        </a>
        <a href="?theme=light" class="nav-link px-0 hide-theme-light" title="{{ __('Enable light mode') }}"
          data-bs-toggle="tooltip" data-bs-placement="bottom">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
            <path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
            <path d="M3 12h1m8 -9v1m8 8h1m-9 8v1m-6.4 -15.4l.7 .7m12.1 -.7l-.7 .7m0 11.4l.7 .7m-12.1 -.7l-.7 .7" />
          </svg>
        </a>
      </div>

      <!-- Notifications -->
      <div class="nav-item dropdown">
        <a href="#" class="nav-link px-0" data-bs-toggle="dropdown" tabindex="-1"
          aria-label="{{ __('Show notifications') }}">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
            stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path d="M10 5a2 2 0 1 1 4 0a7 7 0 0 1 4 6v3a4 4 0 0 0 2 3h-16a4 4 0 0 0 2 -3v-3a7 7 0 0 1 4 -6" />
            <path d="M9 17v1a3 3 0 0 0 6 0v-1" />
          </svg>
          {{-- @if(auth()->user()->unreadNotifications->count() > 0)
          <span class="badge bg-red">{{ auth()->user()->unreadNotifications->count() }}</span>
          @endif --}}
        </a>
        <!-- Notifications dropdown content would go here -->
      </div>

      <!-- User Menu -->
      <div class="nav-item dropdown">
        <a href="#" class="nav-link d-flex lh-1 p-0 px-2" data-bs-toggle="dropdown"
          aria-label="{{ __('Open user menu') }}">
          @if(auth()->user()->avatar_url)
            <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="avatar avatar-sm">
          @else
            <span class="avatar avatar-sm">{{ substr(auth()->user()->name, 0, 2) }}</span>
          @endif
          <div class="d-none d-xl-block ps-2">
            <div>{{ auth()->user()->name }}</div>
            <div class="mt-1 small text-secondary">{{ auth()->user()->email }}</div>
          </div>
        </a>

        <!-- User Menu Dropdown -->
        <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
          <a href="{{ route('dashboard.profile.show') }}" class="dropdown-item">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon dropdown-item-icon" width="24" height="24"
              viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
              stroke-linejoin="round">
              <path stroke="none" d="M0 0h24v24H0z" fill="none" />
              <circle cx="12" cy="7" r="4" />
              <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
            </svg>
            {{ __('Profile') }}
          </a>

          <div class="dropdown-divider"></div>

          <!-- Logout -->
          <form method="POST" action="{{ route('logout') }}" class="d-inline">
            @csrf
            <button type="submit" class="dropdown-item text-danger">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon dropdown-item-icon" width="24" height="24"
                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2" />
                <path d="M7 12h14l-3 -3m0 6l3 -3" />
              </svg>
              {{ __('Logout') }}
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</header>
