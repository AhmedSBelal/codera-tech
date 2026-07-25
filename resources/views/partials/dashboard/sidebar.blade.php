<!--  BEGIN SIDEBAR  -->
<aside class="navbar navbar-vertical navbar-expand-lg">
  <div class="container-fluid">
    <!-- BEGIN NAVBAR TOGGLER -->
    {{-- <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu"
      aria-controls="sidebar-menu" aria-expanded="false" aria-label="Toggle sidebar navigation">
      <span class="navbar-toggler-icon"></span>
    </button> --}}
    <!-- END NAVBAR TOGGLER -->

    <!-- BEGIN NAVBAR LOGO -->
    <div class="text-center mb-1 d-none d-md-block logo-visible-above-990">
      <a href="{{ route('home') }}" class="navbar-brand">
        <div style="background-color: var(--tblr-primary); padding: 0.1rem 0.25rem; border-radius: 0.2rem;">
          <img src="{{ asset('defaults/images/picsvg_download.svg') }}" alt="Codera Tech" width="60" height="18">
        </div>
      </a>
    </div>
    <!-- END NAVBAR LOGO -->

    <div class="collapse navbar-collapse" id="sidebar-menu">
      <ul class="navbar-nav pt-lg-3">
        <!-- Dashboard Home -->
        @can(App\Enums\Permission::VIEW_DASHBOARD->value)
          <li class="nav-item {{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('dashboard.index') }}">
              <span class="nav-link-icon d-md-none d-lg-inline-block">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                  stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M5 12l-2 0l9 -9l9 9l-2 0" />
                  <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" />
                  <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" />
                </svg>
              </span>
              <span class="nav-link-title">{{ __('dashboard.sidebar.dashboard') }}</span>
            </a>
          </li>
        @endcan
        
        <li class="nav-item my-2"></li>
        <div class="nav-text text-uppercase text-muted fw-bold small px-3 mb-2">{{ __('dashboard.sidebar.users') }}</div>

        <!-- Users Management -->
        @can(\App\Enums\Permission::VIEW_USERS->value)
        <li class="nav-item {{ request()->routeIs('dashboard.users.*') ? 'active' : '' }}">
          <a class="nav-link" href="{{ route('dashboard.users.index') }}">
            <span class="nav-link-icon d-md-none d-lg-inline-block">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 7a4 4 0 1 1 -8 0a4 4 0 0 1 8 0" />
                <path d="M12 14a7 7 0 0 0 -7 7h14a7 7 0 0 0 -7 -7" />
              </svg>
            </span>
            <span class="nav-link-title">{{ __('dashboard.sidebar.users') }}</span>
          </a>
        </li>
        @endcan

        <!-- Roles Management -->
        @can(App\Enums\Permission::VIEW_ROLES->value)
          <li class="nav-item {{ request()->routeIs('dashboard.roles.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('dashboard.roles.index') }}">
              <span class="nav-link-icon d-md-none d-lg-inline-block">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                  stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M12 4l3 9l8 2l-8 2l-3 9l-3 -9l-8 -2l8 -2z" />
                </svg>
              </span>
              <span class="nav-link-title">{{ __('dashboard.sidebar.roles') }}</span>
            </a>
          </li>
        @endcan
        
        <!-- Permissions Management -->
        @can(App\Enums\Permission::VIEW_PERMISSIONS->value)
          <li class="nav-item {{ request()->routeIs('dashboard.permissions.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('dashboard.permissions.index') }}">
              <span class="nav-link-icon d-md-none d-lg-inline-block">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                  stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M12 15l-2 5l-4 -3l0 -6l4 -3l2 5z" />
                  <path d="M12 15l2 5l4 -3l0 -6l-4 -3l-2 5z" />
                  <path d="M8 11l4 -2l4 2" />
                </svg>
              </span>
              <span class="nav-link-title">{{ __('dashboard.sidebar.permissions') }}</span>
            </a>
          </li>
        @endcan
        
        <li class="nav-item my-2"></li>
        <div class="nav-text text-uppercase text-muted fw-bold small px-3 mb-2">{{ __('dashboard.sidebar.academic_management') }}</div>

        <!-- Branches Management -->
        @can(App\Enums\Permission::VIEW_BRANCHES->value)
          <li class="nav-item {{ request()->routeIs('dashboard.branches.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('dashboard.branches.index') }}">
              <span class="nav-link-icon d-md-none d-lg-inline-block">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                  stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M3 21l18 0" />
                  <path d="M5 21v-14l8 -4v18" />
                  <path d="M19 21v-10l-6 -4" />
                  <path d="M9 9l0 .01" />
                  <path d="M9 12l0 .01" />
                  <path d="M9 15l0 .01" />
                  <path d="M9 18l0 .01" />
                </svg>
              </span>
              <span class="nav-link-title">{{ __('dashboard.sidebar.branches') }}</span>
            </a>
          </li>
        @endcan

        <!-- Students Management -->
        @can(App\Enums\Permission::VIEW_STUDENTS->value)
          <li class="nav-item {{ request()->routeIs('dashboard.students.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('dashboard.students.index') }}">
              <span class="nav-link-icon d-md-none d-lg-inline-block">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                  stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M18 8a3 3 0 0 1 0 6" />
                  <path d="M10 8v-2a2 2 0 1 1 4 0v2" />
                  <path d="M12 16a4 4 0 0 1 -4 -4h8a4 4 0 0 1 -4 4" />
                  <path d="M6 16l-1 4l4 -2l4 2l4 -2l4 2l-1 -4" />
                </svg>
              </span>
              <span class="nav-link-title">{{ __('dashboard.sidebar.students') }}</span>
            </a>
          </li>
        @endcan

        <!-- Courses Management -->
        @can(App\Enums\Permission::VIEW_COURSES->value)
          <li class="nav-item {{ request()->routeIs('dashboard.courses.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('dashboard.courses.index') }}">
              <span class="nav-link-icon d-md-none d-lg-inline-block">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                  stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M22 10v6m-8 -4v6m-8 -4v6" />
                  <path d="M6 10h2l4 -4l4 4h2a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-6a2 2 0 0 1 2 -2z" />
                </svg>
              </span>
              <span class="nav-link-title">{{ __('dashboard.sidebar.courses') }}</span>
            </a>
          </li>
        @endcan

        <!-- Groups Management -->
        @can(App\Enums\Permission::VIEW_GROUPS->value)
          <li class="nav-item {{ request()->routeIs('dashboard.groups.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('dashboard.groups.index') }}">
            <span class="nav-link-icon d-md-none d-lg-inline-block">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
              </svg>
            </span>
            <span class="nav-link-title">{{ __('dashboard.sidebar.groups') }}</span>
          </a>
        </li>
        @endcan

        {{-- <!-- Group Schedules Management -->
        @can(App\Enums\Permission::VIEW_GROUP_SCHEDULES->value)
          <li class="nav-item {{ request()->routeIs('dashboard.group-schedules.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('dashboard.group-schedules.index') }}">
              <span class="nav-link-icon d-md-none d-lg-inline-block">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                  stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z" />
                  <path d="M16 3v4" />
                  <path d="M8 3v4" />
                  <path d="M4 11h16" />
                  <path d="M11 15h1" />
                  <path d="M12 15v3" />
                </svg>
              </span>
              <span class="nav-link-title">{{ __('dashboard.sidebar.group_schedules') }}</span>
            </a>
          </li>
        @endcan --}}

        <!-- Lectures Management -->
        @can(App\Enums\Permission::VIEW_LECTURES->value)
          <li class="nav-item {{ request()->routeIs('dashboard.lectures.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('dashboard.lectures.index') }}">
               <span class="nav-link-icon d-md-none d-lg-inline-block">
                 <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                   stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                   <path d="M3 12h1m8 -9v1m8 8h1m-9 8v1m-6.4 -15.4l.7 .7m12.1 -.7l-.7 .7m0 11.4l.7 .7m-12.1 -.7l-.7 .7" />
                   <path d="M12 20v-6" />
                   <path d="M12 14l-2 -2l2 -2l2 2z" />
               </svg>
             </span>
             <span class="nav-link-title">{{ __('dashboard.sidebar.lectures') }}</span>
            </a>
          </li>
        @endcan

        {{-- <li class="nav-item my-2"></li>
        <div class="nav-text text-uppercase text-muted fw-bold small px-3 mb-2">{{ __('dashboard.sidebar.communication') }}</div>

        <!-- Email Management -->
        @can(App\Enums\Permission::VIEW_EMAILS->value)
          <li class="nav-item dropdown {{ request()->routeIs('dashboard.emails.*') ? 'active' : '' }}">
            <a class="nav-link dropdown-toggle" href="#navbar-emails" data-bs-toggle="dropdown" role="button"
              aria-expanded="false">
              <span class="nav-link-icon d-md-none d-lg-inline-block">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                  stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" />
                  <path d="M3 7l9 6l9 -6" />
                </svg>
              </span>
              <span class="nav-link-title">{{ __('dashboard.sidebar.emails') }}</span>
            </a>
            <div class="dropdown-menu">
              <a class="dropdown-item" href="{{ route('dashboard.emails.index') }}">{{ __('dashboard.sidebar.all_emails') }}</a>
              <a class="dropdown-item" href="{{ route('dashboard.emails.create') }}">{{ __('dashboard.sidebar.send_email') }}</a>
              <div class="dropdown-divider"></div>
              <a class="dropdown-item" href="{{ route('dashboard.email-templates.index') }}">{{ __('dashboard.sidebar.email_templates') }}</a>
            </div>
          </li>
        @endcan --}}

        <li class="nav-item my-2"></li>
        <div class="nav-text text-uppercase text-muted fw-bold small px-3 mb-2">{{ __('dashboard.sidebar.business_management') }}</div>

        <!-- Partners Management -->
        @can(App\Enums\Permission::VIEW_PARTNERS->value)
          <li class="nav-item {{ request()->routeIs('dashboard.partners.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('dashboard.partners.index') }}">
              <span class="nav-link-icon d-md-none d-lg-inline-block">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                  stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path
                  d="M12 2l3.09 6.26l6.91 1.01l-5 4.87l1.18 6.88l-6.18 -3.25l-6.18 3.25l1.18 -6.88l-5 -4.87l6.91 -1.01z" />
                </svg>
              </span>
              <span class="nav-link-title">{{ __('dashboard.sidebar.partners') }}</span>
            </a>
          </li>
        @endcan

        <!-- Leads Management -->
        @can(App\Enums\Permission::VIEW_LEADS->value)
          <li class="nav-item {{ request()->routeIs('dashboard.leads.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('dashboard.leads.index') }}">
              <span class="nav-link-icon d-md-none d-lg-inline-block">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                  stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M9 11l3 3l8 -8" />
                  <path d="M20 12v6a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h9" />
                </svg>
              </span>
              <span class="nav-link-title">{{ __('dashboard.sidebar.leads') }}</span>
            </a>
          </li>
        @endcan

        <!-- Installment Management -->
        @can(App\Enums\Permission::VIEW_INSTALLMENTS->value)
        <li class="nav-item {{ request()->routeIs('dashboard.installments.*') ? 'active' : '' }}">
          <a class="nav-link" href="{{ route('dashboard.installments.index') }}">
            <span class="nav-link-icon d-md-none d-lg-inline-block">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 11l3 3l8 -8" />
                <path d="M20 12v6a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h9" />
              </svg>
            </span>
            <span class="nav-link-title">{{ __('dashboard.sidebar.installments') }}</span>
          </a>
        </li>
        @endcan

      </ul>
    </div>
  </div>
</aside>
<!--  END SIDEBAR  -->