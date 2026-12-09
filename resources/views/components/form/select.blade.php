@props([
    'name',
    'label',
    'options' => [],
    'value' => '',
    'placeholder' => 'Select an option',
    'help' => null,
    'required' => false,
    'groupClass' => '',
])

@php
    $fieldValue = old($name, $value);

    $fieldValue = is_scalar($fieldValue)
        ? (string) $fieldValue
        : '';

    $hasError = $errors->has($name);

    $optionValues = array_map(
        'strval',
        array_keys($options)
    );

    $hasValidSelection = in_array(
        $fieldValue,
        $optionValues,
        true
    );

    $describedBy = array_filter([
        $help ? $name.'Help' : null,
        $hasError ? $name.'Error' : null,
    ]);
@endphp

<div @class(['form-group', $groupClass])>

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

        @endif
    </label>

    <select
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $attributes->class([
            'custom-select',
            'is-invalid' => $hasError,
        ]) }}
        @required($required)
        @if (!empty($describedBy))
            aria-describedby="{{ implode(' ', $describedBy) }}"
        @endif
        @if ($hasError)
            aria-invalid="true"
        @endif
    >

        <option
            value=""
            @disabled($required)
            @selected(!$hasValidSelection)
        >
            {{ $placeholder }}
        </option>

        @foreach ($options as $optionValue => $optionLabel)

            <option
                value="{{ $optionValue }}"
                @selected($fieldValue === (string) $optionValue)
            >
                {{ $optionLabel }}
            </option>

        @endforeach

    </select>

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
