{{-- resources/views/components/form-error.blade.php
     Per-field validation message (global validation errors are also shown as Toast). --}}
@props(['name', 'class' => 'field-error'])

@error($name)
<p class="{{ $class }}" role="alert">{{ $message }}</p>
@enderror