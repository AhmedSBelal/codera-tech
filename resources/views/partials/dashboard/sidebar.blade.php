<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <a href="{{ route('dashboard.index') }}" class="brand-link">
    <img src="{{ asset('defaults/images/codera-logo.jpeg') }}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
    <span class="brand-text font-weight-light">Codera Tech</span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar user panel -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <img src="{{ auth()->user()->avatar_url ?? asset('defaults/images/user-default.png') }}" class="img-circle elevation-2" alt="User Image">
      </div>
      <div class="info">
        <a href="{{ route('dashboard.profile.show') }}" class="d-block">{{ auth()->user()->name ?? '' }}</a>
      </div>
    </div>

    <!-- SidebarSearch Form -->
    <div class="form-inline">
      <div class="input-group" data-widget="sidebar-search">
        <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
        <div class="input-group-append">
          <button class="btn btn-sidebar">
            <i class="fas fa-search fa-fw"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- Sidebar Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        
        <!-- Users Menu Item -->
        <li class="nav-item">
          <a href="{{ route('dashboard.users.index') }}" class="nav-link {{ request()->routeIs('dashboard.users.*') ? 'active' : '' }}">
            <i class="nav-icon fas fa-users"></i>
            <p>Users</p>
          </a>
        </li>

        <!-- Email Management Dropdown -->
        <li class="nav-item">
          <a href="#" class="nav-link {{ request()->routeIs('dashboard.emails.*') || request()->routeIs('dashboard.email-templates.*') ? 'active' : '' }}">
            <i class="nav-icon fas fa-envelope"></i>
            <p>
              Email Management
              <i class="fas fa-angle-left right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="{{ route('dashboard.emails.index') }}" class="nav-link {{ request()->routeIs('dashboard.emails.index') ? 'active' : '' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>All Emails</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('dashboard.emails.create') }}" class="nav-link {{ request()->routeIs('dashboard.emails.create') ? 'active' : '' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>Compose Email</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('dashboard.email-templates.index') }}" class="nav-link {{ request()->routeIs('dashboard.email-templates.index') ? 'active' : '' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>Email Templates</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('dashboard.email-templates.create') }}" class="nav-link {{ request()->routeIs('dashboard.email-templates.create') ? 'active' : '' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>Create Template</p>
              </a>
            </li>
          </ul>
        </li>

        <!-- Add more menu items here as needed -->
        
      </ul>
    </nav>

  </div>
</aside>