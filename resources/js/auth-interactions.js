/* START: auth-interactions.js - Powers interactive language/exam preview pills, password eye toggle, and real-time password strength meter on auth views */

document.addEventListener('alpine:init', () => {
    /* START: authPreview - Controls the left visual panel interactive AI Professor tip switcher */
    window.Alpine.data('authPreview', () => ({
        activeKey: 'hinglish',

        samples: {
            hinglish: {
                tag: 'Hinglish Tutor',
                title: 'AI Professor Tip · Operating Systems',
                tip: 'Deadlock sirf tab banta hai jab 4 Coffman conditions ek saath true hon. Circular Wait tod do (resource ordering), deadlock zero ho jayega.',
            },
            hindi: {
                tag: 'Hindi Tutor',
                title: 'AI Professor Tip · Indian Polity',
                tip: 'Article 32 ko Dr. Ambedkar ne "Heart and Soul of the Constitution" kaha hai — iske zariye aap Fundamental Rights ke liye seedha Supreme Court ja sakte hain.',
            },
            english: {
                tag: 'English Tutor',
                title: 'AI Professor Tip · Algorithms',
                tip: 'Use Dynamic Programming whenever a problem exhibits Optimal Substructure and Overlapping Subproblems. Start with memoization, then optimize space.',
            },
            gate: {
                tag: 'GATE CS PYQ Map',
                title: 'High-Weightage Alert · Last 10 Years',
                tip: 'OS Synchronization, CPU Scheduling & Paging account for ~65% of recurring Operating Systems questions. Prioritize these units first.',
            },
            upsc: {
                tag: 'UPSC Prelims Map',
                title: 'High-Weightage Alert · GS Paper I',
                tip: 'Constitutional Bodies, Fundamental Rights, and Monetary Policy consistently appear every year. Revise via concept maps before mock tests.',
            },
            fullstack: {
                tag: 'Full-Stack Track',
                title: 'Step-by-Step Practical Hint',
                tip: 'Keep controllers thin and move external API calls (Gemini, Stripe, Razorpay) into dedicated Service classes for easy testing and clean scaling.',
            },
        },

        /* START: selectSample - Switch active tip pill */
        selectSample(key) {
            if (this.samples[key]) {
                this.activeKey = key;
            }
        },
        /* END: selectSample */

        /* START: currentSample - Return currently selected preview tip */
        get currentSample() {
            return this.samples[this.activeKey] || this.samples.hinglish;
        },
        /* END: currentSample */
    }));
    /* END: authPreview */

    /* START: authForm - Controls password visibility toggles and real-time password strength meter */
    window.Alpine.data('authForm', () => ({
        showPassword: false,
        showConfirmPassword: false,
        passwordValue: '',

        /* START: togglePassword - Toggle primary password visibility */
        togglePassword() {
            this.showPassword = !this.showPassword;
        },
        /* END: togglePassword */

        /* START: toggleConfirmPassword - Toggle confirmation password visibility */
        toggleConfirmPassword() {
            this.showConfirmPassword = !this.showConfirmPassword;
        },
        /* END: toggleConfirmPassword */

        /* START: passwordScore - Compute 0-4 password strength score */
        get passwordScore() {
            const value = this.passwordValue || '';
            let score = 0;
            if (value.length >= 8) score += 1;
            if (/[A-Z]/.test(value) && /[a-z]/.test(value)) score += 1;
            if (/\d/.test(value)) score += 1;
            if (/[^A-Za-z0-9]/.test(value) || value.length >= 12) score += 1;
            return score;
        },
        /* END: passwordScore */

        /* START: strengthMeta - Map numeric score to CSS bar class and label */
        get strengthMeta() {
            if (!this.passwordValue) {
                return { barClass: '', label: '' };
            }
            if (this.passwordScore <= 1) {
                return { barClass: 'auth-strength__fill--weak', label: 'Weak — use 8+ characters' };
            }
            if (this.passwordScore === 2) {
                return { barClass: 'auth-strength__fill--fair', label: 'Fair — add numbers or uppercase' };
            }
            if (this.passwordScore === 3) {
                return { barClass: 'auth-strength__fill--good', label: 'Good — almost rock solid' };
            }
            return { barClass: 'auth-strength__fill--strong', label: 'Strong password' };
        },
        /* END: strengthMeta */
    }));
    /* END: authForm */
});
/* END: auth-interactions.js */
