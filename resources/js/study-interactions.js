/* START: study-interactions.js - Alpine.js controllers for AI Professor Studio workspace, offline lesson fallback, Mermaid zoom toggle, and chart switcher */

import {
    cacheLessonOffline,
    getCachedLessonOffline,
    renderMermaidDiagram,
    renderSafeMarkdown,
    renderWeightageChart,
} from './visual-engine';

document.addEventListener('alpine:init', () => {
    /* START: studioWorkspace - Reactive controller for study/workspace.blade.php */
    window.Alpine.data('studioWorkspace', (config) => ({
        courseId: config.courseId,
        csrfToken: config.csrfToken,
        preferredLanguage: config.preferredLanguage,
        learningStyle: config.learningStyle,
        masteryPercent: config.masteryPercent ?? 0,
        masteredCount: config.masteredCount ?? 0,
        totalTopics: config.totalTopics ?? 0,
        weightageBreakdown: config.weightageBreakdown ?? [],
        topicStatuses: config.topicStatuses ?? {},
        orderedTopicIds: Array.isArray(config.orderedTopicIds) ? config.orderedTopicIds : [],
        lessonStep: 'notes', // 'notes' | 'resources' | 'quiz' | 'flashcards'
        routes: config.routes,

        drawerOpen: false,
        sidebarOpen: window.innerWidth >= 1024,
        activeTab: 'lesson',
        diagramZoomed: false,
        chartType: 'doughnut',

        loadingTopic: false,
        regenerating: false,
        servingFromOfflineCache: false,
        statusNotice: '',
        errorNotice: '',

        topic: null,
        renderedLessonHtml: '',

        /* Ask Doubt (RAG) State */
        doubtInput: '',
        askingDoubt: false,
        doubtResponse: null,

        /* SM-2 Flashcards State */
        loadingFlashcards: false,
        flashcards: [],
        flippedCards: {},

        /* Adaptive Study Plan State */
        examDate: '',
        loadingPlan: false,
        studyPlan: null,

        /* START: init - Load initial topic and watch tab/chart transitions */
        async init() {
            if (config.initialTopicId) {
                await this.selectTopic(config.initialTopicId);
            }

            this.$watch('activeTab', async (tab) => {
                if (tab === 'diagram' && this.topic) {
                    await this.$nextTick();
                    await renderMermaidDiagram(this.$refs.mermaidCanvas, this.topic.mermaid_diagram);
                }
                if (tab === 'pattern') {
                    await this.$nextTick();
                    renderWeightageChart(this.$refs.weightageChart, this.weightageBreakdown, this.chartType);
                }
            });

            this.$watch('chartType', async (type) => {
                if (this.activeTab === 'pattern') {
                    await this.$nextTick();
                    renderWeightageChart(this.$refs.weightageChart, this.weightageBreakdown, type);
                }
            });
        },
        /* END: init */

        /* START: selectTopic - Fetch topic online, cache to localStorage, and fall back to offline copy if needed */
        async selectTopic(topicId) {
            this.drawerOpen = false;
            this.loadingTopic = true;
            this.errorNotice = '';
            this.statusNotice = '';
            this.servingFromOfflineCache = false;
            this.diagramZoomed = false;

            const url = this.routes.topicLoad.replace('__TOPIC__', topicId);

            try {
                const response = await fetch(url, {
                    headers: { Accept: 'application/json' },
                });
                const payload = await response.json();

                if (!response.ok) {
                    throw new Error(payload.message || 'Unable to load topic from server.');
                }

                this.applyTopicPayload(payload);
                cacheLessonOffline(this.courseId, payload);
                this.$dispatch('prof-topic-changed', { topicId: payload.id, topicTitle: payload.topic_title });
            } catch (error) {
                const cached = getCachedLessonOffline(this.courseId, topicId);

                if (cached) {
                    this.applyTopicPayload(cached);
                    this.servingFromOfflineCache = true;
                    this.statusNotice = 'Showing offline cached lesson from your device.';
                } else {
                    this.errorNotice = error.message || 'Network unavailable and no offline copy found.';
                }
            } finally {
                this.loadingTopic = false;
            }

            if (this.topic && this.topic.mermaid_diagram && (this.activeTab === 'diagram' || this.lessonStep === 'notes')) {
                await this.$nextTick();
                if (this.$refs.mermaidCanvas) {
                    await renderMermaidDiagram(this.$refs.mermaidCanvas, this.topic.mermaid_diagram);
                }
            }
        },
        /* END: selectTopic */

        /* START: regenerateLesson - Force Gemini refresh and overwrite localStorage cache */
        async regenerateLesson() {
            if (!this.topic || this.regenerating) {
                return;
            }

            this.regenerating = true;
            this.errorNotice = '';
            this.statusNotice = '';

            try {
                const url = this.routes.topicRegenerate.replace('__TOPIC__', this.topic.id);
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken,
                    },
                });
                const payload = await response.json();

                if (!response.ok) {
                    throw new Error(payload.message || 'Unable to refresh lesson.');
                }

                this.applyTopicPayload(payload);
                cacheLessonOffline(this.courseId, payload);
                this.servingFromOfflineCache = false;
                this.statusNotice = `Lesson refreshed in ${this.preferredLanguage} and cached offline.`;

                if (this.activeTab === 'diagram') {
                    await this.$nextTick();
                    await renderMermaidDiagram(this.$refs.mermaidCanvas, payload.mermaid_diagram);
                }
            } catch (error) {
                this.errorNotice = error.message;
            } finally {
                this.regenerating = false;
            }
        },
        /* END: regenerateLesson */

        /* START: updateTopicStatus - Persist mastery status and recalculate header progress bar */
        async updateTopicStatus(nextStatus) {
            if (!this.topic) {
                return;
            }

            this.errorNotice = '';

            try {
                const url = this.routes.topicStatus.replace('__TOPIC__', this.topic.id);
                const response = await fetch(url, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken,
                    },
                    body: JSON.stringify({ status: nextStatus }),
                });
                const payload = await response.json();

                if (!response.ok) {
                    throw new Error(payload.message || 'Failed to update status.');
                }

                this.topic.status = payload.status;
                this.topicStatuses[payload.topic_id] = payload.status;
                this.masteredCount = payload.mastered_count;
                this.totalTopics = payload.total_topics;
                this.masteryPercent = payload.mastery_percent;
            } catch (error) {
                this.errorNotice = error.message;
            }
        },
        /* END: updateTopicStatus */

        /* START: saveQuickPreferences - Sync Language/Style header toggle */
        async saveQuickPreferences() {
            this.statusNotice = '';
            this.errorNotice = '';

            try {
                const response = await fetch(this.routes.updatePreferences, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken,
                    },
                    body: JSON.stringify({
                        preferred_language: this.preferredLanguage,
                        learning_style: this.learningStyle,
                    }),
                });
                const payload = await response.json();

                if (!response.ok) {
                    throw new Error(payload.message || 'Unable to save preferences.');
                }

                this.statusNotice = 'Preferences updated. Click Refresh Lesson to rewrite cached notes.';
            } catch (error) {
                this.errorNotice = error.message;
            }
        },
        /* END: saveQuickPreferences */

        /* START: toggleDiagramZoom - Toggle zoom scale on the Mermaid canvas */
        toggleDiagramZoom() {
            this.diagramZoomed = !this.diagramZoomed;
        },
        /* END: toggleDiagramZoom */

        /* START: applyTopicPayload - Update reactive state and sanitized lesson HTML */
        applyTopicPayload(payload) {
            this.topic = payload;
            this.topicStatuses[payload.id] = payload.status;
            if (typeof payload.mastery_percent === 'number') {
                this.masteryPercent = payload.mastery_percent;
            }
            if (typeof payload.mastered_count === 'number') {
                this.masteredCount = payload.mastered_count;
            }
            if (typeof payload.total_topics === 'number') {
                this.totalTopics = payload.total_topics;
            }
            this.renderedLessonHtml = renderSafeMarkdown(payload.lesson_content);
        },
        /* END: applyTopicPayload */

        /* START: askDoubt - POST /courses/{course}/topics/{topic}/doubt */
        async askDoubt() {
            if (!this.topic || !this.doubtInput.trim() || this.askingDoubt) return;
            this.askingDoubt = true;
            this.errorNotice = '';
            try {
                const url = this.routes.topicDoubt.replace('__TOPIC__', this.topic.id);
                const res = await fetch(url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': this.csrfToken },
                    body: JSON.stringify({ question: this.doubtInput.trim() }),
                });
                const payload = await res.json();
                if (!res.ok) throw new Error(payload.message || 'Unable to answer doubt.');
                this.doubtResponse = payload;
            } catch (err) {
                this.errorNotice = err.message;
            } finally {
                this.askingDoubt = false;
            }
        },
        /* END: askDoubt */

        /* START: generateFlashcards - POST /courses/{course}/topics/{topic}/flashcards */
        async generateFlashcards() {
            if (!this.topic || this.loadingFlashcards) return;
            this.loadingFlashcards = true;
            this.errorNotice = '';
            this.flippedCards = {};
            try {
                const url = this.routes.topicFlashcards.replace('__TOPIC__', this.topic.id);
                const res = await fetch(url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': this.csrfToken },
                    body: JSON.stringify({ count: 6, weak_concepts: [this.topic.topic_title] }),
                });
                const payload = await res.json();
                if (!res.ok) throw new Error(payload.message || 'Unable to generate flashcards.');
                this.flashcards = payload.flashcards || [];
            } catch (err) {
                this.errorNotice = err.message;
            } finally {
                this.loadingFlashcards = false;
            }
        },
        /* END: generateFlashcards */

        /* START: toggleCardFlip - Flip an SM-2 flashcard */
        toggleCardFlip(index) {
            this.flippedCards[index] = !this.flippedCards[index];
        },
        /* END: toggleCardFlip */

        /* START: buildStudyPlan - POST /courses/{course}/study-plan */
        async buildStudyPlan() {
            if (!this.examDate || this.loadingPlan) return;
            this.loadingPlan = true;
            this.errorNotice = '';
            try {
                const res = await fetch(this.routes.studyPlan, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': this.csrfToken },
                    body: JSON.stringify({ exam_date: this.examDate }),
                });
                const payload = await res.json();
                if (!res.ok) throw new Error(payload.message || 'Unable to generate study plan.');
                this.studyPlan = payload;
            } catch (err) {
                this.errorNotice = err.message;
            } finally {
                this.loadingPlan = false;
            }
        },
        /* END: buildStudyPlan */

        /* START: switchCourse - Navigate via top-bar course switcher */
        switchCourse(url) {
            if (url) {
                window.location.href = url;
            }
        },
        /* START: Course Player Navigation Helpers (Prev / Next / Complete & Next / Progress) */
        get currentTopicIndex() {
            if (!this.topic || !Array.isArray(this.orderedTopicIds)) return -1;
            return this.orderedTopicIds.findIndex((id) => Number(id) === Number(this.topic.id));
        },

        get prevTopicId() {
            const idx = this.currentTopicIndex;
            return idx > 0 ? this.orderedTopicIds[idx - 1] : null;
        },

        get nextTopicId() {
            const idx = this.currentTopicIndex;
            return idx >= 0 && idx < this.orderedTopicIds.length - 1 ? this.orderedTopicIds[idx + 1] : null;
        },

        isTopicMastered(id) {
            return (this.topicStatuses[id] || '') === 'mastered';
        },

        isTopicInProgress(id) {
            return (this.topicStatuses[id] || '') === 'in_progress';
        },

        get firstUnmasteredTopicId() {
            return this.orderedTopicIds.find((id) => !this.isTopicMastered(id)) || this.orderedTopicIds[0] || null;
        },

        async completeAndNext() {
            if (!this.topic) return;
            await this.updateTopicStatus('mastered');
            const nextId = this.nextTopicId;
            if (nextId) {
                this.lessonStep = 'notes';
                await this.selectTopic(nextId);
            }
        },
        /* END: Course Player Navigation Helpers */

        /* END: switchCourse */
    }));
    /* END: studioWorkspace */

    /* START: landingPreview - Interactive Mermaid concept map preview on the public landing page */
    window.Alpine.data('landingPreview', () => ({
        mode: 'exam',
        samples: {
            exam: {
                label: 'GATE OS Deadlocks (Hinglish)',
                code: "graph TD\n    A[\"Deadlock Conditions\"] --> B[\"Mutual Exclusion\"]\n    A --> C[\"Hold & Wait\"]\n    A --> D[\"No Preemption\"]\n    A --> E[\"Circular Wait\"]\n    E --> F[\"Banker's Algorithm Fix\"]",
            },
            skill: {
                label: 'Laravel Queues (Step-by-Step)',
                code: "graph TD\n    A[\"HTTP Request\"] --> B[\"Dispatch Job\"]\n    B --> C[\"Redis / DB Queue\"]\n    C --> D[\"Worker Process\"]\n    D --> E[\"Retry / Failed Jobs\"]",
            },
            mindmap: {
                label: 'Indian Polity (Visual Map)',
                code: "mindmap\n  root((Constitution))\n    Fundamental Rights\n      Articles 12 to 35\n    Directive Principles\n      Part IV Policy\n    Parliament\n      Lok Sabha\n      Rajya Sabha",
            },
        },

        async init() {
            await this.renderActive();
        },

        async switchMode(nextMode) {
            this.mode = nextMode;
            await this.renderActive();
        },

        async renderActive() {
            const sample = this.samples[this.mode] || this.samples.exam;
            await this.$nextTick();
            await renderMermaidDiagram(this.$refs.previewDiagram, sample.code);
        },
    }));
    /* END: landingPreview */
});
/* END: study-interactions.js */
