{{-- resources/views/dashboard/partners/index.blade.php --}}
@extends('layouts.app')

@push('css')
    <style>
        /* --- Custom Styles for a Better UX --- */
        .page-actions .btn-primary {
            background-color: #4f46e5;
            border-color: #4f46e5;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            transition: background-color 0.2s, border-color 0.2s;
        }
        .page-actions .btn-primary:hover {
            background-color: #4338ca;
            border-color: #4338ca;
            color: white;
        }

        .action-dropdown {
            position: relative;
        }
        .action-dropdown-btn {
            background: #f3f4f6;
            border: 1px solid #d1d5db;
            color: #374151;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.2s;
        }
        .action-dropdown-btn:hover {
            background-color: #e5e7eb;
        }
        .action-dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            background-color: white;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            z-index: 50;
            min-width: 150px;
            overflow: hidden;
        }
        .action-dropdown:hover .action-dropdown-menu {
            display: block;
        }
        .action-dropdown-menu a {
            display: block;
            padding: 10px 16px;
            color: #374151;
            text-decoration: none;
            font-size: 14px;
            transition: background-color 0.2s;
        }
        .action-dropdown-menu a:hover {
            background-color: #f9fafb;
            color: #4f46e5;
        }
        .action-dropdown-menu a i {
            margin-right: 8px;
        }
        .action-dropdown-menu .danger {
            color: #dc2626;
        }
        .action-dropdown-menu .danger:hover {
            background-color: #fef2f2;
            color: #b91c1c;
        }
    </style>
@endpush

@section('page-title', __('dashboard.partners.index.title'))
@section('page-pretitle', __('dashboard.partners.index.management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <div class="page-actions">
        <a href="{{ route('dashboard.partners.create') }}" class="btn-primary">
            <i class="ti ti-plus me-2"></i>{{ __('dashboard.partners.index.add_new') }}
        </a>
    </div>
@endsection

@section('content')
    <div class="row row-deck row-cards">
        <div class="col-12">
            <div class="card">

                <!-- Filters -->
                <x-table-filter
                    :action="route('dashboard.partners.index')"
                    :search-placeholder="__('dashboard.partners.index.search_partners')"
                >
                    {{-- Type --}}
                    <div class="col-md-2">
                        <label for="type" class="form-label">{{ __('dashboard.partners.index.type') }}</label>
                        <select name="type" class="form-select me-2" onchange="this.form.submit()">
                            <option value="">{{ __('dashboard.partners.index.all_types') }}</option>
                            @foreach(\App\Enums\PartnerType::labels() as $value => $label)
                                <option value="{{ $value }}" {{ request('type') == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                
                    {{-- Status --}}
                    <div class="col-md-2">
                        <label for="is_active" class="form-label">{{ __('dashboard.partners.index.status') }}</label>
                        <select name="is_active" class="form-select me-2" onchange="this.form.submit()">
                            <option value="">{{ __('dashboard.partners.index.all_status') }}</option>
                            <option value="1" {{ request('is_active') == '1' ? 'selected' : '' }}>
                                {{ __('dashboard.partners.index.active') }}
                            </option>
                            <option value="0" {{ request('is_active') == '0' ? 'selected' : '' }}>
                                {{ __('dashboard.partners.index.inactive') }}
                            </option>
                        </select>
                    </div>
                </x-table-filter>

                <!-- ════════════════════════════════════════════════════
                    DATA TABLE
                    · id              → used by JS to target this table
                    · show-checkboxes → false (no bulk actions needed)
                    · has-rows        → false triggers the empty state
                    · empty-colspan   → must equal total column count (6)
                ════════════════════════════════════════════════════ -->
                <x-data-table
                    id="partners-table"
                    :show-checkboxes="false"
                    :has-rows="$partners->isNotEmpty()"
                    :empty-title="__('dashboard.partners.index.no_partners_found')"
                    :empty-colspan="6"
                >
                    <!-- ── Header ──────────────────────────────────── -->
                    <x-slot:header>
                        <th>{{ __('dashboard.partners.index.name') }}</th>
                        <th>{{ __('dashboard.partners.index.type') }}</th>
                        <th>{{ __('dashboard.partners.index.email') }}</th>
                        <th>{{ __('dashboard.partners.index.phone') }}</th>
                        <th>{{ __('dashboard.partners.index.status') }}</th>
                        <th class="w-1">{{ __('dashboard.branches.index.actions') }}</th>
                    </x-slot:header>

                    <!-- ── Empty-state icon ────────────────────────── -->
                    <x-slot:emptyIcon>
                        <i class="ti ti-users display-4 text-muted"></i>
                    </x-slot:emptyIcon>

                    <!-- ── Empty-state action ──────────────────────── -->
                    <x-slot:emptyAction>
                        <a href="{{ route('dashboard.partners.create') }}" class="btn btn-primary">
                            <i class="ti ti-plus me-2"></i>{{ __('dashboard.partners.index.add_first_partner') }}
                        </a>
                    </x-slot:emptyAction>

                    <!-- ── Rows ────────────────────────────────────── -->
                    @foreach($partners as $partner)
                        <tr>
                            <td>
                                <a href="{{ route('dashboard.partners.show', $partner) }}" class="text-reset text-decoration-none">
                                    <strong>{{ $partner->name }}</strong>
                                </a>
                            </td>
                            <td>{{ \App\Enums\PartnerType::labels()[$partner->type] ?? $partner->type }}</td>
                            <td>{{ $partner->email ?? '-' }}</td>
                            <td>{{ $partner->phone ?? '-' }}</td>
                            <td>
                                @if($partner->is_active)
                                    <span class="badge bg-success">{{ __('dashboard.partners.index.active') }}</span>
                                @else
                                    <span class="badge bg-danger">{{ __('dashboard.partners.index.inactive') }}</span>
                                @endif
                            </td>
                            <td>
                                <!-- Clean Actions Dropdown -->
                                <div class="action-dropdown">
                                    <button class="action-dropdown-btn">
                                        Actions <i class="ti ti-chevron-down"></i>
                                    </button>
                                    <div class="action-dropdown-menu">
                                        <a href="{{ route('dashboard.partners.show', $partner) }}">
                                            <i class="ti ti-eye"></i> {{ __('dashboard.partners.index.view') }}
                                        </a>
                                        <a href="{{ route('dashboard.partners.edit', $partner) }}">
                                            <i class="ti ti-edit"></i> {{ __('dashboard.partners.index.edit') }}
                                        </a>
                                        <form action="{{ route('dashboard.partners.destroy', $partner) }}" method="POST" class="delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="danger" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer; padding: 10px 16px; font-size: 14px;">
                                                <i class="ti ti-trash"></i> {{ __('dashboard.partners.index.delete') }}
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-data-table>

                <x-pagination :paginator="$partners" />
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Delete confirmation with SweetAlert2
        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                Swal.fire({
                    title: '{{ __("dashboard.partners.index.delete_confirm_title") }}',
                    text: '{{ __("dashboard.partners.index.delete_confirm") }}',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: '{{ __("dashboard.partners.index.delete_confirm_button") }}',
                    cancelButtonText: '{{ __("dashboard.partners.index.cancel") }}'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
    </script>
@endpush