{{-- resources/views/partials/dashboard/breadcrumbs.blade.php --}}
@php
  use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
  $isRtl = LaravelLocalization::getCurrentLocaleDirection() === 'rtl';
@endphp

<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">
          @hasSection('page-title')
            @yield('page-title')
          @else
            {{ $pageTitle ?? 'Dashboard' }}
          @endif
        </h1>
        
        {{-- Optional subtitle --}}
        @hasSection('page-subtitle')
          <small class="text-muted d-block mt-1">@yield('page-subtitle')</small>
        @elseif(isset($pageSubtitle))
          <small class="text-muted d-block mt-1">{{ $pageSubtitle }}</small>
        @endif
      </div><!-- /.col -->
      
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-{{ $isRtl ? 'left' : 'right' }}">
          {{-- Home/Dashboard link --}}
          <li class="breadcrumb-item">
            <a href="{{ route('dashboard.index') }}">
              <i class="fas fa-home"></i> Dashboard
            </a>
          </li>
          
          {{-- Custom breadcrumbs from section --}}
          @hasSection('breadcrumbs')
            @yield('breadcrumbs')
          @else
            {{-- Auto-generate breadcrumbs from route --}}
            @if(isset($breadcrumbs) && is_array($breadcrumbs))
              @foreach($breadcrumbs as $breadcrumb)
                @if($loop->last)
                  <li class="breadcrumb-item active">{{ $breadcrumb['title'] }}</li>
                @else
                  <li class="breadcrumb-item">
                    @if(isset($breadcrumb['url']))
                      <a href="{{ $breadcrumb['url'] }}">{{ $breadcrumb['title'] }}</a>
                    @else
                      {{ $breadcrumb['title'] }}
                    @endif
                  </li>
                @endif
              @endforeach
            @else
              {{-- Fallback: Generate from current route --}}
              @php
                $routeName = Route::currentRouteName();
                $routeParts = explode('.', $routeName);
                $currentBreadcrumb = '';
              @endphp
              
              @if(count($routeParts) > 1)
                @foreach($routeParts as $index => $part)
                  @if($index === 0) @continue @endif {{-- Skip 'dashboard' --}}
                  
                  @php
                    $currentBreadcrumb .= ($index > 1 ? '.' : '') . $part;
                    $isLast = $index === count($routeParts) - 1;
                    $title = ucfirst(str_replace(['_', '-'], ' ', $part));
                    
                    // Try to generate route for intermediate breadcrumbs
                    $routeExists = false;
                    $routeUrl = '';
                    
                    if (!$isLast) {
                      $possibleRoute = 'dashboard.' . $currentBreadcrumb . '.index';
                      if (Route::has($possibleRoute)) {
                        $routeExists = true;
                        $routeUrl = route($possibleRoute);
                      }
                    }
                  @endphp
                  
                  @if($isLast)
                    <li class="breadcrumb-item active">{{ $title }}</li>
                  @else
                    <li class="breadcrumb-item">
                      @if($routeExists)
                        <a href="{{ $routeUrl }}">{{ $title }}</a>
                      @else
                        {{ $title }}
                      @endif
                    </li>
                  @endif
                @endforeach
              @else
                <li class="breadcrumb-item active">Dashboard</li>
              @endif
            @endif
          @endif
        </ol>
        
        {{-- Optional action buttons --}}
        @hasSection('page-actions')
          <div class="mt-2">
            @yield('page-actions')
          </div>
        @elseif(isset($pageActions))
          <div class="mt-2">
            {!! $pageActions !!}
          </div>
        @endif
      </div><!-- /.col -->
    </div><!-- /.row -->
    
    {{-- Optional page description --}}
    @hasSection('page-description')
      <div class="row">
        <div class="col-12">
          <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> @yield('page-description')
          </div>
        </div>
      </div>
    @elseif(isset($pageDescription))
      <div class="row">
        <div class="col-12">
          <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> {{ $pageDescription }}
          </div>
        </div>
      </div>
    @endif
  </div><!-- /.container-fluid -->
</div>