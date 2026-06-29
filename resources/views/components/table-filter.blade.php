{{-- resources/views/components/table-filter.blade.php --}}

@props([
    'action',
    'searchName'        => 'search',
    'searchPlaceholder' => null,
    'perPageOptions'    => [10, 25, 50, 100],
    'clearRoute'        => null,
    'transPrefix'       => 'dashboard.filter',
])

@php
    use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
    $isRtl       = LaravelLocalization::getCurrentLocaleDirection() === 'rtl';
    $clearRoute  = $clearRoute ?? $action;
    $placeholder = $searchPlaceholder ?? __($transPrefix . '.search');
    $formId      = 'filters-form-' . md5($action);
@endphp

{{-- ========================== HTML ========================== --}}
<div class="card-body border-bottom py-3">
    <form method="GET" action="{{ $action }}" id="{{ $formId }}">
        <div class="row g-3 {{ $isRtl ? 'flex-row-reverse' : '' }}">

            {{-- Search --}}
            <div class="col-md-4">
                <label for="search" class="form-label">{{ __('dashboard.courses.index.search') }}</label>
                <div class="input-group {{ $isRtl ? 'flex-row-reverse' : '' }}">
                    <input
                        type="text"
                        name="{{ $searchName }}"
                        class="form-control {{ $isRtl ? 'text-end' : '' }}"
                        placeholder="{{ $placeholder }}"
                        value="{{ request($searchName) }}"
                    >
                    <button type="submit" class="btn btn-outline-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/>
                            <path d="M21 21l-6 -6"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Extra Filters (slot) --}}
            {{ $slot }}

            {{-- Per Page --}}
            <div class="col-md-1">
                <label for="per page" class="form-label">{{ __('dashboard.pagination.per_page') }}</label>
                <select name="per_page" class="form-select tbl-filter-autosubmit">
                    @foreach($perPageOptions as $option)
                        <option value="{{ $option }}" {{ request('per_page', 10) == $option ? 'selected' : '' }}>
                            {{ $option }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Clear Filters --}}
            <div class="col-md-1">
                <label for="search" class="form-label">{{ __('dashboard.filter.reset') }}</label>
                <a href="{{ $clearRoute }}"
                   class="btn btn-outline-secondary w-100"
                   title="{{ __($transPrefix . '.clear_filters') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/>
                        <path d="M9 12l6 0"/>
                    </svg>
                </a>
            </div>

        </div>
    </form>
</div>

{{-- ========================== CSS ========================== --}}
@once
@push('css')
<style>
    /* RTL: input-group direction */
    [dir="rtl"] .tbl-filter .input-group {
        flex-direction: row-reverse;
    }

    [dir="rtl"] .tbl-filter .input-group .form-control,
    [dir="rtl"] .tbl-filter .input-group .form-select {
        text-align: right;
        border-radius: 0 !important;
    }

    [dir="rtl"] .tbl-filter .input-group .btn {
        border-radius: 0 !important;
    }

    /* RTL: spacing fixes */
    [dir="rtl"] .tbl-filter .ms-auto { margin-left: auto !important; margin-right: unset !important; }
    [dir="rtl"] .tbl-filter .me-auto { margin-right: auto !important; margin-left: unset !important; }

    /* Mobile: stack filters */
    @media (max-width: 767.98px) {
        .tbl-filter .row > [class*="col-"] {
            width: 100% !important;
        }

        .tbl-filter .input-group {
            width: 100%;
        }
    }
</style>
@endpush
@endonce

{{-- ========================== JS ========================== --}}
@once
@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Auto-submit أي select جوه أي filter form عند التغيير
        document.querySelectorAll('[id^="filters-form-"]').forEach(function (form) {
            form.querySelectorAll('select').forEach(function (select) {
                select.addEventListener('change', function () {
                    form.submit();
                });
            });
        });
    });
</script>
@endpush
@endonce