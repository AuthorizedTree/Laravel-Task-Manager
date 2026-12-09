@props([
    'name',
    'id' => null,
])

@error($name)

    <div
        {{ $attributes->class(['invalid-feedback']) }}
        id="{{ $id ?? $name.'Error' }}"
    >
        {{ $message }}
    </div>

@enderror
