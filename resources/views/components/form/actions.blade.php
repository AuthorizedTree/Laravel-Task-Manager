@props([
    'cancelUrl',
    'submitId',
    'submitLabel' => 'Save Changes',
    'loadingText' => 'Submitting...',
])

<div {{ $attributes->class(['task-form-actions']) }}>

    <a
        href="{{ $cancelUrl }}"
        class="btn btn-outline-secondary"
    >
        Cancel
    </a>

    {{ $slot }}

    <button
        type="submit"
        class="btn btn-primary"
        id="{{ $submitId }}"
        data-submit-button
        data-loading-text="{{ $loadingText }}"
    >
        {{ $submitLabel }}
    </button>

</div>
