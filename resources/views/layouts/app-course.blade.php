{{-- START: layouts/app-course.blade.php - Dedicated Traditional Courses & Classroom Layout (ZERO Notebook chrome/links) --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#4255FF">
    <meta name="apple-mobile-web-app-capable" content="yes">

    <title>@yield('title', 'Courses — Mudgal-Study')</title>

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/mudgal-logo-icon.png') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/css/notebook-studio.css', 'resources/js/app.js'])
</head>
<body class="nb-body" x-data="{ nbTheme: localStorage.getItem('mudgal_nb_theme') || 'light' }" :data-nb-theme="nbTheme">
@php
    $isClassroom = (bool) ($classroomMode ?? false);
    $headerCourseTitle = (string) ($courseTitle ?? '');
    $headerBackUrl = (string) ($backUrl ?? route('courses.explore'));
@endphp

<div class="cr-shell">
    <header class="nb-topbar">
        <div class="nb-topbar__left min-w-0">
            @if ($isClassroom)
                <a href="{{ $headerBackUrl }}" class="nb-back-pill shrink-0" title="Back to Course Overview">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                    <span class="hidden sm:inline">Course</span>
                </a>
                <span class="nb-divider hidden sm:block"></span>
                <p class="text-sm font-extrabold truncate max-w-[42vw] sm:max-w-[46vw]" title="{{ $headerCourseTitle }}">{{ $headerCourseTitle }}</p>
            @else
                <a href="{{ route('home') }}" class="nb-logo shrink-0" title="Mudgal-Study Home">
                    <img src="{{ asset('images/mudgal-logo-icon.png') }}" alt="Mudgal-Study" class="w-8 h-8 object-contain shrink-0">
                    <span class="nb-logo__text">Mudgal-<span class="text-[#4255FF]">Study</span></span>
                </a>
                <span class="nb-divider hidden sm:block"></span>
                <nav class="hidden sm:flex items-center gap-1" aria-label="Course navigation">
                    <a href="{{ route('courses.explore') }}"
                       class="nb-btn nb-btn--sm rounded-full {{ request()->routeIs('courses.explore') ? 'nb-btn--primary' : '' }}">Courses</a>
                    @auth
                        <a href="{{ route('my-courses.index') }}"
                           class="nb-btn nb-btn--sm rounded-full {{ request()->routeIs('my-courses.*') ? 'nb-btn--primary' : '' }}">My Courses</a>
                    @endauth
                </nav>
            @endif
        </div>

        <div class="nb-topbar__right shrink-0">
            @if (! $isClassroom)
                @auth
                    <a href="{{ route('dashboard') }}" class="nb-btn nb-btn--sm rounded-full hidden md:inline-flex">Dashboard</a>
                @endauth
            @endif
            <button type="button"
                    class="nb-theme-toggle"
                    @click="nbTheme = nbTheme === 'dark' ? 'light' : 'dark'; localStorage.setItem('mudgal_nb_theme', nbTheme)"
                    :title="nbTheme === 'dark' ? 'Switch to Light Mode' : 'Switch to Dark Mode'"
                    :aria-label="nbTheme === 'dark' ? 'Switch to Light Mode' : 'Switch to Dark Mode'">
                <svg x-show="nbTheme !== 'dark'" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
                <svg x-show="nbTheme === 'dark'" x-cloak width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>
            </button>
            @auth
                <div x-data="notebookAppPrefs(@js(auth()->user()->learningProfile?->preferred_language ?? 'Hinglish'))">
                    <select class="nb-switcher"
                            aria-label="Teaching language"
                            :value="language"
                            @change="updateLanguage($event)">
                        @foreach (\App\Models\UserLearningProfile::SUPPORTED_LANGUAGES as $lang)
                            <option value="{{ $lang }}">{{ $lang }}</option>
                        @endforeach
                    </select>
                </div>
            @endauth
        </div>
    </header>

    @yield('content')
</div>
</body>
</html>
{{-- END: layouts/app-course.blade.php --}}
