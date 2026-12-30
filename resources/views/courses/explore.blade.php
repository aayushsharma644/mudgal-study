{{-- START: courses/explore.blade.php - Option A GitHub Explore Archetype (Public navbar for guests, Sidebar shell for logged-in students) --}}
@extends(auth()->check() ? 'layouts.app-notebook' : 'layouts.public', auth()->check() ? ['switcherCourses' => $userCourses] : [])

@section('title', 'Explore Public Notebooks — Mudgal-Study')

@section('content')
@guest
    @include('partials.site-header')
@endguest
<main class="nb-dash">
    @if (session('status'))
        <div class="nb-alert nb-alert--success">{{ session('status') }}</div>
    @endif

    <div class="nb-dash__head">
        <div>
            <h1 class="nb-dash__title text-[#2E3856]">Explore Community Notebooks</h1>
            <p class="nb-dash__sub text-[#586380]">Browse public study notebooks shared by students and fork any into your private workspace.</p>
        </div>
        @auth
            <a href="{{ route('dashboard') }}" class="nb-btn">← My Notebooks</a>
        @else
            <a href="{{ route('register') }}" class="ed-btn-primary">Create Free Account →</a>
        @endauth
    </div>

    {{-- Search, Goal Filter & Sort Bar --}}
    <form method="GET" action="{{ route('courses.explore') }}" class="nb-filter-bar">
        <input type="text"
               name="q"
               value="{{ $search }}"
               placeholder="Search exams, subjects, or skills…"
               class="nb-input flex-1 min-w-[200px]">

        <select name="goal_type" aria-label="Filter by goal type" class="nb-select w-auto min-w-[170px]">
            <option value="">All Goal Types</option>
            @foreach ($goalTypes as $value => $label)
                <option value="{{ $value }}" @selected($goalFilter === $value)>{{ $label }}</option>
            @endforeach
        </select>

        <select name="sort" aria-label="Sort notebooks" class="nb-select w-auto min-w-[150px]">
            <option value="forks" @selected($sort === 'forks')>Most Forked</option>
            <option value="newest" @selected($sort === 'newest')>Newest First</option>
        </select>

        <button type="submit" class="nb-btn nb-btn--primary">Filter</button>
    </form>

    {{-- Public Notebooks Grid --}}
    @if ($publicCourses->isEmpty())
        <div class="nb-empty py-12 bg-white border border-[#CFD8F2] rounded-2xl">
            <p class="text-base font-bold text-[#2E3856]">No public notebooks found yet</p>
            <p class="mt-1 text-[#586380]">Switch any of your notebooks in <strong>My Notebooks</strong> to <strong>Public</strong> to share it with other students.</p>
            <a href="{{ route('dashboard') }}" class="ed-btn-primary mt-4">Go to My Notebooks →</a>
        </div>
    @else
        <section class="nb-notebook-grid">
            @foreach ($publicCourses as $pub)
                <article class="nb-card bg-white border border-[#CFD8F2] hover:border-[#4255FF] transition">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="nb-badge bg-[#EEF0FF] text-[#2F3EC2]">{{ $pub->is_official ? 'Official Course' : $pub->goal_type_label }}</span>
                            <span class="nb-vis-pill nb-vis-pill--public inline-flex items-center gap-1 bg-[#ECFDF5] text-[#047857]">
                                <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
                                {{ $pub->price_inr > 0 ? '₹' . $pub->price_inr : 'Free' }}
                            </span>
                        </div>

                        <div>
                            <h2 class="text-base font-bold text-[#2E3856] leading-snug">
                                <a href="{{ route('courses.show', $pub) }}" class="hover:text-[#4255FF]">{{ $pub->title }}</a>
                            </h2>
                            <p class="text-xs text-[#7A849E] mt-1">
                                by <strong class="text-[#586380]">{{ $pub->user?->name ?? 'Student' }}</strong>
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 text-xs text-[#586380]">
                            <span class="nb-badge nb-badge--muted inline-flex items-center gap-1"><svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>{{ (int) $pub->topics_count }} topics</span>
                            <span class="nb-badge nb-badge--muted inline-flex items-center gap-1"><svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path></svg>{{ (int) $pub->sources_count }} sources</span>
                            <span class="nb-badge nb-badge--muted inline-flex items-center gap-1"><svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="18" r="3"></circle><circle cx="6" cy="6" r="3"></circle><circle cx="18" cy="6" r="3"></circle><path d="M18 9v1a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2V9"></path><line x1="12" y1="12" x2="12" y2="15"></line></svg>{{ (int) $pub->forks_count }} forks</span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-[#EDF0F7]">
                        <a href="{{ route('courses.show', $pub) }}" class="nb-btn nb-btn--sm">View Course</a>
                        @auth
                            @if ($pub->user_id === auth()->id())
                                <a href="{{ route('courses.learn', $pub) }}" class="nb-btn nb-btn--primary nb-btn--sm">Open Classroom →</a>
                            @elseif ($pub->is_official)
                                <form method="POST" action="{{ route('courses.enroll', $pub) }}">
                                    @csrf
                                    <button type="submit" class="nb-btn nb-btn--primary nb-btn--sm">
                                        Enroll &amp; Start →
                                    </button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('courses.fork', $pub) }}">
                                    @csrf
                                    <button type="submit" class="nb-btn nb-btn--primary nb-btn--sm">
                                        Fork to My Notebooks
                                    </button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="nb-btn nb-btn--primary nb-btn--sm">Sign in to Start →</a>
                        @endauth
                    </div>
                </article>
            @endforeach
        </section>

        <div class="mt-6">
            {{ $publicCourses->links() }}
        </div>
    @endif
</main>
@endsection
{{-- END: courses/explore.blade.php --}}
