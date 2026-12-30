/* START: Visual Studio Module - Manages safe Markdown parsing, Chart.js analytics, and legacy workspace controller (Mermaid initialized in visual-engine.js) */

import mermaid from 'mermaid';
import Chart from 'chart.js/auto';

/* START: escapeHtml - Prevents XSS when rendering AI-generated Markdown into HTML */
function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}
/* END: escapeHtml */

/* START: renderMarkdownToHtml - Lightweight, safe Markdown formatter for cached AI lessons */
export function renderMarkdownToHtml(markdown) {
    if (!markdown) {
        return '<p>No lesson content available yet. Click Refresh Lesson to generate it.</p>';
    }

    const lines = escapeHtml(markdown).replace(/\r\n/g, '\n').split('\n');
    const html = [];
    let inCode = false;
    let inList = false;

    const closeList = () => {
        if (inList) {
            html.push('</ul>');
            inList = false;
        }
    };

    const inlineFormat = (text) =>
        text
            .replace(/`([^`]+)`/g, '<code>$1</code>')
            .replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>')
            .replace(/\*([^*]+)\*/g, '<em>$1</em>');

    for (const rawLine of lines) {
        const line = rawLine.trim();

        if (line.startsWith('```')) {
            closeList();
            if (!inCode) {
                html.push('<pre><code>');
                inCode = true;
            } else {
                html.push('</code></pre>');
                inCode = false;
            }
            continue;
        }

        if (inCode) {
            html.push(`${rawLine}\n`);
            continue;
        }

        if (line === '') {
            closeList();
            continue;
        }

        if (line.startsWith('### ')) {
            closeList();
            html.push(`<h3>${inlineFormat(line.slice(4))}</h3>`);
        } else if (line.startsWith('## ')) {
            closeList();
            html.push(`<h2>${inlineFormat(line.slice(3))}</h2>`);
        } else if (line.startsWith('# ')) {
            closeList();
            html.push(`<h1>${inlineFormat(line.slice(2))}</h1>`);
        } else if (/^[-*]\s+/.test(line)) {
            if (!inList) {
                html.push('<ul>');
                inList = true;
            }
            html.push(`<li>${inlineFormat(line.replace(/^[-*]\s+/, ''))}</li>`);
        } else if (/^\d+\.\s+/.test(line)) {
            if (!inList) {
                html.push('<ul>');
                inList = true;
            }
            html.push(`<li>${inlineFormat(line.replace(/^\d+\.\s+/, ''))}</li>`);
        } else {
            closeList();
            html.push(`<p>${inlineFormat(line)}</p>`);
        }
    }

    closeList();
    if (inCode) {
        html.push('</code></pre>');
    }

    return html.join('');
}
/* END: renderMarkdownToHtml */

/* START: renderMermaidInto - Renders Mermaid code safely into a target container */
export async function renderMermaidInto(container, code) {
    if (!container) {
        return;
    }

    const source = String(code ?? '').trim();
    if (!source) {
        container.innerHTML = '<p class="text-sm text-[#65717C]">No visual diagram generated for this topic yet.</p>';
        return;
    }

    const renderId = `prof-mermaid-${Date.now()}-${Math.floor(Math.random() * 1000)}`;

    try {
        const { svg } = await mermaid.render(renderId, source);
        container.innerHTML = svg;
    } catch (error) {
        container.innerHTML = `<div class="p-3 text-sm rounded border border-[#C86D3B] bg-[#F6E5DA] text-[#8E441F]">
            <p class="font-semibold mb-1">Diagram preview could not be rendered automatically.</p>
            <pre class="text-xs overflow-x-auto">${escapeHtml(source)}</pre>
        </div>`;
    }
}
/* END: renderMermaidInto */

/* START: initPatternChart - Builds a Chart.js horizontal bar chart for exam unit weightage */
let weightageChartInstance = null;

export function initPatternChart(canvas, weightageItems) {
    if (!canvas || !Array.isArray(weightageItems) || weightageItems.length === 0) {
        return;
    }

    if (weightageChartInstance) {
        weightageChartInstance.destroy();
    }

    const labels = weightageItems.map((item) => item.unit || 'Unit');
    const values = weightageItems.map((item) => Number(item.percentage) || 0);

    weightageChartInstance = new Chart(canvas, {
        type: 'bar',
        data: {
            labels,
            datasets: [
                {
                    label: 'Estimated Weightage (%)',
                    data: values,
                    backgroundColor: '#1B6B5A',
                    borderRadius: 6,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: 'y',
            plugins: {
                legend: { display: false },
            },
            scales: {
                x: {
                    beginAtZero: true,
                    max: 100,
                    grid: { color: '#D9D3C7' },
                    ticks: { color: '#48535E' },
                },
                y: {
                    grid: { display: false },
                    ticks: { color: '#1E242B' },
                },
            },
        },
    });
}
/* END: initPatternChart */

/* START: initDashboardMasteryChart - Builds a doughnut chart of mastered vs remaining topics on the dashboard */
export function initDashboardMasteryChart(canvas, mastered, total) {
    if (!canvas) {
        return;
    }

    const remaining = Math.max(0, Number(total) - Number(mastered));

    new Chart(canvas, {
        type: 'doughnut',
        data: {
            labels: ['Mastered', 'Remaining'],
            datasets: [
                {
                    data: total > 0 ? [mastered, remaining] : [0, 1],
                    backgroundColor: ['#1B6B5A', '#DFD9CE'],
                    borderWidth: 0,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '72%',
            plugins: {
                legend: { display: false },
            },
        },
    });
}
/* END: initDashboardMasteryChart */

/* START: Register Alpine.js professorWorkspace component */
document.addEventListener('alpine:init', () => {
    window.Alpine.data('professorWorkspace', (config) => ({
        courseId: config.courseId,
        csrfToken: config.csrfToken,
        preferredLanguage: config.preferredLanguage,
        learningStyle: config.learningStyle,
        masteryPercent: config.masteryPercent ?? 0,
        masteredCount: config.masteredCount ?? 0,
        totalTopics: config.totalTopics ?? 0,
        weightageBreakdown: config.weightageBreakdown ?? [],
        routes: config.routes,

        drawerOpen: false,
        activeTab: 'lesson',
        loadingTopic: false,
        regenerating: false,
        savingPrefs: false,
        statusNotice: '',
        errorNotice: '',

        topic: null,
        topicStatuses: config.topicStatuses ?? {},
        renderedLessonHtml: '',

        /* START: init - Auto-load the initial active topic and initialize pattern chart */
        async init() {
            if (config.initialTopicId) {
                await this.selectTopic(config.initialTopicId);
            }
            this.$watch('activeTab', async (tab) => {
                if (tab === 'diagram' && this.topic) {
                    await this.$nextTick();
                    await renderMermaidInto(this.$refs.mermaidCanvas, this.topic.mermaid_diagram);
                }
                if (tab === 'pattern') {
                    await this.$nextTick();
                    initPatternChart(this.$refs.patternChart, this.weightageBreakdown);
                }
            });
        },
        /* END: init */

        /* START: selectTopic - Fetch cached or newly generated lesson + Mermaid diagram for a topic */
        async selectTopic(topicId) {
            this.drawerOpen = false;
            this.loadingTopic = true;
            this.errorNotice = '';
            this.statusNotice = '';

            try {
                const url = this.routes.topicLoad.replace('__TOPIC__', topicId);
                const response = await fetch(url, {
                    headers: { Accept: 'application/json' },
                });
                const payload = await response.json();

                if (!response.ok) {
                    throw new Error(payload.message || 'Unable to load topic lesson.');
                }

                this.applyTopicPayload(payload);
                this.$dispatch('prof-topic-changed', { topicId: payload.id, topicTitle: payload.topic_title });

                if (this.activeTab === 'diagram') {
                    await this.$nextTick();
                    await renderMermaidInto(this.$refs.mermaidCanvas, payload.mermaid_diagram);
                }
            } catch (error) {
                this.errorNotice = error.message;
            } finally {
                this.loadingTopic = false;
            }
        },
        /* END: selectTopic */

        /* START: regenerateLesson - Force Gemini to rewrite the active lesson using current Language/Style */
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
                    throw new Error(payload.message || 'Could not regenerate lesson.');
                }

                this.applyTopicPayload(payload);
                this.statusNotice = `Lesson refreshed in ${this.preferredLanguage} (${this.learningStyle.replaceAll('_', ' ')}).`;

                if (this.activeTab === 'diagram') {
                    await this.$nextTick();
                    await renderMermaidInto(this.$refs.mermaidCanvas, payload.mermaid_diagram);
                }
            } catch (error) {
                this.errorNotice = error.message;
            } finally {
                this.regenerating = false;
            }
        },
        /* END: regenerateLesson */

        /* START: updateTopicStatus - Persist pending/in_progress/mastered status and sync top-bar mastery meter */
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
                    throw new Error(payload.message || 'Unable to update topic status.');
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

        /* START: saveQuickPreferences - Update Language or Learning Style from the workspace top bar */
        async saveQuickPreferences() {
            this.savingPrefs = true;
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
                    throw new Error(payload.message || 'Could not save preferences.');
                }

                this.statusNotice = 'Preferences saved. Refresh lesson to apply to cached notes.';
            } catch (error) {
                this.errorNotice = error.message;
            } finally {
                this.savingPrefs = false;
            }
        },
        /* END: saveQuickPreferences */

        /* START: applyTopicPayload - Sync returned JSON fields into reactive Alpine state */
        applyTopicPayload(payload) {
            this.topic = payload;
            this.topicStatuses[payload.id] = payload.status;
            this.masteryPercent = payload.mastery_percent;
            this.masteredCount = payload.mastered_count;
            this.totalTopics = payload.total_topics;
            this.renderedLessonHtml = renderMarkdownToHtml(payload.lesson_content);
        },
        /* END: applyTopicPayload */

        /* START: switchCourse - Navigate smoothly via top-bar course switcher select */
        switchCourse(url) {
            if (url) {
                window.location.href = url;
            }
        },
        /* END: switchCourse */
    }));

    /* START: Dashboard Chart Auto-Init */
    window.Alpine.data('dashboardAnalytics', (mastered, total) => ({
        init() {
            this.$nextTick(() => {
                initDashboardMasteryChart(this.$refs.masteryChart, mastered, total);
            });
        },
    }));
    /* END: Dashboard Chart Auto-Init */
});
/* END: Register Alpine.js professorWorkspace component */
/* END: Visual Studio Module */
