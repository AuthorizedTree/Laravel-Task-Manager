@props([
    'type' => 'info',
    'title' => null,
    'dismissible' => true,
])

@php
    $alertTypes = [
        'success' => [
            'title' => 'Success',
            'symbol' => '✓',
            'role' => 'status',
        ],
        'danger' => [
            'title' => 'Error',
            'symbol' => '!',
            'role' => 'alert',
        ],
        'warning' => [
            'title' => 'Warning',
            'symbol' => '!',
            'role' => 'alert',
        ],
        'info' => [
            'title' => 'Information',
            'symbol' => 'i',
            'role' => 'status',
        ],
    ];

    $type = array_key_exists($type, $alertTypes)
        ? $type
        : 'info';

    $configuration = $alertTypes[$type];

    $alertTitle = $title ?? $configuration['title'];
@endphp

<div
    {{ $attributes->class([
        'alert',
        'app-alert',
        'alert-'.$type,
        'alert-dismissible' => $dismissible,
        'fade show' => $dismissible,
    ]) }}
    role="{{ $configuration['role'] }}"
    data-app-alert
    data-alert-type="{{ $type }}"
>

    <div class="app-alert-content">

        {{-- Decorative notification symbol --}}
        <span
            class="app-alert-icon"
            aria-hidden="true"
        >
            {{ $configuration['symbol'] }}
        </span>

        <div class="app-alert-body">

            <div class="app-alert-title">
                {{ $alertTitle }}
            </div>

            <div class="app-alert-message">
                {{ $slot }}
            </div>

        </div>

    </div>

    @if ($dismissible)

        <button
            type="button"
            class="close app-alert-close"
            data-dismiss="alert"
            aria-label="Dismiss notification"
        >
            <span aria-hidden="true">&times;</span>
        </button>

    @endif

</div>
