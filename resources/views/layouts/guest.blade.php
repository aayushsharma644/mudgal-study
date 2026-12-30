{{-- START: layouts/guest.blade.php - Option A Centered 380px Auth Shell with Public Header & Footer --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#4255FF">

    <title>@yield('title', 'Sign In — Mudgal-Study')</title>

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/mudgal-logo-icon.png') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/css/public-shell.css', 'resources/css/public-landing.css', 'resources/js/app.js'])
</head>
<body class="pub-body min-h-screen flex flex-col bg-[#F6F7FB] text-[#2E3856] antialiased">
    @include('partials.site-header')

    <main class="flex-1 flex items-center justify-center px-4 py-12 sm:py-16">
        <div class="w-full max-w-[380px]">
            @yield('content')
        </div>
    </main>

    @include('partials.site-footer')
</body>
</html>
{{-- END: layouts/guest.blade.php --}}
