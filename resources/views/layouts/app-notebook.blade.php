{{-- START: layouts/app-notebook.blade.php - Separate User System with Collapsible ChatGPT/Notion Left Sidebar (NO public header/footer) --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#4255FF">
    <meta name="apple-mobile-web-app-capable" content="yes">

    <title>@yield('title', 'Mudgal-Study Notebook')</title>

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/mudgal-logo-icon.png') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/css/notebook-studio.css', 'resources/css/onboarding-flow.css', 'resources/js/app.js'])
</head>
<body class="nb-body" x-data="{ nbTheme: localStorage.getItem('mudgal_nb_theme') || 'light' }" :data-nb-theme="nbTheme">
@php
    $isMinimal = (bool) ($minimalChrome ?? false);
    $hideSidebar = (bool) ($hideSidebar ?? false);
    $sidebarCourses = $switcherCourses ?? (auth()->check() ? auth()->user()->courses()->select('id', 'title', 'goal_type')->latest('updated_at')->limit(6)->get() : collect());
    $userInitial = auth()->check() ? strtoupper(mb_substr(auth()->user()->name, 0, 1)) : 'S';
@endphp

@if ($isMinimal)
    <header class="nb-topbar">
        <div class="nb-topbar__left">
            <a href="{{ route('home') }}" class="nb-logo" title="Mudgal-Study Home">
                <img src="{{ asset('images/mudgal-logo-icon.png') }}" alt="Mudgal-Study" class="w-8 h-8 object-contain shrink-0">
                <span class="nb-logo__text">Mudgal-<span class="text-[#4255FF]">Study</span></span>
            </a>
        </div>
    </header>
    @yield('content')
@else
    <div class="nb-shell {{ $hideSidebar ? 'nb-shell--zen' : '' }}" x-data="notebookShell()">
        @if (! $hideSidebar)
        {{-- Mobile Backdrop --}}
        <div x-show="mobileOpen" x-cloak class="nb-sidebar__backdrop" @click="mobileOpen = false"></div>

        {{-- START: Collapsible ChatGPT/Notion Left Sidebar --}}
        <aside class="nb-sidebar"
               :class="{ 'is-collapsed': collapsed, 'is-mobile-open': mobileOpen }"
               aria-label="Primary navigation">
            <div class="nb-sidebar__head">
                <a href="{{ route('home') }}" class="nb-logo" title="Go to Home Page">
                    <img src="{{ asset('images/mudgal-logo-icon.png') }}" alt="Mudgal-Study" class="w-8 h-8 object-contain shrink-0">
                    <span class="nb-logo__text nb-sidebar-label">Mudgal-<span class="text-[#4255FF]">Study</span></span>
                </a>
                <button type="button"
                        class="nb-sidebar__toggle hidden lg:grid"
                        @click="toggleCollapse()"
                        :title="collapsed ? 'Expand sidebar' : 'Collapse sidebar'"
                        aria-label="Toggle sidebar">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                        <line x1="9" y1="3" x2="9" y2="21"></line>
                    </svg>
                </button>
            </div>

            <nav class="nb-sidebar__nav">
                <a href="{{ route('dashboard', ['create' => 1]) }}" class="nb-nav-item nb-nav-item--cta" title="New Notebook">
                    <span class="nb-nav-icon" aria-hidden="true">+</span>
                    <span class="nb-sidebar-label">New Notebook</span>
                </a>

                <p class="nb-sidebar__section-label nb-sidebar-label">Study</p>

                <a href="{{ route('dashboard') }}"
                   class="nb-nav-item {{ request()->routeIs('dashboard') && request()->query('tab') !== 'saved' ? 'is-active' : '' }}"
                   title="My Notebooks">
                    <span class="nb-nav-icon" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                    </span>
                    <span class="nb-sidebar-label">My Notebooks</span>
                </a>

                <a href="{{ route('my-courses.index') }}"
                   class="nb-nav-item {{ request()->routeIs('my-courses.*') ? 'is-active' : '' }}"
                   title="My Enrolled Courses">
                    <span class="nb-nav-icon" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
                    </span>
                    <span class="nb-sidebar-label">My Courses</span>
                </a>

                <a href="{{ route('courses.explore') }}"
                   class="nb-nav-item {{ request()->routeIs('courses.explore') ? 'is-active' : '' }}"
                   title="Browse Public & Teacher Courses">
                    <span class="nb-nav-icon" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"></polygon></svg>
                    </span>
                    <span class="nb-sidebar-label">Explore Courses</span>
                </a>

                <a href="{{ route('mentor.index') }}"
                   class="nb-nav-item {{ request()->routeIs('mentor.*') ? 'is-active' : '' }}"
                   title="AI Mentor Daily Coach">
                    <span class="nb-nav-icon" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l2.4 7.2H22l-6 4.6 2.3 7.2L12 16.4 5.7 21l2.3-7.2-6-4.6h7.6z"></path></svg>
                    </span>
                    <span class="nb-sidebar-label">AI Mentor</span>
                </a>

                <a href="{{ route('dashboard', ['tab' => 'saved']) }}"
                   class="nb-nav-item {{ request()->routeIs('dashboard') && request()->query('tab') === 'saved' ? 'is-active' : '' }}"
                   title="Saved & Forked">
                    <span class="nb-nav-icon" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path></svg>
                    </span>
                    <span class="nb-sidebar-label">Saved / Forked</span>
                </a>

                <p class="nb-sidebar__section-label nb-sidebar-label">Account</p>

                <a href="{{ route('contexts.index') }}"
                   class="nb-nav-item {{ request()->routeIs('contexts.*') ? 'is-active' : '' }}"
                   title="Exam & University Contexts">
                    <span class="nb-nav-icon" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16"></path><path d="M4 12h16"></path><path d="M4 18h10"></path></svg>
                    </span>
                    <span class="nb-sidebar-label">Exam Contexts</span>
                </a>

                <a href="{{ route('profile.edit') }}"
                   class="nb-nav-item {{ request()->routeIs('profile.edit') || request()->routeIs('onboarding.*') ? 'is-active' : '' }}"
                   title="Study Profile & Preferences">
                    <span class="nb-nav-icon" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"></circle><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"></path></svg>
                    </span>
                    <span class="nb-sidebar-label">My Profile</span>
                </a>

                <a href="{{ url('/user/profile') }}"
                   class="nb-nav-item {{ request()->is('user/profile') ? 'is-active' : '' }}"
                   title="Account & Security">
                    <span class="nb-nav-icon" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                    </span>
                    <span class="nb-sidebar-label">Account Settings</span>
                </a>

                <a href="{{ route('billing.history') }}"
                   class="nb-nav-item {{ request()->routeIs('billing.*') ? 'is-active' : '' }}"
                   title="Billing & Plan">
                    <span class="nb-nav-icon" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
                    </span>
                    <span class="nb-sidebar-label">Billing</span>
                </a>

                @if ($sidebarCourses->isNotEmpty())
                    <p class="nb-sidebar__section-label nb-sidebar-label">Recent Notebooks</p>
                    @foreach ($sidebarCourses->take(5) as $rc)
                        <a href="{{ route('study.show', $rc) }}"
                           class="nb-nav-item {{ isset($activeCourseId) && (int) $activeCourseId === (int) $rc->id ? 'is-active' : '' }}"
                           title="{{ $rc->title }}">
                            <span class="nb-nav-icon text-xs font-bold" aria-hidden="true">•</span>
                            <span class="nb-sidebar-label truncate">{{ $rc->title }}</span>
                        </a>
                    @endforeach
                @endif
            </nav>

            @auth
                <div class="nb-sidebar__foot">
                    <a href="{{ url('/user/profile') }}" class="nb-user-chip nb-user-chip--link" title="Open Account & Profile">
                        <span class="nb-user-avatar">{{ $userInitial }}</span>
                        <div class="nb-sidebar-label min-w-0">
                            <p class="nb-user-chip__name truncate">{{ auth()->user()->name }}</p>
                            <p class="nb-user-chip__sub truncate">{{ auth()->user()->learningProfile?->preferred_language ?? 'Hinglish' }}</p>
                        </div>
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="nb-btn nb-btn--sm w-full" title="Sign Out" aria-label="Sign Out">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                <polyline points="16 17 21 12 16 7"></polyline>
                                <line x1="21" y1="12" x2="9" y2="12"></line>
                            </svg>
                            <span class="nb-sidebar-label">Sign Out</span>
                        </button>
                    </form>
                </div>
            @endauth
        </aside>
        {{-- END: Collapsible ChatGPT/Notion Left Sidebar --}}
        @endif

        {{-- START: Main Content Column with Compact Top Bar --}}
        <div class="nb-main-col">
            <header class="nb-topbar">
                <div class="nb-topbar__left">
                    @if ($hideSidebar)
                        <a href="{{ route('dashboard') }}" class="nb-back-pill" title="Back to My Notebooks">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                            <span class="hidden sm:inline">Notebooks</span>
                        </a>
                        <span class="nb-divider hidden sm:block"></span>
                    @else
                        <button type="button"
                                class="nb-sidebar__toggle nb-mobile-menu-btn"
                                @click="mobileOpen = true"
                                aria-label="Open sidebar">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
                        </button>
                    @endif

                    @if ($sidebarCourses->isNotEmpty())
                        <label for="nb-course-switcher" class="sr-only">Switch notebook</label>
                        <select id="nb-course-switcher"
                                class="nb-switcher"
                                x-data
                                @change="if ($event.target.value) window.location.href = $event.target.value">
                            @if (! isset($activeCourseId))
                                <option value="" selected disabled>Jump to notebook…</option>
                            @endif
                            @foreach ($sidebarCourses as $sc)
                                <option value="{{ route('study.show', $sc) }}"
                                        @selected(isset($activeCourseId) && (int) $activeCourseId === (int) $sc->id)>
                                    {{ $sc->title }}
                                </option>
                            @endforeach
                        </select>
                    @else
                        <span class="text-sm font-bold text-[#2E3856] nb-desktop-hide-brand">Mudgal-Study</span>
                    @endif
                </div>

                <div class="nb-topbar__right">
                    @auth
                        @if ($hideSidebar)
                            <a href="{{ route('dashboard', ['create' => 1]) }}" class="nb-btn nb-btn--sm rounded-full hidden md:inline-flex" title="Create new notebook">
                                + Create notebook
                            </a>
                        @endif
                        <button type="button"
                                class="nb-theme-toggle"
                                @click="nbTheme = nbTheme === 'dark' ? 'light' : 'dark'; localStorage.setItem('mudgal_nb_theme', nbTheme)"
                                :title="nbTheme === 'dark' ? 'Switch to Light Mode' : 'Switch to Dark Mode'"
                                :aria-label="nbTheme === 'dark' ? 'Switch to Light Mode' : 'Switch to Dark Mode'">
                            <svg x-show="nbTheme !== 'dark'" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
                            <svg x-show="nbTheme === 'dark'" x-cloak width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>
                        </button>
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
        {{-- END: Main Content Column --}}
    </div>
@endif
</body>
</html>
{{-- END: layouts/app-notebook.blade.php --}}
