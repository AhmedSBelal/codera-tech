@extends('layouts.app')

@section('page-title', 'View User: ' . $user->name)
@section('page-subtitle', 'View this user: '. $user->name)

@section('breadcrumbs')
  <li class="breadcrumb-item">
    <a href="{{ route('dashboard.users.index') }}">
        <i class="fas fa-users"></i>
        Users
    </a>
  </li>
  <li class="breadcrumb-item">
    <a href="{{ route('dashboard.users.show', $user) }}">
        <i class="fas fa-user"></i>
        {{ $user->name }}
    </a>
  </li>
  <li class="breadcrumb-item active">Show</li>
@endsection

@section('page-actions')
  <div class="btn-group" role="group">
    <a href="{{ route('dashboard.users.edit', $user) }}" class="btn btn-info btn-sm">
      <i class="fas fa-edit"></i> Edit
    </a>
    <a href="{{ route('dashboard.users.index') }}" class="btn btn-secondary btn-sm">
      <i class="fas fa-list"></i> All Users
    </a>
  </div>
@endsection

@section('content')


  <div class="container-fluid">
    <div class="row">
      <div class="col-md-4">
        <!-- Profile Image -->
        <div class="card card-primary card-outline">
          <div class="card-body box-profile">
            <div class="text-center">
              <img class="profile-user-img img-fluid img-circle" src="{{ $user->avatar_url }}" alt="{{ $user->name }}">
            </div>

            <h3 class="profile-username text-center">{{ $user->name }}</h3>

            <p class="text-muted text-center">
              @foreach($user->roles as $role)
                <span class="badge badge-info">{{ ucfirst($role->name) }}</span>
              @endforeach
            </p>

            <ul class="list-group list-group-unbordered mb-3">
              <li class="list-group-item">
                <b>Email</b>
                <span class="float-right">{{ $user->email }}</span>
              </li>
              <li class="list-group-item">
                <b>Phone</b>
                <span class="float-right">{{ $user->phone ?: '-' }}</span>
              </li>
              <li class="list-group-item">
                <b>Language</b>
                <span class="float-right">
                  {{ $user->language == 'en' ? 'English' : 'Arabic' }}
                </span>
              </li>
              <li class="list-group-item">
                <b>Status</b>
                <span class="float-right">
                  @if($user->is_active)
                    <span class="badge badge-success">Active</span>
                  @else
                    <span class="badge badge-danger">Inactive</span>
                  @endif
                </span>
              </li>
              <li class="list-group-item">
                <b>Email Verified</b>
                <span class="float-right">
                  @if($user->email_verified_at)
                    <span class="badge badge-success">
                      <i class="fas fa-check"></i> Yes
                    </span>
                  @else
                    <span class="badge badge-warning">
                      <i class="fas fa-clock"></i> Pending
                    </span>
                  @endif
                </span>
              </li>
            </ul>

            <div class="text-center">
              @can('edit users')
                <a href="{{ route('dashboard.users.edit', $user) }}" class="btn btn-warning btn-sm">
                  <i class="fas fa-edit"></i> Edit User
                </a>
              @endcan
              <a href="{{ route('dashboard.users.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back to List
              </a>
            </div>
          </div>
        </div>

        <!-- About Me Box -->
        <div class="card card-primary">
          <div class="card-header">
            <h3 class="card-title">Account Information</h3>
          </div>
          <div class="card-body">
            <strong><i class="fas fa-calendar mr-1"></i> Member Since</strong>
            <p class="text-muted">{{ $user->created_at->format('F d, Y') }}</p>
            <hr>

            <strong><i class="fas fa-user mr-1"></i> Created By</strong>
            <p class="text-muted">
              @if($user->creator)
                {{ $user->creator->name }}
              @else
                System
              @endif
            </p>
            <hr>

            <strong><i class="fas fa-clock mr-1"></i> Last Updated</strong>
            <p class="text-muted">
              {{ $user->updated_at->format('M d, Y H:i') }}
              @if($user->updater)
                <br><small>by {{ $user->updater->name }}</small>
              @endif
            </p>
            <hr>

            @if($user->email_verified_at)
              <strong><i class="fas fa-check-circle mr-1"></i> Email Verified</strong>
              <p class="text-muted">{{ $user->email_verified_at->format('M d, Y H:i') }}</p>
            @endif
          </div>
        </div>
      </div>

      <div class="col-md-8">
        <!-- Roles and Permissions -->
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Roles and Permissions</h3>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <h5>Assigned Roles</h5>
                @if($user->roles->count() > 0)
                  <ul class="list-unstyled">
                    @foreach($user->roles as $role)
                      <li><span class="badge badge-primary">{{ ucfirst($role->name) }}</span></li>
                    @endforeach
                  </ul>
                @else
                  <p class="text-muted">No roles assigned</p>
                @endif
              </div>
              <div class="col-md-6">
                <h5>Direct Permissions</h5>
                @if($user->permissions->count() > 0)
                  <ul class="list-unstyled">
                    @foreach($user->permissions as $permission)
                      <li><span class="badge badge-secondary">{{ $permission->name }}</span></li>
                    @endforeach
                  </ul>
                @else
                  <p class="text-muted">No direct permissions assigned</p>
                @endif
              </div>
            </div>
          </div>
        </div>

        <!-- Activity Timeline -->
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Account Timeline</h3>
          </div>
          <div class="card-body">
            <div class="timeline">
              <div class="time-label">
                <span class="bg-green">{{ $user->created_at->format('M d, Y') }}</span>
              </div>
              <div>
                <i class="fas fa-user bg-blue"></i>
                <div class="timeline-item">
                  <span class="time">
                    <i class="fas fa-clock"></i> {{ $user->created_at->format('H:i') }}
                  </span>
                  <h3 class="timeline-header">Account Created</h3>
                  <div class="timeline-body">
                    User account was created
                    @if($user->creator)
                      by {{ $user->creator->name }}
                    @endif
                  </div>
                </div>
              </div>

              @if($user->email_verified_at)
                <div>
                  <i class="fas fa-check-circle bg-green"></i>
                  <div class="timeline-item">
                    <span class="time">
                      <i class="fas fa-clock"></i> {{ $user->email_verified_at->format('H:i') }}
                    </span>
                    <h3 class="timeline-header">Email Verified</h3>
                    <div class="timeline-body">
                      User verified their email address
                    </div>
                  </div>
                </div>
              @else
                <div>
                  <i class="fas fa-clock bg-yellow"></i>
                  <div class="timeline-item">
                    <span class="time">
                      <i class="fas fa-clock"></i> Pending
                    </span>
                    <h3 class="timeline-header">Email Verification Pending</h3>
                    <div class="timeline-body">
                      User has not yet verified their email address
                    </div>
                  </div>
                </div>
              @endif

              @if($user->updated_at != $user->created_at)
                <div class="time-label">
                  <span class="bg-yellow">{{ $user->updated_at->format('M d, Y') }}</span>
                </div>
                <div>
                  <i class="fas fa-edit bg-yellow"></i>
                  <div class="timeline-item">
                    <span class="time">
                      <i class="fas fa-clock"></i> {{ $user->updated_at->format('H:i') }}
                    </span>
                    <h3 class="timeline-header">Profile Updated</h3>
                    <div class="timeline-body">
                      User profile was last updated
                      @if($user->updater)
                        by {{ $user->updater->name }}
                      @endif
                    </div>
                  </div>
                </div>
              @endif

              <div>
                <i class="fas fa-clock bg-gray"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

@endsection

@push('css')
  <style>
    .timeline {
      position: relative;
      margin: 0 0 30px 0;
      padding: 0;
      list-style: none;
    }

    .timeline:before {
      content: '';
      position: absolute;
      top: 0;
      bottom: 0;
      width: 4px;
      background: #ddd;
      left: 31px;
      margin: 0;
      border-radius: 2px;
    }

    .timeline>li {
      position: relative;
      margin-right: 10px;
      margin-bottom: 15px;
    }

    .timeline>li:before,
    .timeline>li:after {
      content: " ";
      display: table;
    }

    .timeline>li:after {
      clear: both;
    }

    .timeline>li>.timeline-item {
      -webkit-box-shadow: 0 1px 1px rgba(0, 0, 0, 0.1);
      box-shadow: 0 1px 1px rgba(0, 0, 0, 0.1);
      border-radius: 3px;
      margin-top: 0;
      background: #fff;
      color: #444;
      margin-left: 60px;
      margin-right: 15px;
      padding: 0;
      position: relative;
    }

    .timeline>li>.timeline-item>.time {
      color: #999;
      float: right;
      padding: 10px;
      font-size: 12px;
    }

    .timeline>li>.timeline-item>.timeline-header {
      margin: 0;
      color: #555;
      border-bottom: 1px solid #f4f4f4;
      padding: 10px;
      font-size: 16px;
      line-height: 1.1;
    }

    .timeline>li>.timeline-item>.timeline-body,
    .timeline>li>.timeline-item>.timeline-footer {
      padding: 10px;
    }

    .timeline>li>.fa,
    .timeline>li>.fas,
    .timeline>li>.far,
    .timeline>li>.fab,
    .timeline>li>.fal,
    .timeline>li>.fad,
    .timeline>li>.glyphicon,
    .timeline>li>.ion {
      width: 30px;
      height: 30px;
      font-size: 15px;
      line-height: 30px;
      position: absolute;
      color: #666;
      background: #d2d6de;
      border-radius: 50%;
      text-align: center;
      left: 18px;
      top: 0;
    }

    .timeline>.time-label>span {
      font-weight: 600;
      padding: 5px;
      display: inline-block;
      background-color: #fff;
      border-radius: 4px;
    }

    .timeline-item:before {
      content: '';
      position: absolute;
      left: -7px;
      top: 10px;
      width: 0;
      height: 0;
      border: 7px solid transparent;
      border-right-color: #fff;
    }
  </style>
@endpush