{{-- resource.views.partials.dashboard.navbar --}}
<header class="navbar navbar-expand-md d-print-none">
  <div class="container-xl">
    <!-- BEGIN NAVBAR TOGGLER -->
    <button
      class="navbar-toggler"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#navbar-menu"
      aria-controls="navbar-menu"
      aria-expanded="false"
      aria-label="{{ __('Toggle navigation') }}"
    >
      <span class="navbar-toggler-icon"></span>
    </button>
    <!-- END NAVBAR TOGGLER -->
    
    <!-- BEGIN NAVBAR LOGO -->
    <div class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-md-3">
      <a href="{{ route('dashboard.index') }}" aria-label="{{ config('app.name', 'Dashboard') }}">
        <img src="{{ asset('defaults/images/codera-logo.jpeg') }}" width="110" height="32" alt="{{ config('app.name') }}" class="navbar-brand-image">
      </a>
    </div>
    <!-- END NAVBAR LOGO -->
    
    <div class="navbar-nav flex-row order-md-last">
      <!-- Language Switcher -->
      <div class="nav-item dropdown d-none d-md-flex me-3">
        <a href="#" class="nav-link px-0" data-bs-toggle="dropdown" tabindex="-1" aria-label="{{ __('Select Language') }}">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
            <circle cx="12" cy="12" r="9"/>
            <line x1="3.6" y1="9" x2="20.4" y2="9"/>
            <line x1="3.6" y1="15" x2="20.4" y2="15"/>
            <path d="M11.5 3a17 17 0 0 0 0 18"/>
            <path d="M12.5 3a17 17 0 0 1 0 18"/>
          </svg>
          {{ strtoupper(LaravelLocalization::getCurrentLocale()) }}
        </a>
        <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
          @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
            <a 
              class="dropdown-item {{ $localeCode === LaravelLocalization::getCurrentLocale() ? 'active' : '' }}" 
              href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
            >
              {{ $properties['native'] }}
            </a>
          @endforeach
        </div>
      </div>

      <!-- Theme Switcher -->
      <div class="d-none d-md-flex">
        <div class="nav-item">
          <a href="?theme=dark" class="nav-link px-0 hide-theme-dark" title="{{ __('Enable dark mode') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
              <path d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454z" />
            </svg>
          </a>
          <a href="?theme=light" class="nav-link px-0 hide-theme-light" title="{{ __('Enable light mode') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
              <path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
              <path d="M3 12h1m8 -9v1m8 8h1m-9 8v1m-6.4 -15.4l.7 .7m12.1 -.7l-.7 .7m0 11.4l.7 .7m-12.1 -.7l-.7 .7" />
            </svg>
          </a>
        </div>
        
        <!-- Notifications -->
        <div class="nav-item dropdown d-none d-md-flex">
          <a href="#" class="nav-link px-0" data-bs-toggle="dropdown" tabindex="-1" aria-label="{{ __('Show notifications') }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
              <path d="M10 5a2 2 0 1 1 4 0a7 7 0 0 1 4 6v3a4 4 0 0 0 2 3h-16a4 4 0 0 0 2 -3v-3a7 7 0 0 1 4 -6" />
              <path d="M9 17v1a3 3 0 0 0 6 0v-1" />
            </svg>
            {{-- @if(auth()->user()->unreadNotifications->count() > 0)
              <span class="badge bg-red">{{ auth()->user()->unreadNotifications->count() }}</span>
            @endif --}}
          </a>
          <!-- Notifications dropdown content would go here -->
        </div>
      </div>
      <!-- User Menu -->
      <div class="nav-item dropdown">
        <a href="#" class="nav-link d-flex lh-1 p-0 px-2" data-bs-toggle="dropdown" aria-label="{{ __('Open user menu') }}">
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
            <svg xmlns="http://www.w3.org/2000/svg" class="icon dropdown-item-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
              <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
              <circle cx="12" cy="7" r="4"/>
              <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
            </svg>
            {{ __('Profile') }}
          </a>
          
          <div class="dropdown-divider"></div>
          
          <!-- Logout -->
          <form method="POST" action="{{ route('logout') }}" class="d-inline">
            @csrf
            <button type="submit" class="dropdown-item text-danger">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon dropdown-item-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2"/>
                <path d="M7 12h14l-3 -3m0 6l3 -3"/>
              </svg>
              {{ __('Logout') }}
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</header>

<div class="navbar-expand-md">
  <div class="collapse navbar-collapse" id="navbar-menu">
    <div class="navbar">
      <div class="container-xl">
        <div class="row flex-column flex-md-row flex-fill align-items-center">
          <div class="col">
            <!-- BEGIN NAVBAR MENU -->
            <ul class="navbar-nav">
              <!-- Dashboard Home -->
              <li class="nav-item {{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('dashboard.index') }}">
                  <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M5 12l-2 0l9 -9l9 9l-2 0" />
                      <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" />
                      <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" />
                    </svg>
                  </span>
                  <span class="nav-link-title">{{ __('Dashboard') }}</span>
                </a>
              </li>
              
              <!-- Users Management -->
              <li class="nav-item {{ request()->routeIs('dashboard.users.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('dashboard.users.index') }}">
                  <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <circle cx="9" cy="7" r="4"/>
                      <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
                      <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                      <path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/>
                    </svg>
                  </span>
                  <span class="nav-link-title">{{ __('Users') }}</span>
                </a>
              </li>

              <!-- Roles Management -->
              <li class="nav-item {{ request()->routeIs('dashboard.roles.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('dashboard.roles.index') }}">
                  <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <circle cx="9" cy="7" r="4"/>
                      <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
                      <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                      <path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/>
                    </svg>
                  </span>
                  <span class="nav-link-title">{{ __('Roles') }}</span>
                </a>
              </li>

              <!-- Permissions Management -->
              <li class="nav-item {{ request()->routeIs('dashboard.permissions.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('dashboard.permissions.index') }}">
                  <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <circle cx="9" cy="7" r="4"/>
                      <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
                      <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                      <path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/>
                    </svg>
                  </span>
                  <span class="nav-link-title">{{ __('Permissions') }}</span>
                </a>
              </li>

              
              <!-- Email Management -->
              <li class="nav-item dropdown {{ request()->routeIs('dashboard.emails.*') ? 'active' : '' }}">
                <a class="nav-link dropdown-toggle" href="#navbar-emails" data-bs-toggle="dropdown" role="button">
                  <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <rect x="2" y="4" width="20" height="16" rx="2"/>
                      <path d="M2 6l10 6l10-6"/>
                    </svg>
                  </span>
                  <span class="nav-link-title">{{ __('Emails') }}</span>
                </a>
                <div class="dropdown-menu">
                  <a class="dropdown-item" href="{{ route('dashboard.emails.index') }}">{{ __('All Emails') }}</a>
                  <a class="dropdown-item" href="{{ route('dashboard.emails.create') }}">{{ __('Send Email') }}</a>
                  <div class="dropdown-divider"></div>
                  <a class="dropdown-item" href="{{ route('dashboard.email-templates.index') }}">{{ __('Templates') }}</a>
                </div>
              </li>

              <!-- Branches Management -->
              <li class="nav-item {{ request()->routeIs('dashboard.branches.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('dashboard.branches.index') }}">
                  <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <circle cx="9" cy="7" r="4"/>
                      <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
                      <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                      <path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/>
                    </svg>
                  </span>
                  <span class="nav-link-title">{{ __('Branches') }}</span>
                </a>
              </li>

              <!-- Students Management -->
              <li class="nav-item {{ request()->routeIs('dashboard.students.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('dashboard.students.index') }}">
                  <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <circle cx="9" cy="7" r="4"/>
                      <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
                      <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                      <path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/>
                    </svg>
                  </span>
                  <span class="nav-link-title">{{ __('Students') }}</span>
                </a>
              </li>

              <!-- Coruses Management -->
              <li class="nav-item {{ request()->routeIs('dashboard.courses.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('dashboard.courses.index') }}">
                  <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <circle cx="9" cy="7" r="4"/>
                      <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
                      <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                      <path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/>
                    </svg>
                  </span>
                  <span class="nav-link-title">{{ __('Courses') }}</span>
                </a>
              </li>

              <!-- Coruses Management -->
              <li class="nav-item {{ request()->routeIs('dashboard.groups.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('dashboard.groups.index') }}">
                  <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <circle cx="9" cy="7" r="4"/>
                      <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
                      <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                      <path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/>
                    </svg>
                  </span>
                  <span class="nav-link-title">{{ __('Groups') }}</span>
                </a>
              </li>

              <!-- Coruses Management -->
              <li class="nav-item {{ request()->routeIs('dashboard.group-schedules.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('dashboard.group-schedules.index') }}">
                  <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <circle cx="9" cy="7" r="4"/>
                      <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
                      <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                      <path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/>
                    </svg>
                  </span>
                  <span class="nav-link-title">{{ __('Group Schedules') }}</span>
                </a>
              </li>

              <!-- Lectures Management -->
              <li class="nav-item {{ request()->routeIs('dashboard.lectures.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('dashboard.lectures.index') }}">
                  <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <circle cx="9" cy="7" r="4"/>
                      <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
                      <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                      <path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/>
                    </svg>
                  </span>
                  <span class="nav-link-title">{{ __('Lectures') }}</span>
                </a>
              </li>

              <!-- Partners Management -->
              <li class="nav-item {{ request()->routeIs('dashboard.partners.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('dashboard.partners.index') }}">
                  <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <circle cx="9" cy="7" r="4"/>
                      <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
                      <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                      <path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/>
                    </svg>
                  </span>
                  <span class="nav-link-title">{{ __('Partners') }}</span>
                </a>
              </li>

              <!-- Partners Management -->
              <li class="nav-item {{ request()->routeIs('dashboard.leads.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('dashboard.leads.index') }}">
                  <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <circle cx="9" cy="7" r="4"/>
                      <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
                      <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                      <path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/>
                    </svg>
                  </span>
                  <span class="nav-link-title">{{ __('Leads') }}</span>
                </a>
              </li>

            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>