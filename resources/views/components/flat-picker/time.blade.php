@props([
    'name' => 'time',
    'id' => 'time',
    'label' => 'Time',
    'placeholder' => '-- Select Time --',
    'class' => ''
])

<div {{ $attributes->merge(['class' => 'mb-2']) }} >
    <label class="form-label">{{ $label }}</label>

    <input
        type="time"
        name="{{ $name }}"
        id="{{ $id }}" 
        class="form-control time-picker disable-focus {{ $class }}"
        placeholder="{{ $placeholder }}"
    >
</div>