@props(['actions' => [], 'threshold' => 3])

@php
    $total = count($actions);
    $useDropdown = $total > $threshold;
    $inlineActions = $useDropdown ? array_slice($actions, 0, 2) : $actions;
    $dropdownActions = $useDropdown ? array_slice($actions, 2) : [];

    $buildAttrs = function($attributes = []) {
        $html = '';
        foreach ($attributes as $key => $value) {
            $html .= ' ' . $key . '="' . e($value) . '"';
        }
        return $html;
    };
@endphp

<div {{ $attributes->merge(['class' => 'btn-list flex-nowrap']) }}>
    @if($total === 0)
        <span class="text-muted">—</span>
    @endif

    {{-- الأزرار الأساسية (Inline) --}}
    @foreach($inlineActions as $action)
        @php
            $type = $action['type'] ?? 'link';
            $btnClass = 'btn btn-sm btn-icon ' . ($action['class'] ?? 'btn-outline-secondary');
            $attrs = $action['attributes'] ?? [];
            $attrs['class'] = trim(($attrs['class'] ?? '') . ' ' . $btnClass);
        @endphp

        @if($type === 'link')
            <a href="{{ $action['url'] }}" title="{{ $action['label'] }}" {!! $buildAttrs($attrs) !!}>
                <x-icon :name="$action['icon']" /> {{-- استخدمنا الكومبوننت هنا --}}
            </a>
        @elseif($type === 'form')
            <form action="{{ $action['action'] }}" method="POST" class="d-inline {{ $action['form_class'] ?? '' }}">
                @csrf
                @if(isset($action['method']) && strtoupper($action['method']) !== 'POST')
                    @method($action['method'])
                @endif
                <button type="submit" title="{{ $action['label'] }}" {!! $buildAttrs($attrs) !!}>
                    <x-icon :name="$action['icon']" /> {{-- استخدمنا الكومبوننت هنا --}}
                </button>
            </form>
        @elseif($type === 'button')
            <button type="button" title="{{ $action['label'] }}" {!! $buildAttrs($attrs) !!}>
                <x-icon :name="$action['icon']" /> {{-- استخدمنا الكومبوننت هنا --}}
            </button>
        @endif
    @endforeach

    {{-- باقي الأزرار (Dropdown) --}}
    @if(count($dropdownActions) > 0)
        <div class="dropdown">
            <button class="btn btn-outline-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" title="{{ __('dashboard.students.index.more_actions') }}">
                <x-icon name="dots-vertical" />
            </button>
            <div class="dropdown-menu dropdown-menu-end">
                @foreach($dropdownActions as $action)
                    @if(!empty($action['divider']))
                        <div class="dropdown-divider"></div>
                    @endif

                    @php
                        $type = $action['type'] ?? 'link';
                        $dropClass = 'dropdown-item ' . ($action['dropdown_class'] ?? '');
                        $attrs = $action['attributes'] ?? [];
                        $attrs['class'] = trim(($attrs['class'] ?? '') . ' ' . $dropClass);
                    @endphp

                    @if($type === 'link')
                        <a href="{{ $action['url'] }}" {!! $buildAttrs($attrs) !!}>
                            <x-icon :name="$action['icon']" class="icon me-2" /> {{-- بنبعت كلاس me-2 عشان المسافة --}}
                            {{ $action['label'] }}
                        </a>
                    @elseif($type === 'form')
                        <form action="{{ $action['action'] }}" method="POST" class="d-block m-0 p-0 {{ $action['form_class'] ?? '' }}">
                            @csrf
                            @if(isset($action['method']) && strtoupper($action['method']) !== 'POST')
                                @method($action['method'])
                            @endif
                            <button type="submit" {!! $buildAttrs($attrs) !!}>
                                <x-icon :name="$action['icon']" class="icon me-2" />
                                {{ $action['label'] }}
                            </button>
                        </form>
                    @elseif($type === 'button')
                        <button type="button" {!! $buildAttrs($attrs) !!}>
                            <x-icon :name="$action['icon']" class="icon me-2" />
                            {{ $action['label'] }}
                        </button>
                    @endif
                @endforeach
            </div>
        </div>
    @endif
</div>