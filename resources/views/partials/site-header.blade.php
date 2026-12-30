{{-- START: partials/site-header.blade.php - Option A Sticky Header (Quizlet airy nav, strictly separate from Student App Sidebar) --}}
<header class="sh-header" x-data="{ mobileNavOpen: false, examsOpen: false }" @keydown.escape.window="examsOpen = false; mobileNavOpen = false">
    <div class="sh-container sh-header__inner">
        {{-- Brand Logo --}}
        <a href="{{ route('home') }}" class="sh-brand">
            <img src="{{ asset('images/mudgal-logo-icon.png') }}" alt="Mudgal-Study" class="w-9 h-9 object-contain shrink-0">
            <div class="sh-brand__text">
                <p class="sh-brand__name">Mudgal-<span class="text-[#4255FF]">Study</span></p>
                <p class="sh-brand__sub hidden xl:block">AI Study Studio</p>
            </div>
        </a>

        {{-- Desktop EdTech Navigation: Exams Dropdown + Search + Explore + Pricing --}}
        <nav class="sh-nav hidden lg:flex" aria-label="Main navigation">
            <div class="relative" @click.outside="examsOpen = false">
                <button type="button"
                        class="sh-nav-link sh-nav-dropdown-btn"
                        @click="examsOpen = !examsOpen"
                        :aria-expanded="examsOpen.toString()">
                    <span>Exams &amp; Courses</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </button>
                <div x-show="examsOpen" x-cloak class="sh-dropdown-panel">
                    <a href="{{ route('exams.show', 'gate-ese') }}" class="sh-dropdown-item flex items-center gap-2.5" @click="examsOpen = false">
                        <svg class="w-4 h-4 text-[#4255FF] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"></path><path d="M2 17l10 5 10-5"></path></svg>
                        <span>GATE &amp; ESE</span>
                    </a>
                    <a href="{{ route('exams.show', 'rrb-je') }}" class="sh-dropdown-item flex items-center gap-2.5" @click="examsOpen = false">
                        <svg class="w-4 h-4 text-[#4255FF] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="3" width="16" height="16" rx="2"></rect><path d="M4 11h16"></path><path d="M12 3v8"></path></svg>
                        <span>RRB JE &amp; Railways</span>
                    </a>
                    <a href="{{ route('exams.show', 'ssc-banking') }}" class="sh-dropdown-item flex items-center gap-2.5" @click="examsOpen = false">
                        <svg class="w-4 h-4 text-[#4255FF] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                        <span>SSC CGL &amp; Banking</span>
                    </a>
                    <a href="{{ route('exams.show', 'upsc-psc') }}" class="sh-dropdown-item flex items-center gap-2.5" @click="examsOpen = false">
                        <svg class="w-4 h-4 text-[#4255FF] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"></path><path d="M5 21V7l7-4 7 4v14"></path><path d="M9 21v-8h6v8"></path></svg>
                        <span>UPSC &amp; State PSC</span>
                    </a>
                    <a href="{{ route('exams.show', 'college') }}" class="sh-dropdown-item flex items-center gap-2.5" @click="examsOpen = false">
                        <svg class="w-4 h-4 text-[#4255FF] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
                        <span>B.Tech / M.Tech Semesters</span>
                    </a>
                    <a href="{{ route('exams.show', 'tech-skills') }}" class="sh-dropdown-item flex items-center gap-2.5" @click="examsOpen = false">
                        <svg class="w-4 h-4 text-[#4255FF] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline></svg>
                        <span>Tech &amp; AI Skills</span>
                    </a>
                </div>
            </div>

            <a href="{{ route('courses.explore') }}" class="sh-nav-link {{ request()->routeIs('courses.explore') ? 'is-active' : '' }}">Explore</a>
            <a href="{{ route('pricing') }}" class="sh-nav-link {{ request()->routeIs('pricing') ? 'is-active' : '' }}">Pricing</a>
        </nav>

        {{-- Right Actions: Guests get Sign In/Start Free; Logged-in users get Go to Studio --}}
        <div class="sh-header__actions">
            @auth
                <a href="{{ route('dashboard') }}" class="ed-btn-primary">Go to Studio →</a>
                <form method="POST" action="{{ route('logout') }}" class="hidden lg:inline-flex">
                    @csrf
                    <button type="submit" class="ed-btn-outline">Sign Out</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="ed-btn-outline sh-signin-btn">Sign In</a>
                <a href="{{ route('register') }}" class="ed-btn-primary">Start Free</a>
            @endauth

            <button type="button"
                    class="sh-menu-btn lg:hidden"
                    @click="mobileNavOpen = !mobileNavOpen"
                    :aria-expanded="mobileNavOpen.toString()"
                    aria-label="Toggle navigation menu">
                <svg x-show="!mobileNavOpen" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
                <svg x-show="mobileNavOpen" x-cloak width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile & Tablet Slide-Down Menu --}}
    <div x-show="mobileNavOpen" x-cloak class="sh-mobile-menu lg:hidden" @click.outside="mobileNavOpen = false">
        <div class="sh-container sh-mobile-menu__inner">
            <form method="GET" action="{{ route('courses.explore') }}" class="sh-search-form flex w-full mb-2" role="search">
                <input type="search" name="q" placeholder="Search exams or notebooks…" class="sh-search-input flex-1">
                <button type="submit" class="sh-search-btn" aria-label="Search">Go</button>
            </form>
            <a href="{{ route('home') }}#course-catalog" class="sh-mobile-link" @click="mobileNavOpen = false">Exams &amp; Courses</a>
            <a href="{{ route('courses.explore') }}" class="sh-mobile-link" @click="mobileNavOpen = false">Explore Notebooks</a>
            <a href="{{ route('pricing') }}" class="sh-mobile-link" @click="mobileNavOpen = false">Pricing</a>
            @auth
                <a href="{{ route('dashboard') }}" class="ed-btn-primary w-full mt-2" @click="mobileNavOpen = false">Go to Studio →</a>
                <form method="POST" action="{{ route('logout') }}" class="pt-2">
                    @csrf
                    <button type="submit" class="ed-btn-outline w-full">Sign Out</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="ed-btn-outline w-full mt-2" @click="mobileNavOpen = false">Sign In</a>
                <a href="{{ route('register') }}" class="ed-btn-primary w-full mt-2" @click="mobileNavOpen = false">Start Free</a>
            @endauth
        </div>
    </div>
</header>
{{-- END: partials/site-header.blade.php --}}
