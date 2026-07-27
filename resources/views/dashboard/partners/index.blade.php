{{-- resources/views/dashboard/partners/index.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.partners.index.title'))
@section('page-pretitle', __('dashboard.partners.index.management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    @can(\App\Enums\Permission::CREATE_PARTNERS->value)
        <a href="{{ route('dashboard.partners.create') }}" class="btn btn-primary">
            <i class="ti ti-plus me-2"></i>{{ __('dashboard.partners.index.add_new') }}
        </a>
    @endcan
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
                    <!-- Type -->
                    <div class="col-md-2">
                        <label for="type" class="form-label">{{ __('dashboard.partners.index.type') }}</label>
                        <select name="type" class="form-select">
                            <option value="">{{ __('dashboard.partners.index.all_types') }}</option>
                            @foreach(\App\Enums\PartnerType::labels() as $value => $label)
                                <option value="{{ $value }}" {{ request('type') == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                
                    <!-- Status -->
                    <div class="col-md-2">
                        <label for="is_active" class="form-label">{{ __('dashboard.partners.index.status') }}</label>
                        <select name="is_active" class="form-select">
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

                <x-data-table
                    id="partners-table"
                    :show-checkboxes="false"
                    :has-rows="$partners->isNotEmpty()"
                    :empty-title="__('dashboard.partners.index.no_partners_found')"
                    :empty-colspan="6"
                >
                    <x-slot:header>
                        <th>{{ __('dashboard.partners.index.name') }}</th>
                        <th>{{ __('dashboard.partners.index.type') }}</th>
                        <th>{{ __('dashboard.partners.index.email') }}</th>
                        <th>{{ __('dashboard.partners.index.phone') }}</th>
                        <th>{{ __('dashboard.partners.index.status') }}</th>
                        <th class="w-1">{{ __('dashboard.partners.index.actions') }}</th>
                    </x-slot:header>

                    <x-slot:emptyIcon>
                        <i class="ti ti-users display-4 text-muted"></i>
                    </x-slot:emptyIcon>

                    <x-slot:emptyAction>
                        @can(\App\Enums\Permission::CREATE_PARTNERS->value)
                            <a href="{{ route('dashboard.partners.create') }}" class="btn btn-primary">
                                <i class="ti ti-plus me-2"></i>{{ __('dashboard.partners.index.add_first_partner') }}
                            </a>
                        @endcan
                    </x-slot:emptyAction>

                    @foreach($partners as $partner)
                        <tr>
                            <td>
                                @can(\App\Enums\Permission::VIEW_PARTNERS->value)
                                    <a href="{{ route('dashboard.partners.show', $partner) }}" class="text-reset text-decoration-none">
                                        <strong>{{ $partner->name }}</strong>
                                    </a>
                                @else
                                    <strong>{{ $partner->name }}</strong>
                                @endcan
                            </td>
                            <td>
                                @php
                                    $typeColors = [
                                        'supplier' => 'bg-blue-lt text-blue',
                                        'distributor' => 'bg-purple-lt text-purple',
                                        'affiliate' => 'bg-green-lt text-green',
                                        'reseller' => 'bg-orange-lt text-orange',
                                        'other' => 'bg-secondary-lt text-secondary',
                                    ];
                                    $typeIcons = [
                                        'supplier' => 'truck',
                                        'distributor' => 'store',
                                        'affiliate' => 'link',
                                        'reseller' => 'shopping-cart',
                                        'other' => 'circle',
                                    ];
                                    $typeColor = $typeColors[$partner->type] ?? 'bg-secondary-lt text-secondary';
                                    $typeIcon = $typeIcons[$partner->type] ?? 'circle';
                                @endphp
                                <span class="badge {{ $typeColor }}">
                                    <i class="ti ti-{{ $typeIcon }} me-1"></i>
                                    {{ \App\Enums\PartnerType::labels()[$partner->type] ?? $partner->type }}
                                </span>
                            </td>
                            <td>
                                @if($partner->email)
                                    <a href="mailto:{{ $partner->email }}" class="text-reset">{{ $partner->email }}</a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($partner->phone)
                                    <a href="tel:{{ $partner->phone }}" class="text-reset">{{ $partner->phone }}</a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($partner->is_active)
                                    <span class="badge bg-green-lt text-green">
                                        <i class="ti ti-circle-check me-1"></i>
                                        {{ __('dashboard.partners.index.active') }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary-lt text-secondary">
                                        <i class="ti ti-circle-x me-1"></i>
                                        {{ __('dashboard.partners.index.inactive') }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $actions = [];

                                    $actions[] = [
                                        'key'  => 'view',
                                        'type' => 'link',
                                        'url'  => route('dashboard.partners.show', $partner),
                                        'class' => 'btn btn-sm btn-icon btn-ghost-secondary',
                                        'title' => __('dashboard.partners.index.view'),
                                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" /><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" /></svg>',
                                        'permission' => \App\Enums\Permission::VIEW_PARTNERS->value,
                                    ];

                                    $actions[] = [
                                        'key'  => 'edit',
                                        'type' => 'link',
                                        'url'  => route('dashboard.partners.edit', $partner),
                                        'class' => 'btn btn-sm btn-icon btn-ghost-primary',
                                        'title' => __('dashboard.partners.index.edit'),
                                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" /><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" /><path d="M16 5l3 3" /></svg>',
                                        'permission' => \App\Enums\Permission::EDIT_PARTNERS->value,
                                    ];

                                    $actions[] = [
                                        'key'  => 'delete',
                                        'type' => 'button',
                                        'class' => 'btn btn-sm btn-icon btn-ghost-danger delete-btn',
                                        'title' => __('dashboard.partners.index.delete'),
                                        'data-url' => route('dashboard.partners.destroy', $partner),
                                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0" /><path d="M10 11l0 6" /><path d="M14 11l0 6" /><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" /><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" /></svg>',
                                        'permission' => \App\Enums\Permission::DELETE_PARTNERS->value,
                                    ];

                                    // ✅ فلتر حسب الصلاحيات
                                    $actions = array_filter($actions, function ($action) {
                                        return auth()->user()->can($action['permission']);
                                    });
                                    $actions = array_values($actions);

                                    $threshold   = 3;
                                    $total       = count($actions);
                                    $useDropdown = $total > $threshold;

                                    if ($useDropdown) {
                                        $inlineActions   = array_slice($actions, 0, 2);
                                        $dropdownActions = array_slice($actions, 2);
                                    } else {
                                        $inlineActions   = $actions;
                                        $dropdownActions = [];
                                    }
                                @endphp

                                <div class="btn-list flex-nowrap">

                                    @if(count($actions) === 0)
                                        <span class="text-muted">—</span>
                                    @endif

                                    @foreach($inlineActions as $action)
                                        @if($action['type'] === 'link')
                                            <a href="{{ $action['url'] }}"
                                            class="{{ $action['class'] }}"
                                            title="{{ $action['title'] }}"
                                            aria-label="{{ $action['title'] }} {{ $partner->name }}">
                                                {!! $action['icon'] !!}
                                            </a>
                                        @elseif($action['type'] === 'button')
                                            <button type="button"
                                                    class="{{ $action['class'] }}"
                                                    title="{{ $action['title'] }}"
                                                    aria-label="{{ $action['title'] }} {{ $partner->name }}"
                                                    data-url="{{ $action['data-url'] }}">
                                                {!! $action['icon'] !!}
                                            </button>
                                        @endif
                                    @endforeach

                                    @if($useDropdown)
                                        <div class="dropdown">
                                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle"
                                                    data-bs-toggle="dropdown" aria-expanded="false"
                                                    title="{{ __('dashboard.partners.index.more_actions') }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/>
                                                    <path d="M12 19m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/>
                                                    <path d="M12 5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/>
                                                </svg>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                @foreach($dropdownActions as $action)
                                                    @if($action['key'] === 'delete')
                                                        <div class="dropdown-divider"></div>
                                                        <button type="button" class="dropdown-item text-danger delete-btn" data-url="{{ $action['data-url'] }}">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                                <path d="M4 7l16 0" />
                                                                <path d="M10 11l0 6" />
                                                                <path d="M14 11l0 6" />
                                                                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                                            </svg>
                                                            {{ __('dashboard.partners.index.delete') }}
                                                        </button>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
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
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const url = this.getAttribute('data-url');
            
            Swal.fire({
                title: '{{ __("dashboard.partners.index.delete_confirm_title") }}',
                text: '{{ __("dashboard.partners.index.delete_confirm") }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: '{{ __("dashboard.partners.index.delete_confirm_button") }}',
                cancelButtonText: '{{ __("dashboard.partners.index.cancel") }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = url;
                    
                    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    const csrfInput = document.createElement('input');
                    csrfInput.type = 'hidden';
                    csrfInput.name = '_token';
                    csrfInput.value = csrfToken;
                    
                    const methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    methodInput.value = 'DELETE';
                    
                    form.appendChild(csrfInput);
                    form.appendChild(methodInput);
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        });
    });
    </script>
@endpush