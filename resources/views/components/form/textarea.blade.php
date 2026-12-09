@props([
    'name',
    'label',
    'value' => '',
    'placeholder' => '',
    'help' => null,
    'rows' => 5,
    'required' => false,
])

@php
    $fieldValue = old($name, $value);

    $fieldValue = is_scalar($fieldValue)
        ? (string) $fieldValue
        : '';

    $hasError = $errors->has($name);

    $describedBy = array_filter([
        $help ? $name.'Help' : null,
        $hasError ? $name.'Error' : null,
    ]);
@endphp

<div class="form-group">

    <label
        for="{{ $name }}"
        class="task-form-label"
    >
        {{ $label }}

        @if ($required)

            <span
                class="text-danger"
                aria-hidden="true"
            >*</span>

        @else

            <span class="text-muted font-weight-normal">
                (optional)
            </span>

        @endif
    </label>

    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"
        {{ $attributes->class([
            'form-control',
            'is-invalid' => $hasError,
        ]) }}
        @required($required)
        @if (!empty($describedBy))
            aria-describedby="{{ implode(' ', $describedBy) }}"
        @endif
        @if ($hasError)
            aria-invalid="true"
        @endif
    >{{ $fieldValue }}</textarea>

    <x-form.error :name="$name" />

    @if ($help)

        <small
            class="form-text text-muted"
            id="{{ $name }}Help"
        >
            {{ $help }}
        </small>

    @endif

</div>
