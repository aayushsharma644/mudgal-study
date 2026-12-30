{{-- START: layouts/app-admin.blade.php - Dedicated Admin Operations Console Shell (Strictly separate sidebar from Student & Teacher) --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#4255FF">

    <title>@yield('title', 'Admin Console — Mudgal-Study')</title>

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
    $userInitial = auth()->check() ? strtoupper(mb_substr(auth()->user()->name, 0, 1)) : 'A';
@endphp

<div class="nb-shell" x-data="notebookShell()">
    <div x-show="mobileOpen" x-cloak class="nb-sidebar__backdrop" @click="mobileOpen = false"></div>

    {{-- Dedicated Admin Sidebar --}}
    <aside class="nb-sidebar"
           :class="{ 'is-collapsed': collapsed, 'is-mobile-open': mobileOpen }"
           aria-label="Admin Console navigation">
        <div class="nb-sidebar__head">
            <a href="{{ route('admin.dashboard') }}" class="nb-logo" title="Admin Console">
                <img src="{{ asset('images/mudgal-logo-icon.png') }}" alt="Mudgal-Study" class="w-8 h-8 object-contain shrink-0">
                <div class="nb-sidebar-label min-w-0 leading-tight">
                    <span class="nb-logo__text block">Admin Console</span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#10B981]">Operations</span>
                </div>
            </a>
            <button type="button"
                    class="nb-sidebar__toggle hidden lg:grid"
                    @click="toggleCollapse()"
                    aria-label="Toggle sidebar">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                    <line x1="9" y1="3" x2="9" y2="21"></line>
                </svg>
            </button>
        </div>

        <nav class="nb-sidebar__nav">
            <a href="{{ route('admin.dashboard') }}"
               class="nb-nav-item {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}"
               title="Platform Overview">
                <span class="nb-nav-icon" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                </span>
                <span class="nb-sidebar-label">Overview</span>
            </a>

            <a href="{{ route('admin.users') }}"
               class="nb-nav-item {{ request()->routeIs('admin.users*') ? 'is-active' : '' }}"
               title="Users & Roles">
                <span class="nb-nav-icon" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                </span>
                <span class="nb-sidebar-label">Users &amp; Roles</span>
            </a>

            <a href="{{ route('admin.courses') }}"
               class="nb-nav-item {{ request()->routeIs('admin.courses*') ? 'is-active' : '' }}"
               title="Courses Moderation">
                <span class="nb-nav-icon" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                </span>
                <span class="nb-sidebar-label">Courses</span>
            </a>

            <a href="{{ route('admin.ai-settings') }}"
               class="nb-nav-item {{ request()->routeIs('admin.ai-settings*') ? 'is-active' : '' }}"
               title="AI & API Settings">
                <span class="nb-nav-icon" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                </span>
                <span class="nb-sidebar-label">AI &amp; API Keys</span>
            </a>
        </nav>

        @auth
            <div class="nb-sidebar__foot">
                <div class="nb-user-chip">
                    <span class="nb-user-avatar">{{ $userInitial }}</span>
                    <div class="nb-sidebar-label min-w-0">
                        <p class="nb-user-chip__name truncate">{{ auth()->user()->name }}</p>
                        <p class="nb-user-chip__sub truncate">Administrator</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="nb-btn nb-btn--sm w-full" title="Sign Out">
                        <span class="nb-sidebar-label">Sign Out</span>
                    </button>
                </form>
            </div>
        @endauth
    </aside>

    <div class="nb-main-col">
        <header class="nb-topbar">
            <div class="nb-topbar__left">
                <button type="button"
                        class="nb-sidebar__toggle nb-mobile-menu-btn"
                        @click="mobileOpen = true"
                        aria-label="Open sidebar">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
                </button>
                <span class="text-xs font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-full bg-[#ECFDF5] text-[#047857]">Admin Operations</span>
            </div>

            <div class="nb-topbar__right">
                <button type="button"
                        class="nb-theme-toggle"
                        @click="nbTheme = nbTheme === 'dark' ? 'light' : 'dark'; localStorage.setItem('mudgal_nb_theme', nbTheme)"
                        :title="nbTheme === 'dark' ? 'Switch to Light Mode' : 'Switch to Dark Mode'"
                        aria-label="Toggle theme">
                    <svg x-show="nbTheme !== 'dark'" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
                    <svg x-show="nbTheme === 'dark'" x-cloak width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>
                </button>
            </div>
        </header>

        @yield('content')
    </div>
</div>
</body>
</html>
{{-- END: layouts/app-admin.blade.php --}}
