{{-- START: public/track-show.blade.php - Option A Coursera 65/35 Split Archetype --}}
@extends('layouts.public')

@section('title', $track['title'] . ' — Mudgal-Study')

@section('content')
@include('partials.site-header')

<main class="py-10 bg-[#F6F7FB]">
    <div class="sh-container space-y-8">
        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-xs font-semibold text-[#7A849E]">
            <a href="{{ route('home') }}" class="hover:text-[#4255FF]">Home</a>
            <span>/</span>
            <a href="{{ route('courses.explore') }}" class="hover:text-[#4255FF]">Study Tracks</a>
            <span>/</span>
            <span class="text-[#2E3856]">{{ $track['title'] }}</span>
        </div>

        {{-- Coursera 65/35 Split --}}
        <div class="grid gap-8 lg:grid-cols-12 items-start">
            <div class="lg:col-span-8 space-y-6">
                <div class="space-y-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="ed-pill-indigo bg-[#EEF0FF] text-[#2F3EC2]">{{ $track['category'] }}</span>
                        <span class="ed-pill-amber">{{ $track['paper_tag'] }}</span>
                        <span class="nb-badge nb-badge--muted">{{ $track['language'] }}</span>
                    </div>

                    <h1 class="ed-display text-3xl sm:text-4xl font-extrabold text-[#2E3856] leading-tight">
                        {{ $track['title'] }}
                    </h1>

                    <p class="text-base text-[#586380] leading-relaxed max-w-2xl">
                        {{ $track['description'] }}
                    </p>

                    <div class="flex flex-wrap gap-3 text-sm font-semibold text-[#2E3856] pt-1">
                        <span class="px-3.5 py-1.5 rounded-full bg-white border border-[#CFD8F2]">{{ $track['level'] }}</span>
                        <span class="px-3.5 py-1.5 rounded-full bg-white border border-[#CFD8F2]">{{ $track['duration'] }}</span>
                        <span class="px-3.5 py-1.5 rounded-full bg-white border border-[#CFD8F2]">{{ $track['units_meta'] }}</span>
                    </div>
                </div>

                {{-- Ordered Unit Roadmap --}}
                <section class="bg-white border border-[#CFD8F2] rounded-2xl p-6 sm:p-8 space-y-5 shadow-sm">
                    <div>
                        <h2 class="ed-display text-2xl font-extrabold text-[#2E3856]">Syllabus Roadmap &amp; Exam Priority</h2>
                        <p class="text-sm text-[#586380] mt-1">Structured units mapped for high-scoring revision. Customize with your own PDFs inside the Studio.</p>
                    </div>

                    <div class="space-y-3">
                        @foreach ($track['syllabus'] as $idx => $unit)
                            <div class="p-4 rounded-xl bg-[#F6F7FB] border border-[#E2E7F0] flex items-start justify-between gap-3">
                                <div class="flex items-start gap-3">
                                    <span class="w-7 h-7 rounded-lg bg-[#EEF0FF] text-[#4255FF] grid place-items-center text-xs font-extrabold shrink-0">
                                        {{ $idx + 1 }}
                                    </span>
                                    <div>
                                        <h3 class="text-sm font-bold text-[#2E3856]">{{ $unit['title'] }}</h3>
                                        <p class="text-xs text-[#586380] mt-1">{{ $unit['topics'] }}</p>
                                    </div>
                                </div>
                                <span class="nb-badge nb-badge--{{ strtolower($unit['priority']) }}">{{ $unit['priority'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </section>
            </div>

            {{-- Right Sticky CTA Card --}}
            <aside class="lg:col-span-4 lg:sticky lg:top-24 bg-white border border-[#CFD8F2] rounded-2xl p-6 space-y-4 shadow-md">
                <div class="aspect-video w-full overflow-hidden rounded-xl bg-[#EDF0F7]">
                    <img src="{{ $track['image'] }}" alt="{{ $track['title'] }}" class="w-full h-full object-cover">
                </div>

                <div class="space-y-2.5 text-sm text-[#586380]">
                    <p class="font-bold text-[#2E3856]">Included in your AI Notebook:</p>
                    <p class="flex items-center gap-2"><svg class="w-4 h-4 text-[#10B981] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>Upload Syllabus &amp; Past Paper PDFs</p>
                    <p class="flex items-center gap-2"><svg class="w-4 h-4 text-[#10B981] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>Source-Cited AI Chat</p>
                    <p class="flex items-center gap-2"><svg class="w-4 h-4 text-[#10B981] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>Visual Concept Maps</p>
                    <p class="flex items-center gap-2"><svg class="w-4 h-4 text-[#10B981] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>Audio Notes, Flashcards &amp; Quizzes</p>
                    <p class="flex items-center gap-2"><svg class="w-4 h-4 text-[#10B981] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>Public / Private sharing &amp; Fork support</p>
                </div>

                @auth
                    <a href="{{ route('dashboard', ['create' => 1]) }}" class="ed-btn-primary w-full justify-center">Start Studying Free →</a>
                @else
                    <a href="{{ route('register') }}" class="ed-btn-primary w-full justify-center">Start Free Account →</a>
                    <a href="{{ route('courses.explore') }}" class="ed-btn-outline w-full justify-center">Explore Public Notebooks</a>
                @endauth
            </aside>
        </div>
    </div>
</main>

@include('partials.site-footer')
@endsection
{{-- END: public/track-show.blade.php --}}
