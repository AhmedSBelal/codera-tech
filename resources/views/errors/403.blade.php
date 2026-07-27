@extends('layouts.dashboard-errors')

@section('title', __('errors.403.title'))

@section('code', '403')

@section('content')
  <div class="page page-center">
    <div class="container-tight py-4">
      <div class="empty">
        <div class="empty-img">
          <!-- Tabler Style Access Denied / Forbidden Illustration -->
          <svg class="img" xmlns="http://www.w3.org/2000/svg" height="256" fill="none" viewBox="0 0 800 600">
            <style>
              :where(.theme-dark, [data-bs-theme="dark"]) .tblr-illustrations-forbidden-a { fill: #1a2030; }
              :where(.theme-dark, [data-bs-theme="dark"]) .tblr-illustrations-forbidden-b { fill: black; opacity: 0.07; }
              :where(.theme-dark, [data-bs-theme="dark"]) .tblr-illustrations-forbidden-c { fill: #454c5e; }
              :where(.theme-dark, [data-bs-theme="dark"]) .tblr-illustrations-forbidden-d { fill: #232b41; }
              @media (prefers-color-scheme: dark) {
                .tblr-illustrations-forbidden-a { fill: #1a2030; }
                .tblr-illustrations-forbidden-b { fill: black; opacity: 0.07; }
                .tblr-illustrations-forbidden-c { fill: #454c5e; }
                .tblr-illustrations-forbidden-d { fill: #232b41; }
              }
            </style>
            <path d="M649.951 544.225C649.951 547.416 541.744 550 408.158 550C274.571 550 166.365 547.416 166.365 544.225C166.365 541.034 274.571 538.45 408.158 538.45C541.744 538.45 649.951 541.034 649.951 544.225Z" fill="#A6A9B3" class="tblr-illustrations-forbidden-a" />
            <path d="M400 100C250 100 150 200 150 300C150 400 250 500 400 500C550 500 650 400 650 300C650 200 550 100 400 100Z" fill="#F7F8FC" class="tblr-illustrations-forbidden-b" />
            <path d="M340 280V240C340 195.817 375.817 160 420 160C464.183 160 500 195.817 500 240V280H520C531.046 280 540 288.954 540 300V440C540 451.046 531.046 460 520 460H280C268.954 460 260 451.046 260 440V300C260 288.954 268.954 280 280 280H340ZM380 280H460V240C460 217.909 442.091 200 420 200C397.909 200 380 217.909 380 240V280Z" fill="#232B41" class="tblr-illustrations-forbidden-c" />
            <path d="M400 320C388.954 320 380 328.954 380 340V400C380 411.046 388.954 420 400 420C411.046 420 420 411.046 420 400V340C420 328.954 411.046 320 400 320Z" fill="#0455A4" style="fill: var(--tblr-illustrations-primary, var(--tblr-primary, #0455a4))" />
            <path d="M560 180L620 240M620 180L560 240" stroke="#DADBE0" stroke-width="24" stroke-linecap="round" class="tblr-illustrations-forbidden-d" />
          </svg>
        </div>
        
        <p class="empty-title">{{ __('errors.403.title') }}</p>
        <p class="empty-subtitle text-secondary">{{ __('errors.403.subtitle') }}</p>
        
        <div class="empty-action">
          <a href="{{ route('home') }}" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-2">
              <path d="M5 12l14 0" />
              <path d="M5 12l6 6" />
              <path d="M5 12l6 -6" />
            </svg>
            {{ __('errors.403.back_home') }}
          </a>
        </div>
      </div>
    </div>
  </div>
@endsection