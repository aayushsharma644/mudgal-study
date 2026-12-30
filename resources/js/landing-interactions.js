/* START: landing-interactions.js - Powers Option 2+3 Hybrid Homepage (Interactive Try-Before-Signup AI Sandbox: Mermaid Map + Hinglish/English Notes + Instant Quiz) */

import { renderMermaidDiagram } from './visual-engine';

document.addEventListener('alpine:init', () => {
    window.Alpine.data('edtechLanding', () => ({
        activeSample: 0,
        previewLang: 'hinglish',
        previewTab: 'diagram', // 'diagram' | 'lesson' | 'quiz'
        selectedOption: null,

        samples: [
            {
                key: 'gate-os',
                label: 'GATE OS',
                title: 'Deadlocks & Banker’s Algorithm',
                citation: '[S1] GATE OS Syllabus · [S2] PYQ 2019–2025',
                hinglish: 'Deadlock tab banta hai jab 4 Coffman conditions ek saath true hon: Mutual Exclusion, Hold & Wait, No Preemption, aur Circular Wait. Circular Wait tod do (resource ordering se), to deadlock zero!',
                english: 'A deadlock occurs only when all four Coffman conditions hold simultaneously: Mutual Exclusion, Hold & Wait, No Preemption, and Circular Wait. Breaking Circular Wait via resource ordering prevents deadlock.',
                hookHinglish: 'Memory Hook: Safe State = zero deadlock guarantee. Unsafe State = sirf risk, guaranteed deadlock nahi.',
                hookEnglish: 'Memory Hook: Safe State guarantees no deadlock. Unsafe State only indicates risk, not guaranteed deadlock.',
                mermaid: "graph LR\n    A[\"Resource Request\"] --> B{\"4 Coffman Conditions?\"}\n    B -->|Yes| C[\"Deadlock State\"]\n    B -->|No| D[\"Safe Execution\"]\n    C --> E[\"Break Circular Wait\"]",
                quiz: {
                    question: 'Which of the following is NOT one of the four Coffman conditions for deadlock?',
                    options: ['Mutual Exclusion', 'Hold and Wait', 'Preemption Allowed', 'Circular Wait'],
                    correct: 2,
                    explain: 'Deadlock requires "No Preemption". Allowing preemption breaks deadlock immediately.',
                },
            },
            {
                key: 'upsc-polity',
                label: 'UPSC Polity',
                title: 'Fundamental Rights (Art. 12–35)',
                citation: '[S1] Polity Syllabus · [S2] Prelims PYQ Map',
                hinglish: 'Article 32 (Constitutional Remedies) ko Dr. Ambedkar ne "Heart and Soul of the Constitution" kaha tha. Iske under Supreme Court 5 Writs issue kar sakta hai: Habeas Corpus, Mandamus, Prohibition, Certiorari, aur Quo Warranto.',
                english: 'Article 32 guarantees the right to move the Supreme Court for enforcement of Fundamental Rights through five writs: Habeas Corpus, Mandamus, Prohibition, Certiorari, and Quo Warranto.',
                hookHinglish: 'Exam Tip: Article 32 sirf Fundamental Rights ke liye hai, par High Court (Article 226) legal rights ke liye bhi writ nikaal sakta hai.',
                hookEnglish: 'Exam Tip: Article 32 covers Fundamental Rights only; High Courts under Article 226 have wider writ jurisdiction.',
                mermaid: "graph LR\n    A[\"Right Violated\"] --> B[\"Supreme Court (Art. 32)\"]\n    A --> C[\"High Court (Art. 226)\"]\n    B --> D[\"5 Writs\"]\n    C --> D",
                quiz: {
                    question: 'Which writ is issued to release a person who has been illegally detained?',
                    options: ['Mandamus', 'Habeas Corpus', 'Quo Warranto', 'Certiorari'],
                    correct: 1,
                    explain: 'Habeas Corpus literally means "to have the body" and protects against illegal detention.',
                },
            },
            {
                key: 'rrb-quant',
                label: 'RRB Quant',
                title: 'Time, Speed & Distance Shortcuts',
                citation: '[S1] RRB JE CBT-1 Syllabus · [S2] Speed Drills',
                hinglish: 'Jab do trains opposite direction mein chalti hain to relative speed = S1 + S2. Same direction mein ho to relative speed = |S1 - S2|. km/h se m/s mein badalne ke liye 5/18 se multiply karo.',
                english: 'For two trains moving in opposite directions, relative speed is S1 + S2; in the same direction it is |S1 - S2|. Multiply km/h by 5/18 to convert to m/s.',
                hookHinglish: 'Shortcut: Equal distance par average speed = 2xy / (x + y), simple average (x+y)/2 mat lagana!',
                hookEnglish: 'Shortcut: Average speed for equal distances is 2xy / (x + y), not (x + y) / 2.',
                mermaid: "graph LR\n    A[\"Two Trains\"] --> B{\"Direction?\"}\n    B -->|Opposite| C[\"Speed = S1 + S2\"]\n    B -->|Same| D[\"Speed = |S1 - S2|\"]\n    C --> E[\"Time = Length / Speed\"]\n    D --> E",
                quiz: {
                    question: 'To convert a speed of 72 km/h into m/s, what value do you get?',
                    options: ['15 m/s', '18 m/s', '20 m/s', '24 m/s'],
                    correct: 2,
                    explain: '72 × (5 / 18) = 4 × 5 = 20 m/s.',
                },
            },
            {
                key: 'python-dsa',
                label: 'Python DSA',
                title: 'BFS vs DFS Graph Traversal',
                citation: '[S1] DSA Roadmap · [S2] Interview Patterns',
                hinglish: 'BFS (Breadth-First Search) Queue use karta hai aur unweighted graph mein shortest path deta hai. DFS (Depth-First Search) Stack/Recursion use karta hai — cycle detection aur backtracking ke liye best hai.',
                english: 'BFS uses a Queue and guarantees the shortest path in unweighted graphs. DFS uses a Stack or recursion and excels at cycle detection, topological sorting, and backtracking.',
                hookHinglish: 'Big-O Hook: Dono ki time complexity O(V + E) hai jab adjacency list use karo.',
                hookEnglish: 'Big-O Hook: Both run in O(V + E) time using an adjacency list representation.',
                mermaid: "graph LR\n    A[\"Graph Traversal\"] --> B[\"BFS (Queue)\"]\n    A --> C[\"DFS (Stack)\"]\n    B --> D[\"Shortest Path\"]\n    C --> E[\"Cycle Detection\"]",
                quiz: {
                    question: 'Which data structure is primarily used to implement Breadth-First Search (BFS)?',
                    options: ['Stack', 'Queue', 'Min Heap', 'Binary Search Tree'],
                    correct: 1,
                    explain: 'BFS explores level by level using a FIFO Queue.',
                },
            },
        ],

        get current() {
            return this.samples[this.activeSample] || this.samples[0];
        },

        async init() {
            await this.renderCurrentDiagram();
            window.setTimeout(() => {
                if (this.$refs.sandboxDiagram && !this.$refs.sandboxDiagram.querySelector('svg')) {
                    this.renderCurrentDiagram();
                }
            }, 250);
            let resizeTimer = null;
            this._lastIsMobile = window.innerWidth < 640;
            window.addEventListener('resize', () => {
                const isMobile = window.innerWidth < 640;
                if (isMobile === this._lastIsMobile) return;
                this._lastIsMobile = isMobile;
                window.clearTimeout(resizeTimer);
                resizeTimer = window.setTimeout(() => this.renderCurrentDiagram(), 180);
            });
        },

        async selectSample(index) {
            this.activeSample = index;
            this.selectedOption = null;
            if (this.previewTab === 'diagram') {
                await this.renderCurrentDiagram();
            }
        },

        async setTab(tab) {
            this.previewTab = tab;
            if (tab === 'diagram') {
                await this.renderCurrentDiagram();
            }
        },

        async renderCurrentDiagram() {
            await this.$nextTick();
            if (this.$refs.sandboxDiagram && this.previewTab === 'diagram') {
                const isMobile = window.innerWidth < 640;
                const diagramSource = isMobile
                    ? this.current.mermaid.replace(/^graph LR\b/, 'graph TD')
                    : this.current.mermaid;
                await renderMermaidDiagram(this.$refs.sandboxDiagram, diagramSource);
            }
        },

        pickQuizOption(idx) {
            this.selectedOption = idx;
        },
    }));
});
/* END: landing-interactions.js */
