@props([
    'name',
    'label',
    'value' => '',
    'type' => 'text',
    'placeholder' => '',
    'help' => null,
    'required' => false,
    'maxlength' => null,
    'showCounter' => false,
])

@php
    $fieldValue = old($name, $value);

    $fieldValue = is_scalar($fieldValue)
        ? (string) $fieldValue
        : '';

    $hasError = $errors->has($name);

    $describedBy = array_filter([
        $help ? $name.'Help' : null,
        $showCounter && $maxlength
            ? $name.'CharacterCount'
            : null,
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

        @endif
    </label>

    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ $fieldValue }}"
        placeholder="{{ $placeholder }}"
        {{ $attributes->class([
            'form-control',
            'is-invalid' => $hasError,
        ]) }}
        @if ($maxlength !== null)
            maxlength="{{ $maxlength }}"
        @endif
        @required($required)
        @if (!empty($describedBy))
            aria-describedby="{{ implode(' ', $describedBy) }}"
        @endif
        @if ($hasError)
            aria-invalid="true"
        @endif
    >

    <x-form.error :name="$name" />

    @if ($help || ($showCounter && $maxlength))

        <div class="title-help-row">

            @if ($help)

                <small
                    class="form-text text-muted"
                    id="{{ $name }}Help"
                >
                    {{ $help }}
                </small>

            @endif

            @if ($showCounter && $maxlength)

                <small
                    class="form-text text-muted"
                    id="{{ $name }}CharacterCount"
                >
                    {{ mb_strlen($fieldValue) }}/{{ $maxlength }}
                </small>

            @endif

        </div>

    @endif

</div>
