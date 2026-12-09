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
      <a href="{{ route('dashboard.index') }}" class="navbar-brand">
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
                <x-icon name="home" class="icon" />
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
              <x-icon name="user" class="icon" />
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
                <x-icon name="shield" class="icon" />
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
                <x-icon name="key" class="icon" />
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
                <x-icon name="building" class="icon" />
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
                <x-icon name="graduation-cap" class="icon" />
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
                <x-icon name="book" class="icon" />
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
              <x-icon name="users" class="icon" />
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
                <x-icon name="calendar" class="icon" />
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
                 <x-icon name="school" class="icon" />
             </span>
             <span class="nav-link-title">{{ __('dashboard.sidebar.lectures') }}</span>
            </a>
          </li>
        @endcan

        {{-- <li class="nav-item my-2"></li>
        <div class="nav-text text-uppercase text-muted fw-bold small px-3 mb-2">{{ __('dashboard.sidebar.communication') }}</div> --}}

        {{-- <!-- Email Management -->
        @can(App\Enums\Permission::VIEW_EMAILS->value)
          <li class="nav-item dropdown {{ request()->routeIs('dashboard.emails.*') ? 'active' : '' }}">
            <a class="nav-link dropdown-toggle" href="#navbar-emails" data-bs-toggle="dropdown" role="button"
              aria-expanded="false">
              <span class="nav-link-icon d-md-none d-lg-inline-block">
                <x-icon name="mail" class="icon" />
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
                <x-icon name="star" class="icon" />
              </span>
              <span class="nav-link-title">{{ __('dashboard.sidebar.partners') }}</span>
            </a>
          </li>
        @endcan

        <!-- Leads Management -->
        {{-- @can(App\Enums\Permission::VIEW_LEADS->value)
          <li class="nav-item {{ request()->routeIs('dashboard.leads.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('dashboard.leads.index') }}">
              <span class="nav-link-icon d-md-none d-lg-inline-block">
                <x-icon name="clipboard-check" class="icon" />
              </span>
              <span class="nav-link-title">{{ __('dashboard.sidebar.leads') }}</span>
            </a>
          </li>
        @endcan --}}

        <!-- Leads Management -->
@can(App\Enums\Permission::VIEW_LEADS->value)
  <li class="nav-item dropdown {{ request()->routeIs('dashboard.leads.*') || request()->routeIs('dashboard.lead-sources.*') ? 'active' : '' }}">
    <a class="nav-link dropdown-toggle" href="#navbar-leads" data-bs-toggle="dropdown" role="button"
       aria-expanded="false">
      <span class="nav-link-icon d-md-none d-lg-inline-block">
        <x-icon name="clipboard-check" class="icon" />
      </span>
      <span class="nav-link-title">{{ __('dashboard.sidebar.leads') }}</span>
    </a>
    <div class="dropdown-menu">
      <a class="dropdown-item" href="{{ route('dashboard.leads.index') }}">
        {{ __('dashboard.sidebar.all_leads') }}
      </a>

      @can(App\Enums\Permission::CREATE_LEADS->value)
        <a class="dropdown-item" href="{{ route('dashboard.leads.create') }}">
          {{ __('dashboard.sidebar.add_lead') }}
        </a>
      @endcan

      @can(App\Enums\Permission::VIEW_LEAD_SOURCES->value)
        <div class="dropdown-divider"></div>
        <a class="dropdown-item" href="{{ route('dashboard.lead-sources.index') }}">
          {{ __('dashboard.sidebar.lead_sources') }}
        </a>
      @endcan
    </div>
  </li>
@endcan

        <!-- Installment Management -->
        @can(App\Enums\Permission::VIEW_INSTALLMENTS->value)
        <li class="nav-item {{ request()->routeIs('dashboard.installments.*') ? 'active' : '' }}">
          <a class="nav-link" href="{{ route('dashboard.installments.index') }}">
            <span class="nav-link-icon d-md-none d-lg-inline-block">
              <x-icon name="cash" class="icon" />
            </span>
            <span class="nav-link-title">{{ __('dashboard.sidebar.installments') }}</span>
          </a>
        </li>
        @endcan

        {{-- <!-- Marketing Campaigns Management -->
        @can(App\Enums\Permission::VIEW_INSTALLMENTS->value)
        <li class="nav-item {{ request()->routeIs('dashboard.marketing-campaigns.*') ? 'active' : '' }}">
          <a class="nav-link" href="{{ route('dashboard.marketing-campaigns.index') }}">
            <span class="nav-link-icon d-md-none d-lg-inline-block">
              <x-icon name="cash" class="icon" />
            </span>
            <span class="nav-link-title">{{ __('dashboard.sidebar.marketing-campaigns') }}</span>
          </a>
        </li>
        @endcan --}}

        <!-- Backup Management -->
        @can(App\Enums\Permission::VIEW_BACKUPS->value)
        <li class="nav-item {{ request()->routeIs('dashboard.backups.*') ? 'active' : '' }}">
          <a class="nav-link" href="{{ route('dashboard.backups.index') }}">
            <span class="nav-link-icon d-md-none d-lg-inline-block">
              <x-icon name="database" class="icon" />
            </span>
            <span class="nav-link-title">{{ __('dashboard.sidebar.backups') }}</span>
          </a>
        </li>
        @endcan

         {{-- ═══════════════════════════════════════════════════
            Reports Section (جديد)
        ═══════════════════════════════════════════════════ --}}
        <li class="nav-item my-2"></li>
        <div class="nav-text text-uppercase text-muted fw-bold small px-3 mb-2">
            {{ __('dashboard.sidebar.reports') }}
        </div>

        <!-- Wallet Transactions Report -->
        {{-- استخدمت VIEW_STUDENTS كـ permission مؤقت، يمكنك تغييره لـ VIEW_WALLET_REPORT لو أنشأت واحد --}}
        @can(App\Enums\Permission::VIEW_STUDENTS->value)
        <li class="nav-item {{ request()->routeIs('dashboard.reports.wallet.*') ? 'active' : '' }}">
          <a class="nav-link" href="{{ route('dashboard.reports.wallet.index') }}">
            <span class="nav-link-icon d-md-none d-lg-inline-block">
              <x-icon name="wallet" class="icon" />
            </span>
            <span class="nav-link-title">{{ __('dashboard.sidebar.wallet_report') }}</span>
          </a>
        </li>
        @endcan

      </ul>
    </div>
  </div>
</aside>
<!--  END SIDEBAR  -->