{{-- START: teacher/dashboard.blade.php - Dedicated Instructor Studio & Course Builder (Edit/Delete Course + Edit/Delete Lesson + YouTube Auto-Pick) --}}
@extends('layouts.app-teacher')

@section('title', 'Courses & Builder — Teacher Studio')

@section('content')
<main class="nb-dash space-y-6" x-data="{
    createOpen: {{ $errors->has('title') ? 'true' : 'false' }},
    editCourseId: null,
    lessonCourseId: null,
    editLessonId: null,
    ytLoading: false,
    ytMessage: '',
    ytResults: [],
    lessonTitleDraft: '',
    videoUrlDraft: '',
    durationDraft: '',
    async findYouTube(courseTitle) {
        this.ytMessage = '';
        this.ytResults = [];
        if (this.lessonTitleDraft.trim().length < 2) {
            this.ytMessage = 'Type a Lesson Title first to search YouTube.';
            return;
        }
        this.ytLoading = true;
        try {
            const res = await fetch('{{ route('teacher.youtube.suggest') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({
                    topic: this.lessonTitleDraft.trim(),
                    course_title: courseTitle,
                }),
            });
            const data = await res.json();
            this.ytResults = Array.isArray(data.videos) ? data.videos : [];
            if (data.message) this.ytMessage = data.message;
            else if (this.ytResults.length === 0) this.ytMessage = 'No matching embeddable videos found.';
        } catch {
            this.ytMessage = 'Network error while searching YouTube.';
        } finally {
            this.ytLoading = false;
        }
    }
}">
    @if (session('status'))
        <div class="nb-alert nb-alert--success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="nb-alert nb-alert--error">{{ $errors->first() }}</div>
    @endif

    <div class="nb-dash__head">
        <div>
            <h1 class="nb-dash__title">Courses &amp; Curriculum Builder</h1>
            <p class="nb-dash__sub">Create, edit, publish, and manage structured courses with YouTube video lectures and PDF notes.</p>
        </div>
        <button type="button" class="nb-btn nb-btn--primary rounded-full px-4" @click="createOpen = !createOpen">
            + New Official Course
        </button>
    </div>

    <section class="nb-kpi-row">
        <div class="nb-kpi">
            <p class="nb-kpi__label">Total Courses</p>
            <p class="nb-kpi__value">{{ $stats['total_notebooks'] }}</p>
        </div>
        <div class="nb-kpi">
            <p class="nb-kpi__label">Published Live</p>
            <p class="nb-kpi__value">{{ $stats['public_notebooks'] }}</p>
        </div>
        <div class="nb-kpi">
            <p class="nb-kpi__label">Enrolled Students</p>
            <p class="nb-kpi__value">{{ $stats['total_enrollments'] }}</p>
        </div>
        <div class="nb-kpi">
            <p class="nb-kpi__label">Total Lessons</p>
            <p class="nb-kpi__value">{{ $stats['total_topics'] }}</p>
        </div>
    </section>

    {{-- Create Official Course Card --}}
    <section x-show="createOpen" x-cloak class="nb-overview-card space-y-4">
        <div class="flex items-center justify-between gap-2">
            <h2 class="text-base font-extrabold">Create Official Structured Course</h2>
            <button type="button" class="nb-btn nb-btn--sm rounded-full" @click="createOpen = false">Close</button>
        </div>

        <form method="POST" action="{{ route('teacher.courses.store') }}" class="grid gap-3 md:grid-cols-2">
            @csrf
            <div class="md:col-span-2">
                <label class="nb-label" for="tc_title">Course Title *</label>
                <input id="tc_title" type="text" name="title" value="{{ old('title') }}" required placeholder="e.g., GATE CS Operating Systems Complete Batch" class="nb-input">
            </div>
            <div>
                <label class="nb-label" for="tc_goal">Category *</label>
                <select id="tc_goal" name="goal_type" class="nb-select">
                    @foreach ($goalTypes as $val => $label)
                        <option value="{{ $val }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="nb-label" for="tc_level">Level</label>
                    <select id="tc_level" name="level" class="nb-select">
                        <option value="Beginner">Beginner</option>
                        <option value="Intermediate">Intermediate</option>
                        <option value="Advanced">Advanced</option>
                    </select>
                </div>
                <div>
                    <label class="nb-label" for="tc_price">Price (INR, 0 = Free)</label>
                    <input id="tc_price" type="number" name="price_inr" min="0" value="{{ old('price_inr', 0) }}" class="nb-input">
                </div>
            </div>
            <div class="md:col-span-2">
                <label class="nb-label" for="tc_desc">Short Course Description</label>
                <textarea id="tc_desc" name="description" rows="2" placeholder="What students will master in this course…" class="nb-textarea">{{ old('description') }}</textarea>
            </div>
            <div class="md:col-span-2 flex justify-end gap-2">
                <button type="button" class="nb-btn rounded-full" @click="createOpen = false">Cancel</button>
                <button type="submit" class="nb-btn nb-btn--primary rounded-full px-5">Create Course</button>
            </div>
        </form>
    </section>

    {{-- Course Builder List --}}
    @if ($notebooks->isEmpty())
        <div class="nb-empty py-10">
            <p class="font-bold">No official courses yet</p>
            <p class="mt-1">Click <strong>+ New Official Course</strong> above to add Modules, Video Lectures, and PDF Notes.</p>
        </div>
    @else
        <section class="space-y-4">
            @foreach ($notebooks as $nb)
                <article class="nb-overview-card space-y-4">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="space-y-1.5 min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="nb-badge">{{ $nb->goal_type_label }}</span>
                                <span class="nb-badge nb-badge--muted">{{ $nb->level ?? 'Beginner' }}</span>
                                <span class="nb-badge nb-badge--muted">{{ $nb->price_inr > 0 ? '₹' . $nb->price_inr : 'Free' }}</span>
                                <span class="nb-badge nb-badge--muted">{{ (int) $nb->enrollments_count }} enrolled</span>
                                <span class="nb-badge nb-badge--muted">{{ (int) $nb->topics_count }} lessons</span>
                            </div>
                            <h2 class="text-lg font-extrabold">{{ $nb->title }}</h2>
                            @if ($nb->description)
                                <p class="text-xs opacity-75">{{ $nb->description }}</p>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <form method="POST" action="{{ route('teacher.courses.publish', $nb) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="nb-vis-pill {{ $nb->isPublic() ? 'nb-vis-pill--public' : '' }}">
                                    {{ $nb->isPublic() ? 'Published ✓' : 'Draft — Publish' }}
                                </button>
                            </form>
                            <button type="button" class="nb-btn nb-btn--sm rounded-full" @click="editCourseId = editCourseId === {{ $nb->id }} ? null : {{ $nb->id }}">
                                Edit Course
                            </button>
                            <button type="button" class="nb-btn nb-btn--sm rounded-full" @click="lessonCourseId = lessonCourseId === {{ $nb->id }} ? null : {{ $nb->id }}; editLessonId = null; lessonTitleDraft = ''; videoUrlDraft = ''; durationDraft = ''; ytResults = []; ytMessage = '';">
                                + Add Lesson
                            </button>
                            <a href="{{ route('courses.learn', $nb) }}" class="nb-btn nb-btn--primary nb-btn--sm rounded-full">Classroom →</a>
                            <form method="POST" action="{{ route('teacher.courses.destroy', $nb) }}" onsubmit="return confirm('Delete this entire course and all its lessons?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="nb-btn nb-btn--sm nb-btn--danger rounded-full">Delete</button>
                            </form>
                        </div>
                    </div>

                    {{-- Edit Course Form --}}
                    <form x-show="editCourseId === {{ $nb->id }}"
                          x-cloak
                          method="POST"
                          action="{{ route('teacher.courses.update', $nb) }}"
                          class="p-4 rounded-xl bg-[#F6F7FB] border border-[#E2E7F0] grid gap-3 md:grid-cols-2">
                        @csrf
                        @method('PATCH')
                        <div class="md:col-span-2">
                            <label class="nb-label">Course Title *</label>
                            <input type="text" name="title" value="{{ $nb->title }}" required class="nb-input">
                        </div>
                        <div>
                            <label class="nb-label">Category *</label>
                            <select name="goal_type" class="nb-select">
                                @foreach ($goalTypes as $val => $label)
                                    <option value="{{ $val }}" @selected($nb->goal_type === $val)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="nb-label">Level</label>
                                <select name="level" class="nb-select">
                                    @foreach (['Beginner', 'Intermediate', 'Advanced'] as $lvl)
                                        <option value="{{ $lvl }}" @selected(($nb->level ?? 'Beginner') === $lvl)>{{ $lvl }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="nb-label">Price (INR)</label>
                                <input type="number" name="price_inr" min="0" value="{{ (int) $nb->price_inr }}" class="nb-input">
                            </div>
                        </div>
                        <div class="md:col-span-2">
                            <label class="nb-label">Description</label>
                            <textarea name="description" rows="2" class="nb-textarea">{{ $nb->description }}</textarea>
                        </div>
                        <div class="md:col-span-2 flex justify-end gap-2">
                            <button type="button" class="nb-btn nb-btn--sm rounded-full" @click="editCourseId = null">Cancel</button>
                            <button type="submit" class="nb-btn nb-btn--primary nb-btn--sm rounded-full px-4">Save Changes</button>
                        </div>
                    </form>

                    {{-- Add Lesson Form --}}
                    <form x-show="lessonCourseId === {{ $nb->id }}"
                          x-cloak
                          method="POST"
                          action="{{ route('teacher.lessons.store', $nb) }}"
                          enctype="multipart/form-data"
                          class="p-4 rounded-xl bg-[#F6F7FB] border border-[#E2E7F0] grid gap-3 md:grid-cols-2">
                        @csrf
                        <div>
                            <label class="nb-label">Module / Unit Name *</label>
                            <input type="text" name="unit_name" required placeholder="e.g., Module 1: Process Scheduling" class="nb-input">
                        </div>
                        <div>
                            <label class="nb-label">Lesson Title *</label>
                            <input type="text" name="topic_title" x-model="lessonTitleDraft" required placeholder="e.g., CPU Scheduling Algorithms Explained" class="nb-input">
                        </div>
                        <div>
                            <label class="nb-label">Video URL (YouTube link)</label>
                            <div class="flex gap-2">
                                <input type="url" name="video_url" x-model="videoUrlDraft" placeholder="https://www.youtube.com/watch?v=..." class="nb-input flex-1">
                                <button type="button" class="nb-btn nb-btn--sm rounded-full shrink-0" @click="findYouTube(@js($nb->title))" :disabled="ytLoading">
                                    <span x-show="!ytLoading">Auto-Pick</span>
                                    <span x-show="ytLoading" x-cloak>…</span>
                                </button>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="nb-label">Duration (min)</label>
                                <input type="number" name="duration_minutes" x-model="durationDraft" min="1" max="600" placeholder="25" class="nb-input">
                            </div>
                            <div>
                                <label class="nb-label">Priority</label>
                                <select name="priority" class="nb-select">
                                    <option value="high">High</option>
                                    <option value="medium" selected>Medium</option>
                                    <option value="low">Low</option>
                                </select>
                            </div>
                        </div>
                        <div class="md:col-span-2" x-show="ytMessage || ytResults.length > 0" x-cloak>
                            <p x-show="ytMessage" class="text-xs font-semibold text-[#D97706] mb-2" x-text="ytMessage"></p>
                            <div class="grid gap-2 sm:grid-cols-2" x-show="ytResults.length > 0">
                                <template x-for="vid in ytResults" :key="vid.video_id">
                                    <button type="button"
                                            class="flex items-center gap-2.5 p-2 rounded-xl border border-[#E2E7F0] bg-white text-left hover:border-[#4255FF]"
                                            @click="videoUrlDraft = vid.url; if (vid.duration_minutes) durationDraft = vid.duration_minutes; ytResults = []; ytMessage = 'Selected: ' + vid.title;">
                                        <img :src="vid.thumbnail" :alt="vid.title" class="w-20 aspect-video rounded-md object-cover shrink-0">
                                        <div class="min-w-0 flex-1">
                                            <p class="text-xs font-bold line-clamp-2" x-text="vid.title"></p>
                                            <p class="text-[11px] opacity-70 truncate" x-text="vid.channel + (vid.duration_minutes ? ' · ' + vid.duration_minutes + 'm' : '') + ' · Score ' + vid.score"></p>
                                        </div>
                                    </button>
                                </template>
                            </div>
                        </div>
                        <div class="md:col-span-2">
                            <label class="nb-label">Lesson Notes PDF (optional)</label>
                            <input type="file" name="notes_pdf" accept=".pdf,.txt,.md" class="nb-input text-xs">
                        </div>
                        <div class="md:col-span-2 flex justify-end gap-2">
                            <button type="button" class="nb-btn nb-btn--sm rounded-full" @click="lessonCourseId = null">Cancel</button>
                            <button type="submit" class="nb-btn nb-btn--primary nb-btn--sm rounded-full px-4">Save Lesson</button>
                        </div>
                    </form>

                    {{-- Existing Lessons List with Inline Edit --}}
                    @if ($nb->topics->isNotEmpty())
                        <div class="nb-module-card">
                            @foreach ($nb->topics as $t)
                                <div class="border-b border-[#E2E7F0] last:border-b-0">
                                    <div class="nb-lesson-row justify-between cursor-default border-b-0">
                                        <div class="flex items-center gap-2.5 min-w-0 flex-1">
                                            <span class="nb-status-circle">{{ $loop->iteration }}</span>
                                            <div class="min-w-0">
                                                <p class="text-sm font-semibold truncate">{{ $t->topic_title }}</p>
                                                <p class="text-[11px] opacity-65 truncate">
                                                    {{ $t->unit_name }}
                                                    @if ($t->video_url) · Video attached @endif
                                                    @if ($t->notes_pdf_path) · PDF Notes @endif
                                                    @if ($t->duration_minutes) · {{ $t->duration_minutes }}m @endif
                                                </p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-1.5 shrink-0">
                                            <button type="button" class="nb-btn nb-btn--sm rounded-full text-xs" @click="editLessonId = editLessonId === {{ $t->id }} ? null : {{ $t->id }}">Edit</button>
                                            <form method="POST" action="{{ route('teacher.lessons.destroy', [$nb, $t]) }}" onsubmit="return confirm('Remove this lesson?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="nb-btn nb-btn--sm rounded-full text-xs">Delete</button>
                                            </form>
                                        </div>
                                    </div>

                                    <form x-show="editLessonId === {{ $t->id }}"
                                          x-cloak
                                          method="POST"
                                          action="{{ route('teacher.lessons.update', [$nb, $t]) }}"
                                          enctype="multipart/form-data"
                                          class="p-3 bg-[#F6F7FB] border-t border-[#E2E7F0] grid gap-2.5 md:grid-cols-2">
                                        @csrf
                                        @method('PATCH')
                                        <div>
                                            <label class="nb-label">Module / Unit *</label>
                                            <input type="text" name="unit_name" value="{{ $t->unit_name }}" required class="nb-input">
                                        </div>
                                        <div>
                                            <label class="nb-label">Lesson Title *</label>
                                            <input type="text" name="topic_title" value="{{ $t->topic_title }}" required class="nb-input">
                                        </div>
                                        <div>
                                            <label class="nb-label">Video URL</label>
                                            <input type="url" name="video_url" value="{{ $t->video_url }}" class="nb-input">
                                        </div>
                                        <div class="grid grid-cols-2 gap-2.5">
                                            <div>
                                                <label class="nb-label">Duration (min)</label>
                                                <input type="number" name="duration_minutes" min="1" max="600" value="{{ $t->duration_minutes }}" class="nb-input">
                                            </div>
                                            <div>
                                                <label class="nb-label">Priority</label>
                                                <select name="priority" class="nb-select">
                                                    <option value="high" @selected($t->priority === 'high')>High</option>
                                                    <option value="medium" @selected($t->priority === 'medium')>Medium</option>
                                                    <option value="low" @selected($t->priority === 'low')>Low</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="md:col-span-2">
                                            <label class="nb-label">Replace PDF Notes (optional)</label>
                                            <input type="file" name="notes_pdf" accept=".pdf,.txt,.md" class="nb-input text-xs">
                                        </div>
                                        <div class="md:col-span-2 flex justify-end gap-2">
                                            <button type="button" class="nb-btn nb-btn--sm rounded-full" @click="editLessonId = null">Cancel</button>
                                            <button type="submit" class="nb-btn nb-btn--primary nb-btn--sm rounded-full px-4">Update Lesson</button>
                                        </div>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </article>
            @endforeach
        </section>
    @endif
</main>
@endsection
{{-- END: teacher/dashboard.blade.php --}}
