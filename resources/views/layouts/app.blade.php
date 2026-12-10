<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') | Task Manager</title>

    {{-- Application favicon --}}
    <link rel="icon"
        type="image/svg+xml"
        href="{{ asset('images/logo.svg') }}">

    {{-- Application styles and JavaScript --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Optional page-specific styles --}}
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    {{-- Keyboard accessibility --}}
    <a
        href="#main-content"
        class="sr-only sr-only-focusable app-skip-link"
    >
        Skip to main content
    </a>

    {{-- Shared application navigation --}}
    @include('partials.navbar')

    {{-- Shared application content --}}
    <main
        id="main-content"
        class="container py-4 flex-grow-1"
        tabindex="-1"
    >

        {{-- Centralized session notifications --}}
        <x-ui.flash-messages />

        {{-- Page-specific content --}}
        @yield('content')

    </main>


    {{-- Shared application footer --}}
    @include('partials.footer')

    {{-- Optional page-specific scripts --}}
    @stack('scripts')

</body>
</html>
