<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <x-frontend.header />

    @vite([
        'resources/css/frontend-vendor.css',
        'resources/css/app.css',
        'resources/css/frontend.css',
        'resources/js/app.js',
    ])

</head>

<body id="app-body">

    {{-- ===================================================== --}}
    {{-- Loader --}}
    {{-- ===================================================== --}}

    <x-frontend.loader />

    {{-- ===================================================== --}}
    {{-- Header --}}
    {{-- ===================================================== --}}

    <header id="site-header">

        <x-frontend.navbar />

    </header>

    {{-- ===================================================== --}}
    {{-- Main --}}
    {{-- ===================================================== --}}

    <main
        id="app"
        role="main">

        @yield('content')

    </main>

    {{-- ===================================================== --}}
    {{-- Footer --}}
    {{-- ===================================================== --}}

    <footer id="site-footer">

        <x-frontend.footer />

    </footer>

    {{-- ===================================================== --}}
    {{-- Floating Actions --}}
    {{-- ===================================================== --}}

    <div class="floating">
        <x-frontend.floating-whatsapp />
        <x-frontend.floating-call />
    </div>

    {{-- ===================================================== --}}
    {{-- Back To Top --}}
    {{-- ===================================================== --}}

    <x-frontend.back-to-top />

    @stack('scripts')

</body>

</html>
