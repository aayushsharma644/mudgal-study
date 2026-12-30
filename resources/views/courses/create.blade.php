{{-- START: courses/create.blade.php - Clean Blue & White New Notebook Creator inside app-notebook shell --}}
@extends('layouts.app-notebook')

@section('title', 'Create New Notebook — Mudgal-Study')

@section('content')
<main class="nb-dash max-w-3xl space-y-6" x-data="{ submitting: false }">
    <div class="space-y-1">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-[#1D4ED8] transition">
            ← Back to My Notebooks
        </a>
        <h1 class="nb-dash__title pt-1">Create New Notebook</h1>
        <p class="nb-dash__sub">Upload Syllabus &amp; Past Paper PDFs now, or start from a topic name and let AI build the missing roadmap.</p>
    </div>

    @if ($errors->any())
        <div class="nb-alert nb-alert--error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST"
          action="{{ route('courses.store') }}"
          enctype="multipart/form-data"
          class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-5 shadow-sm"
          @submit="submitting = true">
        @csrf

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="goal_type" class="nb-label">Goal Type</label>
                <select id="goal_type" name="goal_type" class="nb-select" required>
                    @foreach ($goalTypes as $value => $label)
                        <option value="{{ $value }}" @selected(old('goal_type') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="visibility" class="nb-label">Visibility</label>
                <select id="visibility" name="visibility" class="nb-select">
                    <option value="private" @selected(old('visibility', 'private') === 'private')>Private (only me)</option>
                    <option value="public" @selected(old('visibility') === 'public')>Public (share &amp; allow forks)</option>
                </select>
            </div>
        </div>

        <div>
            <label for="title" class="nb-label">Exam, University Subject, or Skill Name</label>
            <input id="title"
                   name="title"
                   type="text"
                   value="{{ old('title') }}"
                   placeholder="e.g., Operating Systems Sem 4 or GATE CS 2027"
                   class="nb-input"
                   required>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 p-4 rounded-xl bg-slate-50 border border-slate-200">
            <div>
                <label for="syllabus_pdf" class="nb-label">Syllabus PDF <span class="font-normal text-slate-400">(optional)</span></label>
                <input id="syllabus_pdf" name="syllabus_pdf" type="file" accept="application/pdf" class="nb-input text-xs">
            </div>
            <div>
                <label for="past_paper_pdf" class="nb-label">Past Paper PDF <span class="font-normal text-slate-400">(optional)</span></label>
                <input id="past_paper_pdf" name="past_paper_pdf" type="file" accept="application/pdf" class="nb-input text-xs">
            </div>
        </div>

        <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
            <a href="{{ route('dashboard') }}" class="nb-btn">Cancel</a>
            <button type="submit" class="nb-btn nb-btn--primary" :disabled="submitting">
                <span x-show="!submitting">Create &amp; Open Studio →</span>
                <span x-show="submitting" x-cloak>Building Roadmap…</span>
            </button>
        </div>
    </form>
</main>
@endsection
{{-- END: courses/create.blade.php --}}
