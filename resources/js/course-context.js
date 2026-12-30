/* START: course-context.js - Alpine controller for Course & Exam Context modal (save, PDF/TXT upload, switch, delete) */

document.addEventListener('alpine:init', () => {
    /* START: courseContextPanel - Manages active Exam/Subject selector and setup modal */
    window.Alpine.data('courseContextPanel', (config) => ({
        csrfToken: config.csrfToken,
        routes: config.routes,

        open: false,
        loading: false,
        saving: false,
        statusMessage: '',
        errorMessage: '',

        contexts: [],
        active: null,

        examName: '',
        subjectName: '',
        syllabusText: '',
        pyqText: '',
        syllabusFile: null,
        pyqFile: null,

        /* START: init - Load saved contexts for authenticated user */
        async init() {
            await this.fetchContexts();
        },
        /* END: init */

        /* START: fetchContexts - GET /contexts */
        async fetchContexts() {
            this.loading = true;
            try {
                const res = await fetch(this.routes.index, {
                    headers: { Accept: 'application/json' },
                });
                if (!res.ok) {
                    return;
                }
                const data = await res.json();
                this.contexts = data.contexts || [];
                this.active = data.active || null;
            } finally {
                this.loading = false;
            }
        },
        /* END: fetchContexts */

        /* START: openModal - Open panel and clear old alerts */
        openModal() {
            this.statusMessage = '';
            this.errorMessage = '';
            this.open = true;
        },
        /* END: openModal */

        /* START: saveContext - Submit FormData (supports text + PDF/TXT uploads) to POST /contexts */
        async saveContext() {
            if (this.saving) {
                return;
            }

            this.saving = true;
            this.statusMessage = '';
            this.errorMessage = '';

            const formData = new FormData();
            formData.append('exam_name', this.examName);
            formData.append('subject_name', this.subjectName);
            formData.append('syllabus_text', this.syllabusText);
            formData.append('pyq_text', this.pyqText);

            if (this.syllabusFile) {
                formData.append('syllabus_file', this.syllabusFile);
            }
            if (this.pyqFile) {
                formData.append('pyq_file', this.pyqFile);
            }

            try {
                const res = await fetch(this.routes.store, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken,
                    },
                    body: formData,
                });
                const payload = await res.json();

                if (!res.ok) {
                    throw new Error(payload.message || 'Could not save context.');
                }

                this.statusMessage = payload.message || 'Context saved and activated.';
                this.examName = '';
                this.subjectName = '';
                this.syllabusText = '';
                this.pyqText = '';
                this.syllabusFile = null;
                this.pyqFile = null;
                await this.fetchContexts();
                this.$dispatch('mudgal-context-changed', { context: payload.context });
            } catch (err) {
                this.errorMessage = err.message;
            } finally {
                this.saving = false;
            }
        },
        /* END: saveContext */

        /* START: activateContext - PATCH /contexts/{id}/activate */
        async activateContext(id) {
            this.errorMessage = '';
            const url = this.routes.activate.replace('__ID__', id);

            try {
                const res = await fetch(url, {
                    method: 'PATCH',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken,
                    },
                });
                const payload = await res.json();
                if (!res.ok) {
                    throw new Error(payload.message || 'Unable to activate context.');
                }
                this.statusMessage = payload.message;
                await this.fetchContexts();
                this.$dispatch('mudgal-context-changed', { context: payload.context });
            } catch (err) {
                this.errorMessage = err.message;
            }
        },
        /* END: activateContext */

        /* START: deleteContext - DELETE /contexts/{id} */
        async deleteContext(id) {
            const url = this.routes.destroy.replace('__ID__', id);

            try {
                const res = await fetch(url, {
                    method: 'DELETE',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken,
                    },
                });
                if (!res.ok) {
                    throw new Error('Unable to remove context.');
                }
                await this.fetchContexts();
            } catch (err) {
                this.errorMessage = err.message;
            }
        },
        /* END: deleteContext */

        /* START: activeLabel - Display label for header trigger pill */
        get activeLabel() {
            if (!this.active) {
                return 'Set Exam Context';
            }
            return `${this.active.exam_name} · ${this.active.subject_name}`;
        },
        /* END: activeLabel */
    }));
    /* END: courseContextPanel */
});
/* END: course-context.js */
