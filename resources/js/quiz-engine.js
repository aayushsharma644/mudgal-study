/* START: Quiz Engine Module - Powers adaptive MCQ generation, grading, and AI remediation inside the Study Workspace */

import { renderSafeMarkdown as renderMarkdownToHtml } from './visual-engine';

document.addEventListener('alpine:init', () => {
    window.Alpine.data('quizEngine', (config) => ({
        csrfToken: config.csrfToken,
        generateRouteTemplate: config.generateRouteTemplate,
        submitRouteTemplate: config.submitRouteTemplate,

        topicId: config.initialTopicId ?? null,
        topicTitle: '',
        difficulty: 'adaptive',

        loadingQuestion: false,
        submitting: false,
        errorMessage: '',

        attemptId: null,
        question: '',
        options: {},
        selectedOption: '',
        result: null,
        remediationHtml: '',

        /* START: handleTopicChange - Reset quiz canvas when learner selects another syllabus topic */
        handleTopicChange(event) {
            this.topicId = event.detail.topicId;
            this.topicTitle = event.detail.topicTitle || '';
            this.attemptId = null;
            this.question = '';
            this.options = {};
            this.selectedOption = '';
            this.result = null;
            this.remediationHtml = '';
            this.errorMessage = '';
        },
        /* END: handleTopicChange */

        /* START: generateQuestion - Request a new MCQ from Gemini tailored to the active topic and learner profile */
        async generateQuestion() {
            if (!this.topicId || this.loadingQuestion) {
                return;
            }

            this.loadingQuestion = true;
            this.errorMessage = '';
            this.result = null;
            this.remediationHtml = '';
            this.selectedOption = '';

            try {
                const url = this.generateRouteTemplate.replace('__TOPIC__', this.topicId);
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken,
                    },
                    body: JSON.stringify({ difficulty: this.difficulty }),
                });
                const payload = await response.json();

                if (!response.ok) {
                    throw new Error(payload.message || 'Unable to generate quiz question.');
                }

                this.attemptId = payload.attempt_id;
                this.question = payload.question;
                this.options = payload.options || {};
            } catch (error) {
                this.errorMessage = error.message;
            } finally {
                this.loadingQuestion = false;
            }
        },
        /* END: generateQuestion */

        /* START: submitAnswer - Grade the selected option and show personalized AI remediation */
        async submitAnswer() {
            if (!this.attemptId || !this.selectedOption || this.submitting) {
                return;
            }

            this.submitting = true;
            this.errorMessage = '';

            try {
                const url = this.submitRouteTemplate.replace('__TOPIC__', this.topicId);
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken,
                    },
                    body: JSON.stringify({
                        attempt_id: this.attemptId,
                        user_answer: this.selectedOption,
                    }),
                });
                const payload = await response.json();

                if (!response.ok) {
                    throw new Error(payload.message || 'Unable to evaluate answer.');
                }

                this.result = payload;
                this.remediationHtml = renderMarkdownToHtml(payload.ai_remediation);
            } catch (error) {
                this.errorMessage = error.message;
            } finally {
                this.submitting = false;
            }
        },
        /* END: submitAnswer */

        /* START: optionClasses - Compute accessible visual state for each MCQ choice button */
        optionClasses(key) {
            if (!this.result) {
                return this.selectedOption === key ? 'is-selected' : '';
            }
            if (key === this.result.correct_answer) {
                return 'is-correct';
            }
            if (key === this.result.user_answer && !this.result.is_correct) {
                return 'is-incorrect';
            }
            return '';
        },
        /* END: optionClasses */
    }));
});
/* END: Quiz Engine Module */
