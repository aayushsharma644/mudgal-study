{{-- START: partials/course-context-panel.blade.php - Non-intrusive Exam & Subject Context trigger pill + setup modal --}}
@php
    $contextConfig = [
        'csrfToken' => csrf_token(),
        'routes' => [
            'index' => route('contexts.index'),
            'store' => route('contexts.store'),
            'activate' => route('contexts.activate', ['context' => '__ID__']),
            'destroy' => route('contexts.destroy', ['context' => '__ID__']),
        ],
    ];
@endphp

<div x-data="courseContextPanel(@js($contextConfig))">
    {{-- Compact Header Trigger Pill --}}
    <button type="button" class="ctx-trigger" @click="openModal()" title="Configure active Exam, Subject, Syllabus & PYQ paper">
        <span class="ctx-trigger__dot" x-show="active" x-cloak></span>
        <span x-text="activeLabel"></span>
    </button>

    {{-- Setup Modal teleported to body so sticky header backdrop-filter never clips it --}}
    <template x-teleport="body">
    <div x-show="open" x-cloak class="ctx-backdrop" @click.self="open = false" role="dialog" aria-modal="true" aria-label="Course and Exam Context Setup">
        <div class="ctx-modal space-y-5">
            <div class="ctx-modal__header">
                <div>
                    <h2 class="text-lg font-extrabold text-[#0F172A]">Course & Exam Context Setup</h2>
                    <p class="text-xs text-[#64748B]">All AI lessons, quizzes, and doubt answers automatically follow your active Exam, Syllabus & PYQ paper.</p>
                </div>
                <button type="button" class="ed-btn-outline min-h-[34px] py-1 px-2.5 text-xs" @click="open = false">Close</button>
            </div>

            <div x-show="statusMessage" x-cloak class="p-2.5 rounded-lg bg-[#ECFDF5] text-[#065F46] text-xs font-semibold" x-text="statusMessage"></div>
            <div x-show="errorMessage" x-cloak class="p-2.5 rounded-lg bg-[#FEF2F2] text-[#B43F2E] text-xs font-semibold" x-text="errorMessage"></div>

            {{-- Saved Context Selector --}}
            <div x-show="contexts.length > 0" class="space-y-2">
                <p class="text-xs font-bold uppercase tracking-wider text-[#64748B]">Saved Contexts</p>
                <div class="space-y-1.5">
                    <template x-for="item in contexts" :key="item.id">
                        <div class="ctx-list-item" :class="item.is_active ? 'is-active' : ''">
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-[#0F172A] truncate" x-text="item.exam_name + ' · ' + item.subject_name"></p>
                                <p class="text-[11px] text-[#64748B]" x-text="item.is_active ? 'Active for all AI calls' : 'Saved'"></p>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <button type="button" x-show="!item.is_active" class="ed-btn-outline min-h-[30px] py-1 px-2.5 text-xs" @click="activateContext(item.id)">Use</button>
                                <button type="button" class="ed-btn-outline min-h-[30px] py-1 px-2.5 text-xs text-[#B43F2E]" @click="deleteContext(item.id)">Delete</button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Add New Context Form --}}
            <form class="space-y-3 pt-3 border-t border-[#E2E8F0]" @submit.prevent="saveContext()">
                <div class="grid gap-3 sm:grid-cols-2">
                    <div class="ctx-field">
                        <label for="ctx_exam_name" class="ctx-label">Exam Name</label>
                        <input id="ctx_exam_name" type="text" x-model="examName" placeholder="e.g., RRB JE / M.Tech Sem 1" class="ctx-input" required>
                    </div>
                    <div class="ctx-field">
                        <label for="ctx_subject_name" class="ctx-label">Subject Name</label>
                        <input id="ctx_subject_name" type="text" x-model="subjectName" placeholder="e.g., Operating Systems" class="ctx-input" required>
                    </div>
                </div>

                <div class="ctx-field">
                    <label for="ctx_syllabus_text" class="ctx-label">Full Syllabus (paste text or upload PDF/TXT)</label>
                    <textarea id="ctx_syllabus_text" rows="3" x-model="syllabusText" placeholder="Paste syllabus units here..." class="ctx-textarea"></textarea>
                    <input type="file" accept=".pdf,.txt" class="text-xs mt-1" @change="syllabusFile = $event.target.files[0] || null">
                </div>

                <div class="ctx-field">
                    <label for="ctx_pyq_text" class="ctx-label">Previous Year Question Paper (paste text or upload PDF/TXT)</label>
                    <textarea id="ctx_pyq_text" rows="3" x-model="pyqText" placeholder="Paste previous year questions here..." class="ctx-textarea"></textarea>
                    <input type="file" accept=".pdf,.txt" class="text-xs mt-1" @change="pyqFile = $event.target.files[0] || null">
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" class="ed-btn-outline" @click="open = false">Cancel</button>
                    <button type="submit" class="ed-btn-primary" :disabled="saving">
                        <span x-show="!saving">Save & Activate Context</span>
                        <span x-show="saving" x-cloak>Saving & Extracting...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    </template>
</div>
{{-- END: partials/course-context-panel.blade.php --}}
