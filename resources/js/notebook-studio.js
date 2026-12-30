/* START: notebook-studio.js - True NotebookLM 3-Pane Studio w/ Safe Markdown Rendering, Persistent Outputs, Citations & YouTube Links */
import { marked } from 'marked';
import DOMPurify from 'dompurify';

document.addEventListener('alpine:init', () => {
    /* START: notebookShell - Persists collapsible ChatGPT/Notion sidebar state across desktop & mobile */
    window.Alpine.data('notebookShell', () => ({
        collapsed: false,
        mobileOpen: false,

        init() {
            this.collapsed = localStorage.getItem('mudgal_sidebar_collapsed') === '1';
        },

        toggleCollapse() {
            this.collapsed = !this.collapsed;
            localStorage.setItem('mudgal_sidebar_collapsed', this.collapsed ? '1' : '0');
        },
    }));
    /* END: notebookShell */

    /* START: notebookSources - Full NotebookLM 3-Pane controller (Sources + Grounded Chat + Studio Suite) */
    window.Alpine.data('notebookSources', (config) => ({
        courseId: config.courseId,
        sources: Array.isArray(config.sources) ? config.sources : [],
        sourceSearch: '',
        addOpen: false,
        saving: false,
        error: '',
        sourceType: 'pdf',
        title: '',
        contentText: '',
        sourceUrl: '',
        selectedFile: null,

        /* Layout modes */
        mobilePane: 'chat',
        leftTab: 'sources', // 'sources' | 'roadmap'
        leftCollapsed: false,
        centerMode: 'chat', // 'overview' | 'chat' | 'lesson'
        studioView: 'grid', // 'grid' | 'detail'
        activeTool: 'briefing_doc',
        activeArtifact: null,
        studioArtifacts: Array.isArray(config.artifacts) ? config.artifacts : [],

        /* Grounded Chat with Citations + Thoughts + DB Feedback */
        chatInput: '',
        chatLoading: false,
        chatMessages: Array.isArray(config.chatMessages) ? config.chatMessages : [],
        toastNotice: '',
        noteTitle: '',
        noteSaving: false,

        /* Studio Tool Outputs */
        studioLoading: false,
        studioOutputs: {},
        isSpeaking: false,

        /* Personal Notes */
        notesText: '',
        notesSaved: false,

        /* Integrated Quiz State */
        quizLoading: false,
        quizQuestion: null,
        quizFeedback: '',
        quizAttemptId: null,

        init() {
            const saved = localStorage.getItem(`mudgal_notes_${this.courseId}`);
            if (saved !== null) this.notesText = saved;
            if (this.chatMessages.length === 0) {
                this.centerMode = 'overview';
            } else {
                this.centerMode = 'chat';
            }
            /* Index latest DB artifact per tool for quick lookup */
            this.studioArtifacts.forEach((art) => {
                if (art.tool_key && !this.studioOutputs[art.tool_key]) {
                    this.studioOutputs[art.tool_key] = art.content;
                }
            });
        },

        showToast(msg) {
            this.toastNotice = msg;
            window.setTimeout(() => {
                if (this.toastNotice === msg) this.toastNotice = '';
            }, 2200);
        },

        get allSourcesSelected() {
            return this.sources.length > 0 && this.sources.every((s) => s.is_active);
        },

        async toggleAllSources() {
            const targetActive = !this.allSourcesSelected;
            for (const src of this.sources) {
                if (Boolean(src.is_active) !== targetActive) {
                    await this.toggleSource(src);
                }
            }
        },

        renderMd(text) {
            if (!text) return '';
            try {
                /* Unwrap accidental backticks around markdown links (e.g. `[Watch](https://...)`) */
                const cleaned = String(text).replace(/`(\[[^\]]+\]\(https?:\/\/[^)\s]+\))`/g, '$1');
                const rawHtml = marked.parse(cleaned, { breaks: true });
                const safe = DOMPurify.sanitize(rawHtml, {
                    ADD_ATTR: ['target', 'rel'],
                });
                const tpl = document.createElement('template');
                tpl.innerHTML = safe;
                tpl.content.querySelectorAll('a[href]').forEach((a) => {
                    const href = a.getAttribute('href') || '';
                    if (/^https?:\/\//i.test(href)) {
                        a.setAttribute('target', '_blank');
                        a.setAttribute('rel', 'noopener noreferrer');
                    }
                });
                return tpl.innerHTML;
            } catch {
                return String(text).replace(/</g, '&lt;').replace(/>/g, '&gt;');
            }
        },

        youtubeSearchUrl(query) {
            return 'https://www.youtube.com/results?search_query=' + encodeURIComponent(String(query || '').trim());
        },

        get activeSourceCount() {
            return this.sources.filter((s) => s.is_active).length;
        },

        get activeSourceIds() {
            return this.sources.filter((s) => s.is_active).map((s) => s.id);
        },

        get filteredSources() {
            const q = this.sourceSearch.trim().toLowerCase();
            if (!q) return this.sources;
            return this.sources.filter((s) =>
                String(s.title || '').toLowerCase().includes(q) ||
                String(s.type_label || '').toLowerCase().includes(q)
            );
        },

        csrf() {
            return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        },

        onFileChange(event) {
            const file = event.target.files?.[0] || null;
            this.selectedFile = file;
            if (file && !this.title.trim()) {
                this.title = file.name.replace(/\.[^/.]+$/, '').replace(/[-_]+/g, ' ');
            }
        },

        resetForm() {
            this.sourceType = 'pdf';
            this.title = '';
            this.contentText = '';
            this.sourceUrl = '';
            this.selectedFile = null;
            this.error = '';
        },

        async submitSource() {
            this.error = '';
            if (this.title.trim().length < 2) {
                this.error = 'Please enter a short source title.';
                return;
            }
            this.saving = true;

            try {
                const fd = new FormData();
                fd.append('type', this.sourceType);
                fd.append('title', this.title.trim());
                if (this.contentText.trim()) fd.append('content_text', this.contentText.trim());
                if (this.sourceUrl.trim()) fd.append('source_url', this.sourceUrl.trim());
                if (this.selectedFile) fd.append('source_file', this.selectedFile);

                const res = await fetch(`/courses/${this.courseId}/sources`, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrf() },
                    body: fd,
                });
                const data = await res.json();
                if (!res.ok) {
                    this.error = data.message || 'Could not add source. Please check inputs.';
                    return;
                }
                this.sources.unshift(data.source);
                this.resetForm();
                this.addOpen = false;
            } catch {
                this.error = 'Network error while uploading source.';
            } finally {
                this.saving = false;
            }
        },

        async toggleSource(source) {
            try {
                const res = await fetch(`/courses/${this.courseId}/sources/${source.id}/toggle`, {
                    method: 'PATCH',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrf() },
                });
                if (res.ok) {
                    const data = await res.json();
                    source.is_active = data.source.is_active;
                }
            } catch { /* silent */ }
        },

        async deleteSource(sourceId) {
            try {
                const res = await fetch(`/courses/${this.courseId}/sources/${sourceId}`, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrf() },
                });
                if (res.ok) {
                    this.sources = this.sources.filter((s) => s.id !== sourceId);
                }
            } catch { /* silent */ }
        },

        /* START: sendChat - Grounded DB-persisted Q&A with inline citations, Thoughts toggle, and Feedback */
        async sendChat() {
            const q = this.chatInput.trim();
            if (!q || this.chatLoading) return;
            this.chatMessages.push({ id: null, role: 'user', text: q, citations: [], thoughts: '', feedback: null, showThoughts: false });
            this.chatInput = '';
            this.chatLoading = true;
            this.centerMode = 'chat';

            try {
                const res = await fetch(`/courses/${this.courseId}/chat`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrf(),
                    },
                    body: JSON.stringify({ question: q, source_ids: this.activeSourceIds }),
                });
                const data = await res.json();
                this.chatMessages.push({
                    id: data.id || null,
                    role: 'ai',
                    text: data.answer || data.message || 'Could not generate response.',
                    citations: Array.isArray(data.citations) ? data.citations : [],
                    thoughts: data.thoughts || '',
                    feedback: data.feedback || null,
                    created_at: data.created_at || '',
                    showThoughts: false,
                });
            } catch {
                this.chatMessages.push({ id: null, role: 'ai', text: 'Network error while reaching AI Professor.', citations: [], thoughts: '', feedback: null, showThoughts: false });
            } finally {
                this.chatLoading = false;
            }
        },
        /* END: sendChat */

        async clearChat() {
            try {
                await fetch(`/courses/${this.courseId}/chat`, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrf() },
                });
            } catch { /* silent */ }
            this.chatMessages = [];
            this.showToast('Chat cleared');
        },

        async copyMessage(msg) {
            try {
                await navigator.clipboard.writeText(String(msg.text || ''));
                this.showToast('Copied to clipboard');
            } catch {
                this.showToast('Copy failed');
            }
        },

        async toggleFeedback(msg, type) {
            if (!msg.id) {
                msg.feedback = msg.feedback === type ? null : type;
                return;
            }
            try {
                const res = await fetch(`/courses/${this.courseId}/chat/${msg.id}/feedback`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrf(),
                    },
                    body: JSON.stringify({ feedback: type }),
                });
                if (res.ok) {
                    const data = await res.json();
                    msg.feedback = data.feedback;
                }
            } catch { /* silent */ }
        },

        async saveMessageToNote(msg) {
            try {
                const res = await fetch(`/courses/${this.courseId}/studio-notes`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrf(),
                    },
                    body: JSON.stringify({ content: String(msg.text || '') }),
                });
                if (res.ok) {
                    const data = await res.json();
                    if (data.artifact) this.studioArtifacts.unshift(data.artifact);
                    this.showToast('Saved to Studio Notes');
                }
            } catch {
                this.showToast('Could not save note');
            }
        },

        async saveNoteFromEditor() {
            const body = this.notesText.trim();
            if (!body || this.noteSaving) return;
            this.noteSaving = true;
            try {
                const res = await fetch(`/courses/${this.courseId}/studio-notes`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrf(),
                    },
                    body: JSON.stringify({ title: this.noteTitle.trim(), content: body }),
                });
                if (res.ok) {
                    const data = await res.json();
                    if (data.artifact) this.studioArtifacts.unshift(data.artifact);
                    this.noteTitle = '';
                    this.notesText = '';
                    localStorage.removeItem(`mudgal_notes_${this.courseId}`);
                    this.showToast('Note saved to Studio');
                    this.studioView = 'grid';
                }
            } catch {
                this.showToast('Network error saving note');
            } finally {
                this.noteSaving = false;
            }
        },

        async openArtifact(art) {
            this.activeArtifact = art;
            this.activeTool = art.tool_key || 'notes';
            this.studioOutputs[this.activeTool] = art.content;
            this.studioView = 'detail';
            this.mobilePane = 'studio';

            if (art.is_unread && art.id) {
                art.is_unread = false;
                try {
                    await fetch(`/courses/${this.courseId}/artifacts/${art.id}/read`, {
                        method: 'PATCH',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrf() },
                    });
                } catch { /* silent */ }
            }

            if (art.tool_key === 'mind_map' && window.renderMermaidDiagram) {
                this.$nextTick(() => {
                    const target = this.$refs.studioMindMap;
                    if (target) window.renderMermaidDiagram(target, art.content);
                });
            }
        },

        async deleteArtifact(artId) {
            try {
                const res = await fetch(`/courses/${this.courseId}/artifacts/${artId}`, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrf() },
                });
                if (res.ok) {
                    this.studioArtifacts = this.studioArtifacts.filter((a) => a.id !== artId);
                    if (this.activeArtifact && this.activeArtifact.id === artId) {
                        this.activeArtifact = null;
                        this.studioView = 'grid';
                    }
                    this.showToast('Removed from Studio');
                }
            } catch { /* silent */ }
        },

        /* START: studioToolLabel / openStudioTool - Full-height NotebookLM Studio reader UX */
        studioToolLabel(key) {
            const labels = {
                audio_overview: 'Audio Overview',
                books_videos: 'Books & Videos',
                briefing_doc: 'Briefing Doc',
                faq: 'Exam FAQs',
                timeline: '7-Day Study Plan',
                mind_map: 'Mind Map',
                study_guide: 'Study Guide',
                quiz: 'Quiz / PYQ',
                flashcards: 'Flashcards',
                notes: 'Personal Notes',
            };
            return labels[key] || 'Studio Output';
        },

        hasSavedOutput(key) {
            return Boolean(this.studioOutputs && this.studioOutputs[key]);
        },

        openStaticTool(toolKey) {
            this.activeTool = toolKey;
            this.studioView = 'detail';
            this.mobilePane = 'studio';
        },
        /* END: studioToolLabel / openStudioTool */

        /* START: generateTool - Opens full-height Studio reader and generates (or shows cached) output */
        async generateTool(toolKey, force = false) {
            this.activeTool = toolKey;
            this.studioView = 'detail';
            this.mobilePane = 'studio';
            localStorage.setItem(`mudgal_studio_active_${this.courseId}`, toolKey);

            if (!force && this.studioOutputs[toolKey]) {
                if (toolKey === 'mind_map' && window.renderMermaidDiagram) {
                    this.$nextTick(() => {
                        const target = this.$refs.studioMindMap;
                        if (target) window.renderMermaidDiagram(target, this.studioOutputs[toolKey]);
                    });
                }
                return;
            }

            this.studioLoading = true;
            this.stopAudio();

            try {
                const res = await fetch(`/courses/${this.courseId}/studio/${toolKey}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrf(),
                    },
                    body: JSON.stringify({ source_ids: this.activeSourceIds }),
                });
                const data = await res.json();
                this.studioOutputs[toolKey] = data.content || 'No content generated.';
                if (data.artifact) {
                    this.studioArtifacts.unshift(data.artifact);
                    this.activeArtifact = data.artifact;
                }

                if (toolKey === 'mind_map' && window.renderMermaidDiagram) {
                    this.$nextTick(() => {
                        const target = this.$refs.studioMindMap;
                        if (target) window.renderMermaidDiagram(target, this.studioOutputs[toolKey]);
                    });
                }
            } catch {
                this.studioOutputs[toolKey] = 'Could not generate Studio output right now.';
            } finally {
                this.studioLoading = false;
            }
        },
        /* END: generateTool */

        /* START: Audio Overview SpeechSynthesis Playback */
        playAudio() {
            const text = this.studioOutputs.audio_overview;
            if (!text || !('speechSynthesis' in window)) return;
            window.speechSynthesis.cancel();
            const utter = new SpeechSynthesisUtterance(text);
            utter.rate = 1.0;
            utter.onend = () => { this.isSpeaking = false; };
            utter.onerror = () => { this.isSpeaking = false; };
            this.isSpeaking = true;
            window.speechSynthesis.speak(utter);
        },

        stopAudio() {
            if ('speechSynthesis' in window) window.speechSynthesis.cancel();
            this.isSpeaking = false;
        },
        /* END: Audio Overview SpeechSynthesis Playback */

        /* START: generateNotebookQuiz & submitNotebookQuiz - Live MCQ practice wired to existing quiz endpoints */
        async loadNotebookQuiz(topicId) {
            if (!topicId || this.quizLoading) return;
            this.quizLoading = true;
            this.quizFeedback = '';
            this.quizQuestion = null;

            try {
                const res = await fetch(`/courses/${this.courseId}/topics/${topicId}/quiz`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrf() },
                });
                const data = await res.json();
                if (!res.ok) {
                    this.quizFeedback = data.message || 'Unable to generate quiz question right now.';
                    return;
                }
                this.quizQuestion = data.question || data;
                this.quizAttemptId = data.attempt_id || data.id || null;
            } catch {
                this.quizFeedback = 'Network error while generating question.';
            } finally {
                this.quizLoading = false;
            }
        },

        async submitNotebookQuiz(topicId, optionText) {
            if (!topicId || !this.quizQuestion) return;
            try {
                const res = await fetch(`/courses/${this.courseId}/topics/${topicId}/quiz/submit`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrf() },
                    body: JSON.stringify({
                        attempt_id: this.quizAttemptId,
                        user_answer: optionText,
                        question_data: this.quizQuestion,
                    }),
                });
                const data = await res.json();
                if (res.ok) {
                    this.quizFeedback = data.is_correct
                        ? `Correct! ${data.explanation || ''}`
                        : `Not quite. ${data.ai_remediation || data.explanation || ''}`;
                } else {
                    this.quizFeedback = data.message || 'Could not evaluate answer.';
                }
            } catch {
                this.quizFeedback = 'Network error while checking answer.';
            }
        },
        /* END: generateNotebookQuiz & submitNotebookQuiz */

        saveNotes() {
            localStorage.setItem(`mudgal_notes_${this.courseId}`, this.notesText);
            this.notesSaved = true;
            window.setTimeout(() => { this.notesSaved = false; }, 1600);
        },
    }));
    /* END: notebookSources */

    /* START: notebookAppPrefs - Quick language toggle in app-notebook top bar */
    window.Alpine.data('notebookAppPrefs', (initialLang) => ({
        language: initialLang || 'Hinglish',
        async updateLanguage(event) {
            const nextLang = event.target.value;
            this.language = nextLang;
            try {
                await fetch('/profile/learning-preferences', {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                    },
                    body: JSON.stringify({ preferred_language: nextLang }),
                });
            } catch { /* silent */ }
        },
    }));
    /* END: notebookAppPrefs */
});
/* END: notebook-studio.js */
