<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light" data-bs-theme="light">

<head>
    @include('layouts.partials.head')
    @vite(['resources/css/app.css', 'resources/css/toast.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body>
    <a class="skip-link" href="#mainContent">Lewati ke konten utama</a>

    @include('layouts.partials.navbar')

    @include('layouts.partials.sidebar')

    <main class="app-main" id="mainContent" tabindex="-1">
        @yield('content')
    </main>

    @include('partials.logout-dialog')

    {{-- Global Toast Notification --}}
    @include('components.toast')

    @include('layouts.partials.scripts')
</body>

</html>