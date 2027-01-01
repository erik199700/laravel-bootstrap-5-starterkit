{{-- resources/views/components/button.blade.php
     Reusable button: variant solid (default) atau outline-soft. --}}
@props([
'variant' => 'solid',
'type' => 'submit',
'icon' => null,
])

<button {{ $attributes->class([
    'btn-solid' => $variant === 'solid',
    'btn-outline-soft' => $variant === 'outline',
]) }} type="{{ $type }}">
    @if ($icon)
    <i class="bi {{ $icon }}" aria-hidden="true"></i>
    @endif
    {{ $slot }}
</button>