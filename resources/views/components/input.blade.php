{{-- resources/views/components/input.blade.php
     Reusable form input: label, required marker, password toggle, error state, old(). --}}
@props([
'name',
'label' => null,
'id' => null,
'type' => 'text',
'value' => null,
'passwordToggle' => false,
'required' => false,
'error' => null,
'autocomplete' => null,
'placeholder' => null,
'inputmode' => null,
'maxlength' => null,
'pattern' => null,
'readonly' => false,
'class' => null,
])

@php
$inputId = $id ?? $name;
$resolvedValue = old($name, $value);
$resolvedType = $type === 'password' ? 'password' : $type;
$message = $error ?? ($errors->first($name) ?: null);
$classes = trim('form-control-clean' . ' ' . ($class ?? '') . ($message ? ' is-invalid' : ''));
@endphp

<div>
    @if ($label)
    <label class="form-field-label" for="{{ $inputId }}">
        {{ $label }}@if ($required)<span class="form-required" aria-hidden="true">*</span>@endif
    </label>
    @endif

    @if ($passwordToggle && $resolvedType === 'password')
    <div class="password-input-wrap">
        <input class="{{ $classes }}" id="{{ $inputId }}" name="{{ $name }}" type="password"
            @if ($placeholder) placeholder="{{ $placeholder }}" @endif
            @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
            @if ($readonly) readonly @endif
            @if ($required) required @endif
            {{ $attributes }}>
        <button class="password-toggle-btn" type="button" data-toggle-password="{{ $inputId }}"
            aria-label="Lihat kata sandi" aria-pressed="false" title="Lihat kata sandi">
            <i class="bi bi-eye" aria-hidden="true"></i>
        </button>
    </div>
    @else
    <input class="{{ $classes }}" id="{{ $inputId }}" name="{{ $name }}" type="{{ $resolvedType }}"
        value="{{ $resolvedValue }}"
        @if ($placeholder) placeholder="{{ $placeholder }}" @endif
        @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
        @if ($inputmode) inputmode="{{ $inputmode }}" @endif
        @if ($maxlength) maxlength="{{ $maxlength }}" @endif
        @if ($pattern) pattern="{{ $pattern }}" @endif
        @if ($readonly) readonly @endif
        @if ($required) required @endif
        {{ $attributes }}>
    @endif

    <x-form-error :name="$name" class="field-error" />
</div>