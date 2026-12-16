@props([
    'name' => 'date',
    'id' => 'date',
    'label' => 'Date',
    'placeholder' => '-- Select Date--',
    'class' => ''
])

<div {{ $attributes->merge(['class' => 'mb-2']) }} >
    <label class="form-label">{{ $label }}</label>

    <input
        type="date"
        name="{{ $name }}"
        id="{{ $id }}" 
        class="form-control date-picker disable-focus {{ $class }}"
        placeholder="{{ $placeholder }}"
    >
</div>