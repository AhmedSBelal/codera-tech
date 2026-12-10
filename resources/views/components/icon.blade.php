{{-- resources/views/components/icon.blade.php --}}
@props(['name', 'class' => 'icon'])

<svg {{ $attributes->merge(['class' => $class]) }} width="24" height="24" stroke-width="2" stroke="currentColor"
    fill="none" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <use href="{{ app('icons.sprite') }}#i-{{ $name }}" />
</svg>
