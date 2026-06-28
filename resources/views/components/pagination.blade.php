{{-- resources/views/components/pagination.blade.php --}}

@props([
    'paginator',
    'transPrefix'    => 'dashboard.pagination',
    'perPageOptions' => [10, 25, 50, 100],
])

@php
    use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
    $isRtl = LaravelLocalization::getCurrentLocaleDirection() === 'rtl';
    $uid   = 'pg_' . str_replace('.', '_', uniqid());

    // Pre-render JS strings safely
    $jsInvalidPage = __($transPrefix . '.invalid_page_number');
    $jsEnterPage   = __($transPrefix . '.enter_page_number');
@endphp

@if($paginator->hasPages())

    {{-- ========================== Main Footer ========================== --}}
    <div class="card-footer d-flex align-items-center {{ $isRtl ? 'flex-row-reverse' : '' }} flex-wrap">

        {{-- Results Info --}}
        <div class="d-flex align-items-center text-secondary {{ $isRtl ? 'order-2 text-end mb-2 mb-md-0' : 'text-start' }} w-100 w-md-auto">
            <span class="navbar-text">
                {{ __($transPrefix . '.showing') }}
                <span class="fw-semibold text-body">{{ $paginator->firstItem() ?? 0 }}</span>
                {{ __($transPrefix . '.to') }}
                <span class="fw-semibold text-body">{{ $paginator->lastItem() ?? 0 }}</span>
                {{ __($transPrefix . '.of') }}
                <span class="fw-semibold text-body">{{ number_format($paginator->total()) }}</span>
                {{ __($transPrefix . '.results') }}
            </span>
        </div>

        {{-- Controls Wrapper --}}
        <div class="{{ $isRtl ? 'me-auto order-1' : 'ms-auto' }} d-flex align-items-center flex-wrap justify-content-end w-100 w-md-auto">

            {{-- Per Page Selector --}}
            <div class="{{ $isRtl ? 'ms-3 order-3' : 'me-3' }} mb-2 mb-md-0">
                <div class="input-group input-group-sm {{ $isRtl ? 'flex-row-reverse' : '' }}">
                    @if($isRtl)
                        <span class="input-group-text">{{ __($transPrefix . '.per_page') }}</span>
                        <select class="form-select" onchange="{{ $uid }}_changePerPage(this.value)">
                            @foreach($perPageOptions as $option)
                                <option value="{{ $option }}" {{ request('per_page', 10) == $option ? 'selected' : '' }}>
                                    {{ $option }}
                                </option>
                            @endforeach
                        </select>
                        <span class="input-group-text">{{ __($transPrefix . '.show') }}</span>
                    @else
                        <span class="input-group-text">{{ __($transPrefix . '.show') }}</span>
                        <select class="form-select" onchange="{{ $uid }}_changePerPage(this.value)">
                            @foreach($perPageOptions as $option)
                                <option value="{{ $option }}" {{ request('per_page', 10) == $option ? 'selected' : '' }}>
                                    {{ $option }}
                                </option>
                            @endforeach
                        </select>
                        <span class="input-group-text">{{ __($transPrefix . '.per_page') }}</span>
                    @endif
                </div>
            </div>

            {{-- Pagination Navigation --}}
            <nav aria-label="{{ __($transPrefix . '.pagination') }}" class="mb-2 mb-md-0">
                <ul class="pagination pagination-sm m-0">

                    {{-- First Page --}}
                    @if($paginator->currentPage() > 3)
                        <li class="page-item">
                            <a class="page-link" href="{{ $paginator->url(1) }}" title="{{ __($transPrefix . '.first_page') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    @if($isRtl)
                                        <polyline points="13,17 18,12 13,7"/>
                                        <polyline points="6,17 11,12 6,7"/>
                                    @else
                                        <polyline points="11,17 6,12 11,7"/>
                                        <polyline points="18,17 13,12 18,7"/>
                                    @endif
                                </svg>
                            </a>
                        </li>
                    @endif

                    {{-- Previous Page --}}
                    @if($paginator->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link d-flex align-items-center gap-1">
                                @if($isRtl)
                                    {{ __($transPrefix . '.previous') }}
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <polyline points="9,18 15,12 9,6"/>
                                    </svg>
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <polyline points="15,18 9,12 15,6"/>
                                    </svg>
                                    {{ __($transPrefix . '.previous') }}
                                @endif
                            </span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link d-flex align-items-center gap-1" href="{{ $paginator->previousPageUrl() }}" title="{{ __($transPrefix . '.previous_page') }}">
                                @if($isRtl)
                                    {{ __($transPrefix . '.previous') }}
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <polyline points="9,18 15,12 9,6"/>
                                    </svg>
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <polyline points="15,18 9,12 15,6"/>
                                    </svg>
                                    {{ __($transPrefix . '.previous') }}
                                @endif
                            </a>
                        </li>
                    @endif

                    {{-- Page Numbers --}}
                    @php
                        $start = max(1, $paginator->currentPage() - 2);
                        $end   = min($paginator->lastPage(), $paginator->currentPage() + 2);
                        $pages = range($start, $end);
                    @endphp

                    @if($start > 1)
                        <li class="page-item disabled"><span class="page-link">...</span></li>
                    @endif

                    @foreach($pages as $i)
                        @if($i == $paginator->currentPage())
                            <li class="page-item active">
                                <span class="page-link">{{ $i }}</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $paginator->url($i) }}">{{ $i }}</a>
                            </li>
                        @endif
                    @endforeach

                    @if($end < $paginator->lastPage())
                        <li class="page-item disabled"><span class="page-link">...</span></li>
                    @endif

                    {{-- Next Page --}}
                    @if($paginator->hasMorePages())
                        <li class="page-item">
                            <a class="page-link d-flex align-items-center gap-1" href="{{ $paginator->nextPageUrl() }}" title="{{ __($transPrefix . '.next_page') }}">
                                @if($isRtl)
                                    {{ __($transPrefix . '.next') }}
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <polyline points="15,18 9,12 15,6"/>
                                    </svg>
                                @else
                                    {{ __($transPrefix . '.next') }}
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <polyline points="9,18 15,12 9,6"/>
                                    </svg>
                                @endif
                            </a>
                        </li>
                    @else
                        <li class="page-item disabled">
                            <span class="page-link d-flex align-items-center gap-1">
                                @if($isRtl)
                                    {{ __($transPrefix . '.next') }}
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <polyline points="15,18 9,12 15,6"/>
                                    </svg>
                                @else
                                    {{ __($transPrefix . '.next') }}
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <polyline points="9,18 15,12 9,6"/>
                                    </svg>
                                @endif
                            </span>
                        </li>
                    @endif

                    {{-- Last Page --}}
                    @if($paginator->currentPage() < $paginator->lastPage() - 2)
                        <li class="page-item">
                            <a class="page-link" href="{{ $paginator->url($paginator->lastPage()) }}" title="{{ __($transPrefix . '.last_page') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    @if($isRtl)
                                        <polyline points="11,17 6,12 11,7"/>
                                        <polyline points="18,17 13,12 18,7"/>
                                    @else
                                        <polyline points="13,17 18,12 13,7"/>
                                        <polyline points="6,17 11,12 6,7"/>
                                    @endif
                                </svg>
                            </a>
                        </li>
                    @endif

                </ul>
            </nav>

            {{-- Quick Jump (only if pages > 10) --}}
            @if($paginator->lastPage() > 10)
                <div class="{{ $isRtl ? 'me-3 order-1' : 'ms-3' }} mb-2 mb-md-0">
                    <div class="input-group input-group-sm {{ $isRtl ? 'flex-row-reverse' : '' }}">
                        @if($isRtl)
                            <button class="btn btn-outline-secondary" type="button" onclick="{{ $uid }}_jumpToPage()">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <polyline points="15,18 9,12 15,6"/>
                                </svg>
                            </button>
                            <input type="number" class="form-control" id="{{ $uid }}-jump" min="1"
                                max="{{ $paginator->lastPage() }}" placeholder="{{ $paginator->currentPage() }}"
                                style="width: 70px;">
                            <span class="input-group-text">{{ __($transPrefix . '.go_to') }}</span>
                        @else
                            <span class="input-group-text">{{ __($transPrefix . '.go_to') }}</span>
                            <input type="number" class="form-control" id="{{ $uid }}-jump" min="1"
                                max="{{ $paginator->lastPage() }}" placeholder="{{ $paginator->currentPage() }}"
                                style="width: 70px;">
                            <button class="btn btn-outline-secondary" type="button" onclick="{{ $uid }}_jumpToPage()">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <polyline points="9,18 15,12 9,6"/>
                                </svg>
                            </button>
                        @endif
                    </div>
                </div>
            @endif

        </div>
    </div>

    {{-- ========================== Mobile Info ========================== --}}
    <div class="card-footer d-block d-md-none border-top-0 pt-0">
        <div class="d-flex {{ $isRtl ? 'flex-row-reverse' : '' }} justify-content-between align-items-center small text-secondary">
            <span>
                {{ __($transPrefix . '.page') }} {{ $paginator->currentPage() }}
                {{ __($transPrefix . '.of') }} {{ $paginator->lastPage() }}
            </span>
            <span>
                {{ number_format($paginator->total()) }} {{ __($transPrefix . '.results') }}
            </span>
        </div>
    </div>

    {{-- ========================== JavaScript ========================== --}}
    {{-- Each instance gets a unique function name to avoid conflicts --}}
    <script>
        function {{ $uid }}_changePerPage(perPage) {
            const url = new URL(window.location);
            url.searchParams.set('per_page', perPage);
            url.searchParams.delete('page');
            window.location.href = url.toString();
        }

        function {{ $uid }}_jumpToPage() {
            const pageInput = document.getElementById('{{ $uid }}-jump');
            const pageNum   = parseInt(pageInput.value);
            const maxPage   = {{ $paginator->lastPage() }};

            if (pageNum && pageNum >= 1 && pageNum <= maxPage) {
                const url = new URL(window.location);
                url.searchParams.set('page', pageNum);
                window.location.href = url.toString();
            } else {
                pageInput.value       = '';
                pageInput.placeholder = '{{ $paginator->currentPage() }}';

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 2000,
                        icon: 'warning',
                        title: {!! json_encode($jsInvalidPage) !!},
                        text:  {!! json_encode($jsEnterPage) !!} + ' ' + maxPage
                    });
                }
            }
        }

        document.getElementById('{{ $uid }}-jump')?.addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {{ $uid }}_jumpToPage();
        });
    </script>

@endif