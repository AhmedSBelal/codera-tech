@if ($paginator->hasPages())
    <div class="row align-items-center">
        <div class="col-md-6">
            <div class="d-flex align-items-center">
                <p class="small text-muted mb-0 mr-3">
                    Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }} of {{ $paginator->total() }} results
                </p>
                
                {{-- Per Page Selector --}}
                <div class="d-flex align-items-center">
                    <label for="perPage" class="small text-muted mb-0 mr-2">Show:</label>
                    <select id="perPage" class="form-control form-control-sm" style="width: auto;" onchange="changePerPage(this.value)">
                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('per_page') == 25 || (!request('per_page') && $paginator->perPage() == 25) ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                    </select>
                    <span class="small text-muted mb-0 ml-2">per page</span>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <nav class="d-flex justify-content-end">
                <ul class="pagination pagination-sm mb-0">
                    {{-- First Page Link --}}
                    @if ($paginator->currentPage() > 3)
                        <li class="page-item">
                            <a class="page-link" href="{{ $paginator->url(1) }}" title="First Page">
                                <i class="fas fa-angle-double-left"></i>
                            </a>
                        </li>
                    @endif

                    {{-- Previous Page Link --}}
                    @if ($paginator->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link">
                                <i class="fas fa-angle-left"></i>
                            </span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" title="Previous Page">
                                <i class="fas fa-angle-left"></i>
                            </a>
                        </li>
                    @endif

                    {{-- Pagination Elements --}}
                    @php
                        $start = max($paginator->currentPage() - 2, 1);
                        $end = min($paginator->currentPage() + 2, $paginator->lastPage());
                    @endphp

                    {{-- Show dots if we're not near the beginning --}}
                    @if($start > 1)
                        <li class="page-item">
                            <a class="page-link" href="{{ $paginator->url(1) }}" title="Go to page 1">1</a>
                        </li>
                        @if($start > 2)
                            <li class="page-item disabled">
                                <span class="page-link">...</span>
                            </li>
                        @endif
                    @endif

                    {{-- Page numbers --}}
                    @for ($page = $start; $page <= $end; $page++)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active">
                                <span class="page-link font-weight-bold">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $paginator->url($page) }}" title="Go to page {{ $page }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endfor

                    {{-- Show dots if we're not near the end --}}
                    @if($end < $paginator->lastPage())
                        @if($end < $paginator->lastPage() - 1)
                            <li class="page-item disabled">
                                <span class="page-link">...</span>
                            </li>
                        @endif
                        <li class="page-item">
                            <a class="page-link" href="{{ $paginator->url($paginator->lastPage()) }}" title="Go to page {{ $paginator->lastPage() }}">{{ $paginator->lastPage() }}</a>
                        </li>
                    @endif

                    {{-- Next Page Link --}}
                    @if ($paginator->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" title="Next Page">
                                <i class="fas fa-angle-right"></i>
                            </a>
                        </li>
                    @else
                        <li class="page-item disabled">
                            <span class="page-link">
                                <i class="fas fa-angle-right"></i>
                            </span>
                        </li>
                    @endif

                    {{-- Last Page Link --}}
                    @if ($paginator->currentPage() < $paginator->lastPage() - 2)
                        <li class="page-item">
                            <a class="page-link" href="{{ $paginator->url($paginator->lastPage()) }}" title="Last Page">
                                <i class="fas fa-angle-double-right"></i>
                            </a>
                        </li>
                    @endif
                </ul>
            </nav>
        </div>
    </div>

    {{-- Quick Page Jump (for large datasets) --}}
    @if ($paginator->lastPage() > 10)
        <div class="row mt-2">
            <div class="col-12">
                <div class="d-flex justify-content-center">
                    <div class="input-group" style="width: 200px;">
                        <div class="input-group-prepend">
                            <span class="input-group-text input-group-text-sm">
                                <i class="fas fa-search"></i>
                            </span>
                        </div>
                        <input type="number" class="form-control form-control-sm" 
                               id="pageJump" placeholder="Go to page..." 
                               min="1" max="{{ $paginator->lastPage() }}">
                        <div class="input-group-append">
                            <button class="btn btn-sm btn-outline-secondary" 
                                    onclick="jumpToPage()">Go</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endif

<script>
    function changePerPage(perPage) {
        const url = new URL(window.location);
        url.searchParams.set('per_page', perPage);
        url.searchParams.delete('page'); // Reset to first page when changing per_page
        window.location.href = url.toString();
    }

    function jumpToPage() {
        const pageNumber = document.getElementById('pageJump').value;
        const maxPage = {{ $paginator->lastPage() }};
        
        if (pageNumber && pageNumber >= 1 && pageNumber <= maxPage) {
            const url = new URL(window.location);
            url.searchParams.set('page', pageNumber);
            window.location.href = url.toString();
        } else {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: `Please enter a valid page number (1-${maxPage})`,
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        }
    }

    // Allow Enter key to jump to page
    document.addEventListener('DOMContentLoaded', function() {
        const pageJumpInput = document.getElementById('pageJump');
        if (pageJumpInput) {
            pageJumpInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    jumpToPage();
                }
            });
        }
    });
</script>

<style>
    .pagination .page-item.active .page-link {
        background-color: #007bff;
        border-color: #007bff;
        color: white;
    }

    .pagination .page-link {
        border-radius: 4px;
        margin: 0 2px;
        transition: all 0.2s ease;
    }

    .pagination .page-link:hover {
        background-color: #f8f9fa;
        border-color: #dee2e6;
        transform: translateY(-1px);
    }

    .pagination .page-item.disabled .page-link {
        background-color: transparent;
        border-color: #dee2e6;
        opacity: 0.5;
    }
</style>