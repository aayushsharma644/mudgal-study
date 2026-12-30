{{-- START: layouts/studio.blade.php - Base responsive PWA shell for AI Professor Studio (zero inline CSS or JS) --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    {{-- START: Viewport, CSRF, PWA Manifest & Webfont Pairing --}}
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#4255FF">
    <meta name="apple-mobile-web-app-capable" content="yes">

    <title>@yield('title', 'Mudgal-Study')</title>

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/mudgal-logo-icon.png') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/css/onboarding-flow.css', 'resources/css/course-context.css', 'resources/css/public-shell.css', 'resources/css/public-landing.css', 'resources/css/professor-studio.css', 'resources/js/app.js'])
    {{-- END: Viewport, CSRF, PWA Manifest & Webfont Pairing --}}
</head>
<body class="studio-body">
    {{-- START: Page Content Slot --}}
    @yield('content')
    {{-- END: Page Content Slot --}}
</body>
</html>
{{-- END: layouts/studio.blade.php --}}
