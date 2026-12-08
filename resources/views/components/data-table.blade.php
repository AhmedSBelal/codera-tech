{{--
    ╔══════════════════════════════════════════════════════════════╗
    ║  x-data-table — Reusable, RTL-aware table component         ║
    ╠══════════════════════════════════════════════════════════════╣
    ║  PROPS                                                       ║
    ║    id              string  — custom table id (auto if empty) ║
    ║    emptyTitle      string  — "no results" heading            ║
    ║    emptySubtitle   string  — "no results" sub-text           ║
    ║    emptyColspan    int     — colspan for the empty-state row ║
    ║    showCheckboxes  bool    — enable row-selection (default:1)║
    ║    hasRows         bool    — false → show empty state        ║
    ║    selectedText    string  — "X selected" label text         ║
    ║                                                              ║
    ║  SLOTS                                                       ║
    ║    $header      — <th> elements (checkbox th auto-prepended) ║
    ║    $slot        — <tr> elements (default slot)               ║
    ║    $bulkActions — buttons inside the bulk-actions bar        ║
    ║    $emptyAction — button(s) inside the empty state           ║
    ║    $emptyIcon   — custom SVG to replace the default icon     ║
    ║                                                              ║
    ║  ROW CONVENTION                                              ║
    ║    Each <tr> checkbox must have:                             ║
    ║      class="form-check-input row-checkbox"                   ║
    ║      data-id="{{ $item->id }}"                               ║
    ║                                                              ║
    ║  PAGE-LEVEL API (exposed on the <table> DOM element)         ║
    ║    table._getSelectedIds()   → string[]                      ║
    ║    table._getSelectedCount() → number                        ║
    ║                                                              ║
    ║  CUSTOM EVENT (bubbles from the <table>)                     ║
    ║    datatable:selection-change                                 ║
    ║      detail → { tableId, count, ids }                        ║
    ╚══════════════════════════════════════════════════════════════╝
--}}

{{-- ── Bulk-actions bar ─────────────────────────────────────────────────── --}}
@if ($showCheckboxes && isset($bulkActions) && !$bulkActions->isEmpty())
    <div id="{{ $tableId }}-bulk-bar" class="px-3 py-2 border-bottom"
        style="display:none;
                background:var(--tblr-primary-lt, #dce7f9);
                border-inline-start:3px solid var(--tblr-primary, #206bc4);">
        <div class="d-flex align-items-center flex-wrap gap-3">
            <span class="fw-medium small">
                <span id="{{ $tableId }}-bulk-count">0</span>&nbsp;{{ $selectedText }}
            </span>
            <div class="d-flex gap-2 ms-auto">
                {{ $bulkActions }}
            </div>
        </div>
    </div>
@endif

{{-- ── Table ────────────────────────────────────────────────────────────── --}}
<div class="table-responsive">
    <table class="table table-vcenter card-table" id="{{ $tableId }}">

        {{-- Header --}}
        <thead>
            <tr>
                @if ($showCheckboxes)
                    <th class="w-1">
                        <input type="checkbox" class="form-check-input" id="{{ $tableId }}-select-all">
                    </th>
                @endif
                {{ $header ?? '' }}
            </tr>
        </thead>

        {{-- Body --}}
        <tbody>
            @if ($hasRows)
                {{ $slot }}
            @else
                <tr>
                    <td colspan="{{ $emptyColspan }}" class="text-center py-5">
                        <div class="empty">

                            <div class="empty-img">
                                @if (!isset($emptyIcon) || $emptyIcon->isEmpty())
                                    {{-- Default generic "no data" icon --}}
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-4x text-muted"
                                        width="128" height="128" viewBox="0 0 24 24" stroke-width="1.5"
                                        stroke="currentColor" fill="none" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <circle cx="9" cy="7" r="4" />
                                        <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                        <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                                    </svg>
                                @else
                                    {{ $emptyIcon ?? '-' }}
                                @endif
                            </div>

                            @if ($emptyTitle)
                                <p class="empty-title">{{ $emptyTitle }}</p>
                            @endif

                            @if ($emptySubtitle)
                                <p class="empty-subtitle text-secondary">{{ $emptySubtitle }}</p>
                            @endif

                            @if (isset($emptyAction) && !$emptyAction->isEmpty())
                                <div class="empty-action">
                                    {{ $emptyAction }}
                                </div>
                            @endif

                        </div>
                    </td>
                </tr>
            @endif
        </tbody>

    </table>
</div>

{{-- ══════════════════════════════════════════════════════════════════════
     STYLES — pushed once per page even when multiple tables are present
════════════════════════════════════════════════════════════════════════ --}}
@once('data-table-styles')
    @push('css')
        <style>
            /* ── RTL — logical-property shims for older Bootstrap spacing ─────── */
            [dir="rtl"] .ms-auto {
                margin-left: unset !important;
                margin-right: auto !important;
            }

            [dir="rtl"] .me-auto {
                margin-right: unset !important;
                margin-left: auto !important;
            }

            [dir="rtl"] .ms-3 {
                margin-left: unset !important;
                margin-right: 1rem !important;
            }

            [dir="rtl"] .me-3 {
                margin-right: unset !important;
                margin-left: 1rem !important;
            }

            [dir="rtl"] .ms-2 {
                margin-left: unset !important;
                margin-right: .5rem !important;
            }

            [dir="rtl"] .me-2 {
                margin-right: unset !important;
                margin-left: .5rem !important;
            }

            [dir="rtl"] .ms-1 {
                margin-left: unset !important;
                margin-right: .25rem !important;
            }

            [dir="rtl"] .me-1 {
                margin-right: unset !important;
                margin-left: .25rem !important;
            }

            /* ── RTL — pagination ─────────────────────────────────────────────── */
            [dir="rtl"] .pagination {
                direction: rtl;
            }

            [dir="rtl"] .pagination .page-link {
                margin-left: .25rem;
                margin-right: 0;
            }

            [dir="rtl"] .page-link {
                display: flex;
                align-items: center;
                gap: .25rem;
            }

            [dir="rtl"] .page-link .icon {
                margin-left: .25rem;
                margin-right: 0;
            }

            /* ── RTL — input groups ───────────────────────────────────────────── */
            [dir="rtl"] .input-group {
                flex-direction: row-reverse;
            }

            [dir="rtl"] .input-group .form-control {
                text-align: right;
            }

            [dir="rtl"] .input-group-text,
            [dir="rtl"] .input-group .form-select,
            [dir="rtl"] .input-group .form-control[type="number"],
            [dir="rtl"] .input-group .btn {
                border-radius: 0 !important;
            }

            /* ── Small-screen card-footer ─────────────────────────────────────── */
            @media (max-width: 767.98px) {
                .card-footer .d-flex {
                    flex-direction: column;
                    align-items: stretch !important;
                }

                .card-footer .d-flex>div {
                    width: 100% !important;
                    margin: .5rem 0 !important;
                }

                .card-footer .input-group {
                    width: 100%;
                }

                .card-footer .pagination {
                    justify-content: center;
                }

                .card-footer .navbar-text {
                    text-align: center;
                }
            }


            @media (min-width: 992px) {
                .table-responsive {
                    overflow: visible;
                }
            }
        </style>
    @endpush
@endonce

{{-- ══════════════════════════════════════════════════════════════════════
     SCRIPTS
════════════════════════════════════════════════════════════════════════ --}}

{{-- initDataTable() — defined ONCE per page, shared by all instances ── --}}
@once('data-table-scripts')
    @push('js')
        <script>
            function initDataTable(config) {
                const {
                    tableId,
                    showCheckboxes
                } = config;

                const table = document.getElementById(tableId);
                if (!table || !showCheckboxes) return;

                const selectAll = document.getElementById(tableId + '-select-all');
                const bulkBar = document.getElementById(tableId + '-bulk-bar');
                const bulkCount = document.getElementById(tableId + '-bulk-count');

                /* ── Helpers ──────────────────────────────────────────────────────── */
                const getCheckboxes = () => table.querySelectorAll('.row-checkbox');
                const getSelected = () => table.querySelectorAll('.row-checkbox:checked');
                const getIds = () => Array.from(getSelected()).map(cb => cb.dataset.id ?? cb.value);

                function syncSelectAll() {
                    if (!selectAll) return;
                    const total = getCheckboxes().length;
                    const checked = getSelected().length;
                    selectAll.checked = total > 0 && checked === total;
                    selectAll.indeterminate = checked > 0 && checked < total;
                }

                function updateBulkBar() {
                    const count = getSelected().length;
                    if (bulkCount) bulkCount.textContent = count;
                    if (bulkBar) bulkBar.style.display = count > 0 ? 'flex' : 'none';

                    /* Page-level listeners can react to selection changes */
                    table.dispatchEvent(new CustomEvent('datatable:selection-change', {
                        bubbles: true,
                        detail: {
                            tableId,
                            count,
                            ids: getIds()
                        },
                    }));
                }

                /* ── Select-all ───────────────────────────────────────────────────── */
                if (selectAll) {
                    selectAll.addEventListener('change', function() {
                        getCheckboxes().forEach(cb => (cb.checked = this.checked));
                        updateBulkBar();
                    });
                }

                /* ── Row checkboxes (event-delegated — works after AJAX reloads) ─── */
                table.addEventListener('change', function(e) {
                    if (!e.target.classList.contains('row-checkbox')) return;
                    syncSelectAll();
                    updateBulkBar();
                });

                /* ── Public API — accessible from page-level JS ───────────────────── */
                table._getSelectedIds = getIds;
                table._getSelectedCount = () => getSelected().length;
            }
        </script>
    @endpush
@endonce

{{-- Per-instance boot call ──────────────────────────────────────────── --}}
@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            initDataTable({
                tableId: '{{ $tableId }}',
                showCheckboxes: {{ $showCheckboxes ? 'true' : 'false' }},
            });
        });
    </script>
@endpush