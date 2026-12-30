/* START: visual-engine.js - Safe Markdown (marked + DOMPurify), Mermaid diagram renderer with fallback/zoom, Chart.js weightage visualizations, and offline lesson caching */

import { marked } from 'marked';
import DOMPurify from 'dompurify';
import mermaid from 'mermaid';
import Chart from 'chart.js/auto';

const LESSON_CACHE_PREFIX = 'ai_prof_lesson_v1_';
let activeWeightageChart = null;

/* START: Configure Marked & Mermaid Defaults */
marked.setOptions({
    gfm: true,
    breaks: true,
});

mermaid.initialize({
    startOnLoad: false,
    securityLevel: 'strict',
    theme: 'base',
    themeVariables: {
        background: '#F8FAFC',
        primaryColor: '#EFF6FF',
        primaryTextColor: '#0F172A',
        primaryBorderColor: '#1D4ED8',
        secondaryColor: '#FFFBEB',
        tertiaryColor: '#F1F5F9',
        lineColor: '#475569',
        fontFamily: 'Inter, Plus Jakarta Sans, system-ui, sans-serif',
    },
});
/* END: Configure Marked & Mermaid Defaults */

/* START: renderSafeMarkdown - Parses Markdown via marked and strips unsafe HTML via DOMPurify */
export function renderSafeMarkdown(markdown) {
    const raw = String(markdown ?? '').trim();

    if (!raw) {
        return '<p>No lesson content available yet. Click <strong>Refresh Lesson</strong> to generate one.</p>';
    }

    const parsed = marked.parse(raw);

    return DOMPurify.sanitize(parsed, {
        USE_PROFILES: { html: true },
        FORBID_TAGS: ['script', 'style', 'iframe', 'object', 'embed'],
        FORBID_ATTR: ['onerror', 'onload', 'onclick', 'onmouseover'],
    });
}
/* END: renderSafeMarkdown */

/* START: renderMermaidDiagram - Renders graph TD / mindmap SVG with graceful try/catch fallback */
export async function renderMermaidDiagram(container, diagramCode) {
    if (!container) {
        return { ok: false, reason: 'missing-container' };
    }

    const source = String(diagramCode ?? '').trim();

    if (!source) {
        container.innerHTML = '<p class="text-sm text-[#606B76]">No concept map generated for this topic yet.</p>';
        return { ok: false, reason: 'empty' };
    }

    const renderId = `studio-mermaid-${Date.now()}-${Math.floor(Math.random() * 10000)}`;

    try {
        const { svg } = await mermaid.render(renderId, source);
        container.innerHTML = DOMPurify.sanitize(svg, {
            USE_PROFILES: { svg: true, svgFilters: true },
        });
        return { ok: true };
    } catch (error) {
        const safeText = DOMPurify.sanitize(source, { ALLOWED_TAGS: [] });
        container.innerHTML = `
            <div class="p-4 rounded-xl border border-[#C85A32]/40 bg-[#F5E1D8] text-[#8C391B] text-sm max-w-2xl">
                <p class="font-semibold mb-1">Visual diagram fallback (syntax could not be parsed cleanly)</p>
                <p class="text-xs mb-2 opacity-90">Click <strong>Refresh Lesson</strong> to ask Gemini for a fresh Mermaid diagram.</p>
                <pre class="studio-mono text-xs p-3 rounded-lg bg-[#1C2229] text-[#F6F4EF] overflow-x-auto">${safeText}</pre>
            </div>
        `;
    return { ok: false, reason: error.message };
    }
}
window.renderMermaidDiagram = renderMermaidDiagram;
/* END: renderMermaidDiagram */

/* START: renderWeightageChart - Renders a Chart.js doughnut or bar chart showing exam unit weightage */
export function renderWeightageChart(canvas, weightageItems, chartType = 'doughnut') {
    if (!canvas || !Array.isArray(weightageItems) || weightageItems.length === 0) {
        return null;
    }

    if (activeWeightageChart) {
        activeWeightageChart.destroy();
        activeWeightageChart = null;
    }

    const palette = [
        '#176B58',
        '#C85A32',
        '#C98E23',
        '#4D6A61',
        '#2A8470',
        '#B56C47',
        '#8E7A45',
    ];

    const labels = weightageItems.map((item) => item.unit || 'Unit');
    const values = weightageItems.map((item) => Number(item.percentage) || 0);
    const colors = labels.map((_, index) => palette[index % palette.length]);

    const isBar = chartType === 'bar';

    activeWeightageChart = new Chart(canvas, {
        type: isBar ? 'bar' : 'doughnut',
        data: {
            labels,
            datasets: [
                {
                    label: 'Unit Weightage (%)',
                    data: values,
                    backgroundColor: colors,
                    borderColor: '#FAF8F3',
                    borderWidth: isBar ? 0 : 2,
                    borderRadius: isBar ? 6 : 0,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: isBar ? 'y' : 'x',
            cutout: isBar ? undefined : '62%',
            plugins: {
                legend: {
                    display: !isBar,
                    position: 'bottom',
                    labels: {
                        color: '#1C2229',
                        font: { family: 'Inter, system-ui, sans-serif', size: 12 },
                    },
                },
            },
            scales: isBar
                ? {
                      x: {
                          beginAtZero: true,
                          max: 100,
                          grid: { color: '#D6D0C3' },
                          ticks: { color: '#434E59' },
                      },
                      y: {
                          grid: { display: false },
                          ticks: { color: '#1C2229' },
                      },
                  }
                : undefined,
        },
    });

    return activeWeightageChart;
}
/* END: renderWeightageChart */

/* START: Offline Lesson Caching Helpers (localStorage) */
export function cacheLessonOffline(courseId, topicPayload) {
    if (!topicPayload || !topicPayload.id) {
        return false;
    }

    try {
        const key = `${LESSON_CACHE_PREFIX}${courseId}_${topicPayload.id}`;
        const record = {
            ...topicPayload,
            cached_at: new Date().toISOString(),
        };
        window.localStorage.setItem(key, JSON.stringify(record));
        return true;
    } catch {
        return false;
    }
}

export function getCachedLessonOffline(courseId, topicId) {
    try {
        const key = `${LESSON_CACHE_PREFIX}${courseId}_${topicId}`;
        const raw = window.localStorage.getItem(key);
        return raw ? JSON.parse(raw) : null;
    } catch {
        return null;
    }
}
/* END: Offline Lesson Caching Helpers */
/* END: visual-engine.js */
