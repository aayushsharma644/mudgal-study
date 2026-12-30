/* START: onboarding-flow.js - Interactive 3-tap onboarding with School Boards, College Universities, Competitive Exams, Skills, and live auto-context */

document.addEventListener('alpine:init', () => {
    /* START: onboardingFlow - Manages all 4 missions, required cascading fields, and live preview spark */
    window.Alpine.data('onboardingFlow', (initial) => ({
        step: 1,
        mission: initial.mission || 'competitive_exam',
        goalTitle: initial.goalTitle || '',
        syllabusNote: '',
        pyqNote: '',
        showOptionalDocs: false,

        /* College Exams */
        university: '',
        customUniversity: '',
        degree: '',
        customDegree: '',
        branch: '',
        customBranch: '',
        semester: '',

        /* Competitive Exams */
        examCategory: '',
        examPaper: '',

        /* Skill Mastery */
        skillDomain: '',
        skillFocus: '',

        /* Step 3: Study Vibe */
        language: initial.language || 'Hinglish',
        style: initial.style || 'visual_diagrams',
        level: initial.level || 'beginner',
        dailyMinutes: Number(initial.dailyMinutes || 30),

        /* START: Catalog Maps */
        universities: ['AKTU', 'VTU', 'GTU', 'Anna Univ', 'Mumbai Univ', 'RGPV', 'DU', 'Autonomous / Other'],
        degreeSemesters: {
            'B.Tech': 8,
            'M.Tech': 4,
            'BCA': 6,
            'MCA': 4,
            'B.Sc': 6,
            'Other': 8,
        },
        branches: ['CSE', 'IT', 'AI & DS', 'ECE', 'EE', 'ME', 'CE', 'Other'],
        branchSubjects: {
            'CSE': ['Operating Systems', 'DBMS', 'Computer Networks', 'Data Structures', 'TOC', 'Compiler Design'],
            'IT': ['Web Technologies', 'DBMS', 'Computer Networks', 'Software Engineering', 'Cybersecurity'],
            'AI & DS': ['Machine Learning', 'Python for DS', 'Statistics', 'Deep Learning', 'Big Data'],
            'ECE': ['Signals & Systems', 'Digital Electronics', 'Microprocessors', 'VLSI', 'Communication'],
            'EE': ['Power Systems', 'Control Systems', 'Electrical Machines', 'Circuit Theory'],
            'ME': ['Thermodynamics', 'Fluid Mechanics', 'Strength of Materials', 'Heat Transfer'],
            'CE': ['Structural Analysis', 'Geotechnical Engg', 'Surveying', 'Concrete Tech'],
            'Other': ['Core Theory', 'Mathematics', 'Programming Basics', 'Applied Science'],
        },

        examPapers: {
            'GATE / ESE': ['CS', 'DA', 'ECE', 'EE', 'ME', 'CE'],
            'Railways (RRB JE / NTPC)': ['CBT 1', 'CBT 2 CS/IT', 'CBT 2 ECE', 'CBT 2 ME', 'CBT 2 CE'],
            'SSC (CGL / CHSL)': ['Quant', 'Reasoning', 'English', 'General Awareness'],
            'UPSC / State PSC': ['Prelims GS', 'CSAT', 'Polity', 'Economy', 'History'],
            'JEE / NEET': ['Physics', 'Chemistry', 'Mathematics', 'Biology'],
            'Banking': ['IBPS PO', 'SBI Clerk', 'Quant & DI', 'Reasoning'],
            'Other': ['Full Syllabus', 'Core Paper', 'Aptitude'],
        },

        skillFocusMap: {
            'Web Development': ['Laravel', 'PHP', 'JavaScript', 'React', 'HTML/CSS', 'SQL'],
            'AI & Data Science': ['Python', 'Machine Learning', 'GenAI', 'Pandas', 'SQL'],
            'DSA & Interviews': ['Arrays & Strings', 'Trees & Graphs', 'Dynamic Programming', 'System Design'],
            'Cloud & DevOps': ['Linux', 'Docker', 'Git & CI/CD', 'AWS Basics', 'Kubernetes'],
            'Mobile Apps': ['Flutter', 'React Native', 'Android Kotlin', 'REST APIs'],
            'Cybersecurity': ['Network Security', 'Ethical Hacking', 'OWASP Top 10', 'Linux Hardening'],
            'Other': ['Fundamentals', 'Project Build', 'Interview Prep'],
        },

        sparkTips: {
            Hinglish: 'Sample AI Professor Tip: "Deadlock sirf tab hota hai jab 4 Coffman conditions ek saath true hon — Circular Wait tod do, deadlock khatam!"',
            Hindi: 'Sample AI Professor Tip: "डेडलॉक तभी होता है जब चारों Coffman Conditions एक साथ लागू हों — Resource Ordering से इसे रोका जा सकता है।"',
            English: 'Sample AI Professor Tip: "A deadlock occurs only when all four Coffman conditions hold at once—break Circular Wait via resource ordering to prevent it."',
            Tamil: 'Sample AI Professor Tip: "Four Coffman conditions ஒரே நேரத்தில் நடந்தால் மட்டுமே Deadlock உருவாகும் — Circular Wait-ஐ தவிர்த்தால் அது வராது."',
        },
        /* END: Catalog Maps */

        get progressPercent() { return Math.round((this.step / 3) * 100); },
        get degrees() { return Object.keys(this.degreeSemesters); },
        get availableSemesters() {
            const total = this.degreeSemesters[this.degree] || 0;
            return Array.from({ length: total }, (_, idx) => `Sem ${idx + 1}`);
        },
        get availableSubjects() { return this.branchSubjects[this.branch] || []; },
        get examCategories() { return Object.keys(this.examPapers); },
        get availablePapers() { return this.examPapers[this.examCategory] || []; },
        get skillDomains() { return Object.keys(this.skillFocusMap); },
        get availableSkillFocuses() { return this.skillFocusMap[this.skillDomain] || []; },

        /* START: resolved college labels - Returns custom text when 'Other' options are selected */
        get resolvedUniversity() {
            return this.university === 'Autonomous / Other'
                ? this.customUniversity.trim()
                : this.university;
        },
        get resolvedDegree() {
            return this.degree === 'Other'
                ? this.customDegree.trim()
                : this.degree;
        },
        get resolvedBranch() {
            return this.branch === 'Other'
                ? this.customBranch.trim()
                : this.branch;
        },
        /* END: resolved college labels */

        /* START: canContinueStep2 - Strictly validates required choices */
        get canContinueStep2() {
            if (this.mission === 'university_exam') {
                const uniOk = this.university === 'Autonomous / Other'
                    ? this.customUniversity.trim().length >= 2
                    : Boolean(this.university);
                const degOk = this.degree === 'Other'
                    ? this.customDegree.trim().length >= 2
                    : Boolean(this.degree);
                const brOk = this.branch === 'Other'
                    ? this.customBranch.trim().length >= 2
                    : Boolean(this.branch);
                return Boolean(uniOk && degOk && brOk && this.semester);
            }
            if (this.mission === 'competitive_exam') {
                return Boolean(this.examCategory && this.examPaper);
            }
            if (this.mission === 'skill_mastery') {
                return Boolean(this.skillDomain && (this.skillFocus || this.goalTitle.trim().length > 1));
            }
            return true;
        },
        /* END: canContinueStep2 */

        /* START: step2MissingHint - Shows concise reminder of missing required field */
        get step2MissingHint() {
            if (this.mission === 'university_exam') {
                if (!this.university) return 'Select your University / Autonomous board.';
                if (this.university === 'Autonomous / Other' && this.customUniversity.trim().length < 2) return 'Type your university name to continue.';
                if (!this.degree) return 'Select your degree to continue.';
                if (this.degree === 'Other' && this.customDegree.trim().length < 2) return 'Type your degree name to continue.';
                if (!this.branch) return 'Select your stream / branch to continue.';
                if (this.branch === 'Other' && this.customBranch.trim().length < 2) return 'Type your stream / branch name to continue.';
                if (!this.semester) return 'Select your semester (required) to continue.';
            }
            if (this.mission === 'competitive_exam') {
                if (!this.examCategory) return 'Select an exam category to continue.';
                if (!this.examPaper) return 'Select your paper / branch to continue.';
            }
            if (this.mission === 'skill_mastery') {
                if (!this.skillDomain) return 'Select a domain to continue.';
                if (!this.skillFocus && this.goalTitle.trim().length < 2) return 'Pick a skill chip or type your topic.';
            }
            return '';
        },
        /* END: step2MissingHint */

        /* START: computedExamName & computedSubjectName - Synced to hidden inputs for auto CourseContext save */
        get computedExamName() {
            if (this.mission === 'university_exam') {
                return [this.resolvedUniversity, this.resolvedDegree, this.resolvedBranch, this.semester].filter(Boolean).join(' · ');
            }
            if (this.mission === 'competitive_exam') {
                return [this.examCategory, this.examPaper].filter(Boolean).join(' · ');
            }
            return this.skillDomain;
        },

        get computedSubjectName() {
            return (this.goalTitle || this.skillFocus || this.examPaper || this.resolvedBranch || 'General').trim();
        },

        get computedGoalSummary() {
            const base = this.computedExamName;
            if (!base) return '';
            return this.goalTitle ? `${base} — ${this.goalTitle}` : base;
        },
        /* END: computedExamName & computedSubjectName */

        get currentSparkTip() {
            return this.sparkTips[this.language] || this.sparkTips.English;
        },

        pickMission(key) {
            this.mission = key;
            this.university = '';
            this.customUniversity = '';
            this.degree = '';
            this.customDegree = '';
            this.branch = '';
            this.customBranch = '';
            this.semester = '';
            this.examCategory = '';
            this.examPaper = '';
            this.skillDomain = '';
            this.skillFocus = '';
            this.goalTitle = '';
            window.setTimeout(() => { this.step = 2; }, 120);
        },

        pickDegree(deg) {
            this.degree = deg;
            if (deg !== 'Other') this.customDegree = '';
            const maxSem = this.degreeSemesters[deg] || 8;
            const semNum = parseInt(String(this.semester).replace(/\D/g, ''), 10);
            if (!semNum || semNum > maxSem) this.semester = '';
        },

        pickBranch(br) {
            this.branch = br;
            if (br !== 'Other') this.customBranch = '';
            this.goalTitle = '';
        },
        pickExamCategory(cat) { this.examCategory = cat; this.examPaper = ''; },
        pickSkillDomain(dom) { this.skillDomain = dom; this.skillFocus = ''; },

        nextStep() {
            if (this.step === 2 && !this.canContinueStep2) return;
            if (this.step < 3) this.step += 1;
        },
        prevStep() {
            if (this.step > 1) this.step -= 1;
        },
    }));
    /* END: onboardingFlow */
});
/* END: onboarding-flow.js */
