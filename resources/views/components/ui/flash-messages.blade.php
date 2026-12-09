@php
    $flashTypes = [
        'success' => 'success',
        'error' => 'danger',
        'warning' => 'warning',
        'info' => 'info',
    ];
@endphp

@foreach ($flashTypes as $sessionKey => $alertType)

    @if (session()->has($sessionKey))

        <x-ui.alert :type="$alertType">
            {{ session($sessionKey) }}
        </x-ui.alert>

    @endif

@endforeach
