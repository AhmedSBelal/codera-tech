<!-- resources/views/dashboard/branches/index.blade.php -->
@extends('layouts.app')

@section('page-title', __('dashboard.branches.index.page_title'))
@section('page-pretitle', __('dashboard.branches.index.page_pretitle'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    @can(\App\Enums\Permission::CREATE_BRANCHES->value)
        <a href="{{ route('dashboard.branches.create') }}" class="btn btn-primary">
            <x-icon name="plus" class="icon me-2" />
            {{ __('dashboard.branches.index.create_branch') }}
        </a>
    @endcan
@endsection

@section('content')
    <div class="row row-deck row-cards">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.branches.index.all_branches') }}</h3>
                </div>

                <x-table-filter :action="route('dashboard.branches.index')"
                    :search-placeholder="__('dashboard.branches.index.search_branches')">
                    <!-- Status -->
                    <div class="col-md-2">
                        <label for="status" class="form-label">{{ __('dashboard.branches.index.status') }}</label>
                        <select name="status" class="form-select">
                            <option value="">{{ __('dashboard.roles.index.all_status') }}</option>
                            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>
                                {{ __('dashboard.branches.index.active') }}
                            </option>
                            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>
                                {{ __('dashboard.branches.index.inactive') }}
                            </option>
                        </select>
                    </div>
                </x-table-filter>

                <x-data-table id="branches-table" :show-checkboxes="false" :has-rows="$branches->isNotEmpty()"
                    :empty-title="__('dashboard.branches.index.no_branches_found')"
                    :empty-subtitle="__('dashboard.branches.index.try_adjusting_search')" :empty-colspan="7">
                    <x-slot:header>
                        <th>{{ __('dashboard.branches.index.number') }}</th>
                        <th>{{ __('dashboard.branches.index.name') }}</th>
                        <th>{{ __('dashboard.branches.index.address') }}</th>
                        <th>{{ __('dashboard.branches.index.phone') }}</th>
                        <th>{{ __('dashboard.branches.index.email') }}</th>
                        <th>{{ __('dashboard.branches.index.status') }}</th>
                        <th class="w-1">{{ __('dashboard.branches.index.actions') }}</th>
                    </x-slot:header>

                    <x-slot:emptyIcon>
                        <x-icon name="building" class="icon icon-4x text-muted" />
                    </x-slot:emptyIcon>

                    <x-slot:emptyAction>
                        <a href="{{ route('dashboard.branches.create') }}" class="btn btn-primary">
                            <x-icon name="plus" class="icon me-2" />
                            {{ __('dashboard.branches.index.create_first_branch') }}
                        </a>
                    </x-slot:emptyAction>

                    @foreach($branches as $branch)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="d-flex py-1 align-items-center">
                                    @if($branch->image)
                                        <span class="avatar avatar-rounded me-2"
                                            style="background-image: url({{ asset('storage/' . $branch->image) }})"></span>
                                    @else
                                        <span class="avatar avatar-rounded me-2 bg-blue-lt">
                                            <x-icon name="store" class="icon" />
                                        </span>
                                    @endif
                                    <div class="flex-fill">
                                        <div class="font-weight-medium">{{ $branch->getTranslation('name', 'ar') }}</div>
                                        @if($branch->getTranslation('name', 'en'))
                                            <div class="text-muted">{{ $branch->getTranslation('name', 'en') }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="text-muted">
                                    {{ Str::limit($branch->getTranslation('address', app()->getLocale()), 50) }}
                                </div>
                            </td>
                            <td>{{ $branch->phone ?? '-' }}</td>
                            <td>{{ $branch->email ?? '-' }}</td>

                            <!-- Status -->
                            <td>
                                @can(\App\Enums\Permission::TOGGLE_BRANCH_STATUS->value)
                                    <form action="{{ route('dashboard.branches.toggle-status', $branch) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-ghost-secondary"
                                            title="{{ __('dashboard.branches.index.click_to_toggle') }}">
                                            @if($branch->is_active)
                                                <span class="badge bg-green-lt text-green">
                                                    <x-icon name="circle-check" class="icon icon-sm me-1" />
                                                    {{ __('dashboard.branches.index.active') }}
                                                </span>
                                            @else
                                                <span class="badge bg-secondary-lt text-secondary">
                                                    <x-icon name="circle-x" class="icon icon-sm me-1" />
                                                    {{ __('dashboard.branches.index.inactive') }}
                                                </span>
                                            @endif
                                        </button>
                                    </form>
                                @else
                                    {{-- لو معندوش صلاحية التغيير، يشوف الحالة بس من غير ما يقدر يضغط --}}
                                    @if($branch->is_active)
                                        <span class="badge bg-green-lt text-green">
                                            <x-icon name="circle-check" class="icon icon-sm me-1" />
                                            {{ __('dashboard.branches.index.active') }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-lt text-secondary">
                                            <x-icon name="circle-x" class="icon icon-sm me-1" />
                                            {{ __('dashboard.branches.index.inactive') }}
                                        </span>
                                    @endif
                                @endcan
                            </td>

                            <!-- Actions -->
                            <td>
                                @php
                                    // use App\Enums\Permission;

                                    $actions = [];

                                    $actions[] = [
                                        'key' => 'view',
                                        'type' => 'link',
                                        'url' => route('dashboard.branches.show', $branch),
                                        'class' => 'btn btn-sm btn-icon btn-ghost-secondary',
                                        'title' => __('dashboard.branches.index.view'),
                                        'icon' => 'eye',
                                        'permission' => App\Enums\Permission::VIEW_BRANCHES->value,
                                    ];

                                    $actions[] = [
                                        'key' => 'edit',
                                        'type' => 'link',
                                        'url' => route('dashboard.branches.edit', $branch),
                                        'class' => 'btn btn-sm btn-icon btn-ghost-primary',
                                        'title' => __('dashboard.branches.index.edit'),
                                        'icon' => 'edit',
                                        'permission' => App\Enums\Permission::EDIT_BRANCHES->value,
                                    ];

                                    $actions[] = [
                                        'key' => 'delete',
                                        'type' => 'form',
                                        'url' => route('dashboard.branches.destroy', $branch),
                                        'method' => 'DELETE',
                                        'class' => 'btn btn-sm btn-icon btn-ghost-danger delete-btn',
                                        'title' => __('dashboard.branches.index.delete'),
                                        'icon' => 'trash',
                                        'permission' => App\Enums\Permission::DELETE_BRANCHES->value,
                                    ];

                                    // فلترة الأكشنز على حسب صلاحيات اليوزر الحالي
                                    $actions = array_filter($actions, function ($action) {
                                        return auth()->user()->can($action['permission']);
                                    });
                                    $actions = array_values($actions); // إعادة ترقيم المصفوفة بعد الفلترة

                                    $threshold = 3;
                                    $total = count($actions);
                                    $useDropdown = $total > $threshold;

                                    if ($useDropdown) {
                                        $inlineActions = array_slice($actions, 0, 2);
                                        $dropdownActions = array_slice($actions, 2);
                                    } else {
                                        $inlineActions = $actions;
                                        $dropdownActions = [];
                                    }
                                @endphp

                                <div class="btn-list flex-nowrap">

                                    @if(count($actions) === 0)
                                        <span class="text-muted">—</span>
                                    @endif

                                    <!-- Inline buttons -->
                                    @foreach($inlineActions as $action)
                                        @if($action['type'] === 'link')
                                            <a href="{{ $action['url'] }}" class="{{ $action['class'] }}" title="{{ $action['title'] }}"
                                                aria-label="{{ $action['title'] }} {{ $branch->getTranslation('name', 'ar') }}">
                                                <x-icon :name="$action['icon']" class="icon" />
                                            </a>
                                        @elseif($action['type'] === 'form')
                                            <form action="{{ $action['url'] }}" method="POST" class="d-inline {{ $action['class'] }}">
                                                @csrf
                                                @method($action['method'])
                                                <button type="submit" class="{{ $action['class'] }}" title="{{ $action['title'] }}"
                                                    aria-label="{{ $action['title'] }} {{ $branch->getTranslation('name', 'ar') }}">
                                                    <x-icon :name="$action['icon']" class="icon" />
                                                </button>
                                            </form>
                                        @endif
                                    @endforeach

                                    <!-- Dropdown for remaining actions -->
                                    @if($useDropdown)
                                        <div class="dropdown">
                                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle"
                                                data-bs-toggle="dropdown" aria-expanded="false"
                                                title="{{ __('dashboard.branches.index.more_actions') }}">
                                                <x-icon name="dots-vertical" class="icon" />
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                @foreach($dropdownActions as $action)
                                                    @if($action['key'] === 'delete')
                                                        <div class="dropdown-divider"></div>
                                                        <form action="{{ $action['url'] }}" method="POST" class="d-block">
                                                            @csrf
                                                            @method($action['method'])
                                                            <button type="submit" class="dropdown-item text-danger delete-btn">
                                                                <x-icon :name="$action['icon']" class="icon me-2" />
                                                                {{ __('dashboard.branches.index.delete') }}
                                                            </button>
                                                        </form>
                                                    @elseif($action['type'] === 'link')
                                                        <a class="dropdown-item" href="{{ $action['url'] }}">
                                                            <x-icon :name="$action['icon']" class="icon me-2" />
                                                            {{ $action['title'] }}
                                                        </a>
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

                <x-pagination :paginator="$branches" />
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        // Delete confirmation
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function (e) {
                e.preventDefault();
                const form = this.closest('.delete-form') || this.closest('form');

                Swal.fire({
                    title: '{{ __("dashboard.branches.index.are_you_sure") }}',
                    text: '{{ __("dashboard.branches.index.cannot_revert") }}',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: '{{ __("dashboard.branches.index.yes_delete") }}',
                    cancelButtonText: '{{ __("dashboard.branches.index.cancel") }}'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endpush