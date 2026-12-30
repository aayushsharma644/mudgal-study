@extends('layouts.professor')

@section('title', 'Personalize Your AI Professor')

@section('content')
{{-- START: Onboarding Header --}}
<header class="prof-topbar">
    <a href="{{ route('dashboard') }}" class="prof-brand">
        <span class="prof-brand-mark">P</span>
        <div>
            <p class="font-display text-base font-bold leading-tight">AI Professor</p>
            <p class="text-xs text-[#65717C]">Adaptive Learning Studio</p>
        </div>
    </a>
    @if($profile)
        <a href="{{ route('dashboard') }}" class="prof-btn-secondary">Back to Dashboard</a>
    @endif
</header>
{{-- END: Onboarding Header --}}

{{-- START: Onboarding Main Content --}}
<main class="prof-container">
    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Left Context Panel --}}
        <section class="lg:col-span-4 flex flex-col gap-4">
            <div class="prof-card">
                <p class="text-xs font-bold uppercase tracking-wider text-[#1B6B5A] mb-2">Step 1 · Learner Calibration</p>
                <h1 class="font-display text-2xl sm:text-3xl font-bold leading-tight mb-3">
                    Configure how your AI Professor teaches every concept.
                </h1>
                <p class="text-sm text-[#48535E] mb-4">
                    Every syllabus breakdown, Mermaid diagram, lesson explanation, and quiz remediation automatically adapts to these choices—keeping technical terms in crisp English.
                </p>
                <div class="prof-card-panel text-xs text-[#48535E] space-y-2">
                    <p><strong class="text-[#1E242B]">Language Mix:</strong> Learn in Hinglish, Hindi, Tamil, English, and more without losing exam terminology.</p>
                    <p><strong class="text-[#1E242B]">Bring Your Own Key:</strong> Optionally store your personal Gemini API key encrypted at rest.</p>
                </div>
            </div>
        </section>

        {{-- Right Setup Form --}}
        <section class="lg:col-span-8">
            <form method="POST" action="{{ route('onboarding.store') }}" class="prof-card space-y-6"
                  x-data="{ selectedStyle: '{{ old('learning_style', $profile?->learning_style ?? 'visual_diagrams') }}' }">
                @csrf

                @if ($errors->any())
                    <div class="p-3 rounded-lg bg-[#F6E2DE] border border-[#A33B2E]/30 text-[#A33B2E] text-sm">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="preferred_language" class="block text-sm font-semibold mb-1.5">Preferred Teaching Language</label>
                        <select id="preferred_language" name="preferred_language" class="prof-select" required>
                            @foreach ($languages as $language)
                                <option value="{{ $language }}"
                                    @selected(old('preferred_language', $profile?->preferred_language ?? 'English') === $language)>
                                    {{ $language }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="current_level" class="block text-sm font-semibold mb-1.5">Current Proficiency Level</label>
                        <select id="current_level" name="current_level" class="prof-select" required>
                            @foreach ($levels as $value => $label)
                                <option value="{{ $value }}"
                                    @selected(old('current_level', $profile?->current_level ?? 'beginner') === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <p class="block text-sm font-semibold mb-2">Learning Style</p>
                    <div class="grid gap-3 sm:grid-cols-2">
                        @php
                            $styleDescriptions = [
                                'visual_diagrams' => 'Concept maps, Mermaid flows, and side-by-side mental models.',
                                'real_world_analogies' => 'Everyday examples before formal definitions and formulas.',
                                'exam_cram' => 'High-yield bullets, memory hooks, and common scoring traps.',
                                'step_by_step_practical' => 'Numbered worked examples and guided mini exercises.',
                            ];
                        @endphp
                        @foreach ($styles as $value => $label)
                            <label class="style-option-card" :class="selectedStyle === '{{ $value }}' ? 'is-selected' : ''">
                                <input type="radio"
                                       name="learning_style"
                                       value="{{ $value }}"
                                       class="sr-only"
                                       x-model="selectedStyle"
                                       @checked(old('learning_style', $profile?->learning_style ?? 'visual_diagrams') === $value)>
                                <span class="text-sm font-bold text-[#1E242B]">{{ $label }}</span>
                                <span class="text-xs text-[#48535E]">{{ $styleDescriptions[$value] ?? '' }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="daily_study_minutes" class="block text-sm font-semibold mb-1.5">Daily Study Target (minutes)</label>
                        <input id="daily_study_minutes"
                               name="daily_study_minutes"
                               type="number"
                               min="10"
                               max="480"
                               step="5"
                               value="{{ old('daily_study_minutes', $profile?->daily_study_minutes ?? 45) }}"
                               class="prof-input"
                               required>
                    </div>

                    <div>
                        <label for="custom_gemini_key" class="block text-sm font-semibold mb-1.5">
                            Personal Gemini API Key <span class="text-xs font-normal text-[#65717C]">(optional)</span>
                        </label>
                        <input id="custom_gemini_key"
                               name="custom_gemini_key"
                               type="password"
                               autocomplete="off"
                               placeholder="{{ $profile?->custom_gemini_key ? 'Saved (leave blank to keep)' : 'AIza...' }}"
                               class="prof-input">
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-[#D9D3C7]">
                    <p class="text-xs text-[#65717C]">You can switch language or style anytime inside the study workspace.</p>
                    <button type="submit" class="prof-btn-primary">
                        Save Profile & Open Dashboard
                    </button>
                </div>
            </form>
        </section>
    </div>
</main>
{{-- END: Onboarding Main Content --}}
@endsection
