{{-- START: public/landing.blade.php - Full-width editorial landing page with live interactive Mermaid diagram preview --}}
@extends('layouts.public')

@section('title', 'AI Professor Studio — Your Personal AI Tutor for Any Exam or Skill')

@section('content')
{{-- START: Top Navigation --}}
<header class="pub-nav">
    <div class="pub-wrap pub-nav__inner">
        <a href="{{ route('home') }}" class="studio-brand">
            <span class="studio-brand-mark">P</span>
            <div>
                <p class="pub-display text-sm font-bold leading-tight">AI Professor</p>
                <p class="text-xs text-[#606B76]">Adaptive Learning Studio</p>
            </div>
        </a>

        <nav class="hidden md:flex items-center gap-6" aria-label="Primary navigation">
            <a href="{{ route('pricing') }}" class="pub-nav__link">Pricing</a>
            <a href="{{ route('legal', 'privacy') }}" class="pub-nav__link">Privacy</a>
            <a href="{{ route('legal', 'terms') }}" class="pub-nav__link">Terms</a>
        </nav>

        <div class="flex items-center gap-2">
            @auth
                <a href="{{ route('dashboard') }}" class="studio-btn-primary">Open Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="studio-btn-secondary">Sign In</a>
                <a href="{{ route('register') }}" class="studio-btn-primary">Start Free</a>
            @endauth
        </div>
    </div>
</header>
{{-- END: Top Navigation --}}

{{-- START: Hero Section with Live Interactive Diagram Preview --}}
<section class="pub-hero">
    <div class="pub-wrap pub-hero-grid">
        <div class="flex flex-col justify-between gap-6">
            <div class="space-y-4">
                <p class="studio-badge studio-badge--cached">Multi-Language · PDF-Aware · Offline Ready</p>
                <h1 class="pub-display text-4xl sm:text-5xl font-extrabold leading-[1.08] text-[#1C2229]">
                    Turn any syllabus or skill into a visual, personalized AI Professor.
                </h1>
                <p class="text-base text-[#434E59] max-w-2xl">
                    Upload your Syllabus and Past Question Paper PDFs—or simply enter a topic name. Learn in Hinglish, Hindi, Tamil, English, and more while keeping technical exam terms crisp in English.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('register') }}" class="studio-btn-primary">Create Free Account</a>
                <a href="{{ route('pricing') }}" class="studio-btn-secondary">Compare Free vs Pro</a>
            </div>

            <div class="grid gap-3 sm:grid-cols-3 pt-4 border-t border-[#D6D0C3]">
                <div>
                    <p class="pub-display text-xl font-bold text-[#176B58]">2 Modes</p>
                    <p class="text-xs text-[#434E59]">PDF priority mapping or instant roadmap</p>
                </div>
                <div>
                    <p class="pub-display text-xl font-bold text-[#176B58]">14+ Languages</p>
                    <p class="text-xs text-[#434E59]">English technical terms preserved</p>
                </div>
                <div>
                    <p class="pub-display text-xl font-bold text-[#176B58]">Offline Cache</p>
                    <p class="text-xs text-[#434E59]">Opened lessons saved to device</p>
                </div>
            </div>
        </div>

        {{-- Live Mermaid Preview powered by Alpine landingPreview --}}
        <div class="pub-preview-panel" x-data="landingPreview()">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#176B58]">Live Concept Map Preview</p>
                    <p class="text-sm font-semibold text-[#1C2229]" x-text="samples[mode].label"></p>
                </div>
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" class="studio-btn-secondary min-h-[34px] py-1 px-2.5 text-xs"
                            :class="mode === 'exam' ? 'border-[#176B58] text-[#0F473A]' : ''"
                            @click="switchMode('exam')">Exam</button>
                    <button type="button" class="studio-btn-secondary min-h-[34px] py-1 px-2.5 text-xs"
                            :class="mode === 'skill' ? 'border-[#176B58] text-[#0F473A]' : ''"
                            @click="switchMode('skill')">Skill</button>
                    <button type="button" class="studio-btn-secondary min-h-[34px] py-1 px-2.5 text-xs"
                            :class="mode === 'mindmap' ? 'border-[#176B58] text-[#0F473A]' : ''"
                            @click="switchMode('mindmap')">Mindmap</button>
                </div>
            </div>
            <div class="pub-diagram-box" x-ref="previewDiagram"></div>
            <p class="text-xs text-[#606B76]">Every topic inside the workspace generates a diagram like this, paired with sanitized Markdown notes and adaptive MCQs.</p>
        </div>
    </div>
</section>
{{-- END: Hero Section --}}

{{-- START: Core Capabilities Band (Parchment Surface) --}}
<section class="pub-band pub-band--surface">
    <div class="pub-wrap space-y-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <h2 class="pub-display text-2xl sm:text-3xl font-bold">Built for serious exam & skill preparation</h2>
            <p class="text-sm text-[#434E59]">From syllabus PDF to mastered topic in one cohesive workspace.</p>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <article class="studio-card space-y-2">
                <p class="studio-badge studio-badge--high">Priority Mapping</p>
                <h3 class="pub-display text-lg font-bold">Past Paper Analysis</h3>
                <p class="text-sm text-[#434E59]">Cross-references past questions with syllabus units to label high, medium, and low priority topics.</p>
            </article>
            <article class="studio-card space-y-2">
                <p class="studio-badge studio-badge--cached">Visual Canvas</p>
                <h3 class="pub-display text-lg font-bold">Mermaid Concept Maps</h3>
                <p class="text-sm text-[#434E59]">Interactive graph and mindmap diagrams with zoom controls and safe fallback rendering.</p>
            </article>
            <article class="studio-card space-y-2">
                <p class="studio-badge studio-badge--medium">Adaptive Engine</p>
                <h3 class="pub-display text-lg font-bold">Quiz + Remediation</h3>
                <p class="text-sm text-[#434E59]">Every wrong answer triggers targeted feedback explaining the exact misconception in your learning style.</p>
            </article>
            <article class="studio-card space-y-2">
                <p class="studio-badge studio-badge--low">Multi-Device</p>
                <h3 class="pub-display text-lg font-bold">BYO Gemini Key</h3>
                <p class="text-sm text-[#434E59]">Install as a PWA on phone or tablet. Optionally store your personal Gemini API key encrypted at rest.</p>
            </article>
        </div>
    </div>
</section>
{{-- END: Core Capabilities Band --}}

{{-- START: Footer --}}
<footer class="pub-footer">
    <div class="pub-wrap flex flex-wrap items-center justify-between gap-4 text-xs text-[#606B76]">
        <p>© {{ date('Y') }} AI Professor Studio. Built with Laravel 13, Livewire & Google Gemini.</p>
        <div class="flex flex-wrap gap-5">
            <a href="{{ route('pricing') }}" class="pub-nav__link text-xs">Pricing</a>
            <a href="{{ route('legal', 'privacy') }}" class="pub-nav__link text-xs">Privacy</a>
            <a href="{{ route('legal', 'terms') }}" class="pub-nav__link text-xs">Terms</a>
            <a href="{{ route('legal', 'refund') }}" class="pub-nav__link text-xs">Refund Policy</a>
        </div>
    </div>
</footer>
{{-- END: Footer --}}
@endsection
{{-- END: public/landing.blade.php --}}
