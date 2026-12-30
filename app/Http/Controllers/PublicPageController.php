<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/* START: PublicPageController - Serves the marketing landing page, pricing comparison, and legal policy pages */
class PublicPageController extends Controller
{
    public const PLANS = [
        'free' => [
            'name' => 'Free Scholar',
            'price_inr' => 0,
            'price_usd' => 0,
            'billing_cycle' => 'Forever',
            'features' => [
                'Up to 2 active courses or exam tracks',
                'AI syllabus roadmap from topic name',
                'Structured lessons in any supported language',
                'Mermaid visual concept maps & offline cache',
                'Bring your own Gemini API key (optional)',
            ],
        ],
        'pro' => [
            'name' => 'Pro Fellow',
            'price_inr' => 499,
            'price_usd' => 9,
            'billing_cycle' => 'per month',
            'features' => [
                'Unlimited courses, university subjects & skills',
                'Syllabus + Past Paper PDF priority mapping',
                'Unlimited adaptive MCQs & AI remediation',
                'Exam weightage analytics (Donut & Bar charts)',
                'Priority Gemini generation & multi-device sync',
            ],
        ],
    ];

    /* START: landing - Render full-width EdTech homepage with photographic hero, catalog, and interactive accordion */
    public function landing(): View
    {
        return view('public.home', [
            'plans' => self::PLANS,
        ]);
    }
    /* END: landing */

    /* START: pricing - Render Free vs Pro plan comparison page */
    public function pricing(): View
    {
        return view('public.pricing', [
            'plans' => self::PLANS,
        ]);
    }
    /* END: pricing */

    /* START: legal - Render privacy, terms, or refund policy pages */
    public function legal(string $page): View
    {
        $policies = [
            'privacy' => [
                'title' => 'Privacy Policy',
                'updated' => 'December 26, 2026',
                'sections' => [
                    [
                        'heading' => 'Data We Collect',
                        'body' => 'We store your account email, learning preferences (language, style, level), uploaded syllabus/past-paper PDFs, generated topic notes, and practice quiz attempts to sync your progress across devices.',
                    ],
                    [
                        'heading' => 'API Key Encryption',
                        'body' => 'If you provide a personal Google Gemini API key, it is encrypted at rest using Laravel encryption before being stored in MySQL and is never exposed in client-side markup.',
                    ],
                    [
                        'heading' => 'Offline Lesson Cache',
                        'body' => 'Opened lessons are optionally cached in your browser localStorage strictly on your device for offline revision.',
                    ],
                ],
            ],
            'terms' => [
                'title' => 'Terms of Service',
                'updated' => 'December 26, 2026',
                'sections' => [
                    [
                        'heading' => 'Acceptable Academic Use',
                        'body' => 'AI Professor Studio is designed for personal study, exam preparation, and skill mastery. You remain responsible for verifying critical exam rules and formulas against official syllabi.',
                    ],
                    [
                        'heading' => 'Uploaded Content',
                        'body' => 'Only upload syllabi and question papers you have the right to use for personal learning. Files are processed strictly to build your private topic roadmap.',
                    ],
                    [
                        'heading' => 'Subscriptions',
                        'body' => 'Pro subscriptions activate for 30 days per verified billing cycle and may be managed or reviewed anytime in Billing History.',
                    ],
                ],
            ],
            'refund' => [
                'title' => 'Refund Policy',
                'updated' => 'December 26, 2026',
                'sections' => [
                    [
                        'heading' => '7-Day Fairness Window',
                        'body' => 'If a billing charge occurred in error or Pro features did not perform as described, contact support within 7 calendar days of the transaction date with your Order ID.',
                    ],
                    [
                        'heading' => 'Processing Timeline',
                        'body' => 'Approved refunds are initiated back to the original Razorpay or Stripe payment method within 5 to 7 business days.',
                    ],
                ],
            ],
        ];

        abort_unless(array_key_exists($page, $policies), 404);

        return view('public.legal', [
            'slug' => $page,
            'policy' => $policies[$page],
        ]);
    }
    /* END: legal */

    /* START: track - Public Course/Track detail preview page for all 8 homepage tracks */
    public function track(string $slug): View
    {
        $tracks = [
            'gate-cs' => [
                'title' => 'GATE Computer Science',
                'category' => 'Engineering',
                'language' => 'Hinglish',
                'level' => 'Intermediate',
                'duration' => '64 hrs plan',
                'units_meta' => '12 Units · 64 Topics',
                'paper_tag' => '10-Yr PYQ Map',
                'description' => 'Master GATE CS high-weightage subjects with PYQ-mapped priorities, visual Mermaid diagrams, and Hinglish explanations keeping technical terms in English.',
                'image' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=900&q=80',
                'syllabus' => [
                    ['title' => 'Operating Systems', 'topics' => 'CPU Scheduling, Deadlocks, Paging, TLB, Synchronization', 'priority' => 'High'],
                    ['title' => 'DBMS & SQL', 'topics' => 'Normalization, Transactions, B+ Trees, Indexing, Relational Algebra', 'priority' => 'High'],
                    ['title' => 'Algorithms & DS', 'topics' => 'Graphs, DP, Greedy, Recurrences, Heaps, Trees', 'priority' => 'High'],
                    ['title' => 'Computer Networks', 'topics' => 'TCP/IP, Subnetting, Routing, Congestion Control', 'priority' => 'Medium'],
                    ['title' => 'TOC & Compiler Design', 'topics' => 'DFA/NFA, CFG, Turing Machines, Parsing, SDT', 'priority' => 'Medium'],
                    ['title' => 'COA & Digital Logic', 'topics' => 'Pipelining, Cache Mapping, Boolean Algebra, Sequential Circuits', 'priority' => 'Medium'],
                ],
            ],
            'upsc-gs' => [
                'title' => 'UPSC General Studies',
                'category' => 'Civil Services',
                'language' => 'Hindi',
                'level' => 'Beginner → Pro',
                'duration' => '92 hrs plan',
                'units_meta' => '16 Units · 92 Topics',
                'paper_tag' => 'Prelims Weightage',
                'description' => 'Structured GS preparation across Polity, Economy, History, Geography, and Environment with visual mind maps and source-cited revision notes.',
                'image' => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=900&q=80',
                'syllabus' => [
                    ['title' => 'Indian Polity', 'topics' => 'Fundamental Rights, DPSP, Parliament, Judiciary, Federalism', 'priority' => 'High'],
                    ['title' => 'Indian Economy', 'topics' => 'Monetary Policy, Inflation, Fiscal Deficit, Banking, Budget', 'priority' => 'High'],
                    ['title' => 'Modern History', 'topics' => '1857 Revolt, Freedom Struggle, Acts, Social Reforms', 'priority' => 'High'],
                    ['title' => 'Environment & Ecology', 'topics' => 'Biodiversity, Conventions, Climate Change, Protected Areas', 'priority' => 'Medium'],
                ],
            ],
            'btech-os' => [
                'title' => 'B.Tech Operating Systems',
                'category' => 'University',
                'language' => 'Hinglish',
                'level' => 'Foundation',
                'duration' => '36 hrs plan',
                'units_meta' => '8 Units · 42 Topics',
                'paper_tag' => 'Semester PYQ Map',
                'description' => 'University semester-ready Operating Systems prep tailored to AKTU, VTU, GTU, MBM, Anna, and autonomous syllabi with diagrams and numericals.',
                'image' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=900&q=80',
                'syllabus' => [
                    ['title' => 'Process & CPU Scheduling', 'topics' => 'FCFS, SJF, Round Robin, Multilevel Queues', 'priority' => 'High'],
                    ['title' => 'Deadlocks & Banker’s Algo', 'topics' => 'Coffman Conditions, Safe Sequence, Recovery', 'priority' => 'High'],
                    ['title' => 'Memory Management', 'topics' => 'Paging, Segmentation, LRU, Optimal, Thrashing', 'priority' => 'High'],
                    ['title' => 'Disk & File Systems', 'topics' => 'SCAN, C-SCAN, SSTF, Inode & Allocation Methods', 'priority' => 'Medium'],
                ],
            ],
            'laravel-ai' => [
                'title' => 'Full-Stack Laravel & AI',
                'category' => 'Development',
                'language' => 'English',
                'level' => 'Project Track',
                'duration' => '48 hrs plan',
                'units_meta' => '10 Units · 48 Topics',
                'paper_tag' => 'Hands-On Labs',
                'description' => 'Build production-ready web applications with Laravel, Tailwind CSS, Alpine.js, MySQL, and Google Gemini API integrations.',
                'image' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=900&q=80',
                'syllabus' => [
                    ['title' => 'Routing, MVC & Eloquent', 'topics' => 'Migrations, Relationships, Validation, Middleware', 'priority' => 'High'],
                    ['title' => 'Auth, Roles & Security', 'topics' => 'Sanctum, OAuth, CSRF, Parameterized Queries', 'priority' => 'High'],
                    ['title' => 'Gemini AI Integration', 'topics' => 'Prompt Engineering, RAG Sources, FastAPI Microservice', 'priority' => 'High'],
                    ['title' => 'Queues, Caching & Deploy', 'topics' => 'Jobs, Vite Builds, Performance & Optimization', 'priority' => 'Medium'],
                ],
            ],
            'eng-math' => [
                'title' => 'Engineering Mathematics',
                'category' => 'Core Maths',
                'language' => 'Hinglish',
                'level' => 'Exam Prep',
                'duration' => '51 hrs plan',
                'units_meta' => '9 Units · 51 Topics',
                'paper_tag' => 'Formula Drills',
                'description' => 'Clear step-by-step mastery of Linear Algebra, Calculus, Differential Equations, and Probability with formula sheets and PYQ shortcuts.',
                'image' => 'https://images.unsplash.com/photo-1635070041078-e363dbe005cb?auto=format&fit=crop&w=900&q=80',
                'syllabus' => [
                    ['title' => 'Linear Algebra', 'topics' => 'Matrices, Eigenvalues, Rank, Systems of Equations', 'priority' => 'High'],
                    ['title' => 'Calculus', 'topics' => 'Limits, Maxima/Minima, Integration, Vector Calculus', 'priority' => 'High'],
                    ['title' => 'Probability & Statistics', 'topics' => 'Bayes Theorem, Distributions, Mean & Variance', 'priority' => 'High'],
                    ['title' => 'Differential Equations', 'topics' => 'First/Higher Order ODEs, Laplace Transforms', 'priority' => 'Medium'],
                ],
            ],
            'dsa' => [
                'title' => 'Data Structures & Algorithms',
                'category' => 'Interviews',
                'language' => 'English',
                'level' => 'Beginner → Pro',
                'duration' => '76 hrs plan',
                'units_meta' => '14 Units · 76 Topics',
                'paper_tag' => 'Pattern Frequency',
                'description' => 'Interview-focused DSA preparation organized by problem-solving patterns, visual tree/graph traces, and Big-O complexity practice.',
                'image' => 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&w=900&q=80',
                'syllabus' => [
                    ['title' => 'Arrays, Strings & Sliding Window', 'topics' => 'Two Pointers, Prefix Sums, Hashing Patterns', 'priority' => 'High'],
                    ['title' => 'Trees & Graphs', 'topics' => 'BFS, DFS, Dijkstra, Topological Sort, BST', 'priority' => 'High'],
                    ['title' => 'Dynamic Programming', 'topics' => 'Memoization, Tabulation, Knapsack, LCS', 'priority' => 'High'],
                    ['title' => 'Recursion & Backtracking', 'topics' => 'Subsets, Permutations, N-Queens, Pruning', 'priority' => 'Medium'],
                ],
            ],
            'ssc-cgl' => [
                'title' => 'SSC CGL Quant & Reasoning',
                'category' => 'Competitive',
                'language' => 'Hindi',
                'level' => 'Speed Drill',
                'duration' => '60 hrs plan',
                'units_meta' => '11 Units · 60 Topics',
                'paper_tag' => 'Shortcut PYQs',
                'description' => 'High-speed arithmetic, advance maths, and reasoning shortcuts built around SSC CGL Tier 1 & Tier 2 previous year question patterns.',
                'image' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=900&q=80',
                'syllabus' => [
                    ['title' => 'Arithmetic Mastery', 'topics' => 'Percentage, Ratio, Profit/Loss, Time & Work, SI/CI', 'priority' => 'High'],
                    ['title' => 'Advance Maths', 'topics' => 'Geometry, Mensuration, Trigonometry, Algebra', 'priority' => 'High'],
                    ['title' => 'General Intelligence', 'topics' => 'Coding-Decoding, Syllogism, Analogy, Series', 'priority' => 'Medium'],
                    ['title' => 'Data Interpretation', 'topics' => 'Tables, Bar Charts, Pie Charts, Ratio Drills', 'priority' => 'Medium'],
                ],
            ],
            'python-ds' => [
                'title' => 'Python for Data Science',
                'category' => 'Data & AI',
                'language' => 'English',
                'level' => 'Foundation',
                'duration' => '44 hrs plan',
                'units_meta' => '9 Units · 44 Topics',
                'paper_tag' => 'Lab Exercises',
                'description' => 'Practical Python, NumPy, Pandas, visualization, and core Machine Learning concepts explained visually with guided exercises.',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=900&q=80',
                'syllabus' => [
                    ['title' => 'Python Fundamentals', 'topics' => 'Data Types, Loops, Functions, OOP, Comprehensions', 'priority' => 'High'],
                    ['title' => 'NumPy & Pandas', 'topics' => 'Arrays, DataFrames, Cleaning, GroupBy, Joins', 'priority' => 'High'],
                    ['title' => 'Visualization & EDA', 'topics' => 'Matplotlib, Distributions, Correlation Insights', 'priority' => 'Medium'],
                    ['title' => 'Intro to Machine Learning', 'topics' => 'Regression, Classification, Train/Test Evaluation', 'priority' => 'Medium'],
                ],
            ],
        ];

        abort_unless(array_key_exists($slug, $tracks), 404);

        return view('public.track-show', [
            'slug' => $slug,
            'track' => $tracks[$slug],
        ]);
    }
    /* END: track */

    /* START: examCategory - Dedicated public pages for all 6 Exams & Courses dropdown items */
    public function examCategory(string $slug): View
    {
        $categories = [
            'gate-ese' => [
                'name' => 'GATE & ESE',
                'tagline' => 'Engineering graduate exams mapped by 10-year PYQ weightage.',
                'languages' => 'Hinglish · English',
                'pattern' => [
                    ['label' => 'Papers', 'value' => 'CS, DA, ECE, EE, ME, CE'],
                    ['label' => 'Question Style', 'value' => 'MCQ, MSQ & NAT'],
                    ['label' => 'AI Support', 'value' => 'PYQ Priority + Concept Maps'],
                ],
                'subjects' => ['Operating Systems', 'DBMS & SQL', 'Algorithms & DS', 'Computer Networks', 'Engineering Mathematics', 'TOC & Compilers'],
                'related_tracks' => [
                    ['slug' => 'gate-cs', 'title' => 'GATE Computer Science', 'meta' => '12 Units · 64 hrs plan', 'lang' => 'Hinglish'],
                    ['slug' => 'eng-math', 'title' => 'Engineering Mathematics', 'meta' => '9 Units · 51 hrs plan', 'lang' => 'Hinglish'],
                ],
            ],
            'rrb-je' => [
                'name' => 'RRB JE & Railways',
                'tagline' => 'CBT-1 and CBT-2 syllabus prep with fast revision notes and quizzes.',
                'languages' => 'Hindi · Hinglish · English',
                'pattern' => [
                    ['label' => 'Stages', 'value' => 'CBT-1 & CBT-2 Technical'],
                    ['label' => 'Focus Areas', 'value' => 'Quant, Reasoning, Science, Tech'],
                    ['label' => 'AI Support', 'value' => 'Source-Cited Notes + MCQs'],
                ],
                'subjects' => ['Mathematics', 'General Intelligence', 'General Science', 'Basics of Computers', 'Technical Core (CS/ECE/ME/CE)', 'Current Affairs'],
                'related_tracks' => [
                    ['slug' => 'ssc-cgl', 'title' => 'Quant & Reasoning Drills', 'meta' => '11 Units · 60 hrs plan', 'lang' => 'Hindi'],
                    ['slug' => 'btech-os', 'title' => 'Core CS & Operating Systems', 'meta' => '8 Units · 42 Topics', 'lang' => 'Hinglish'],
                ],
            ],
            'ssc-banking' => [
                'name' => 'SSC CGL & Banking',
                'tagline' => 'Speed drills, arithmetic shortcuts, and high-frequency reasoning patterns.',
                'languages' => 'Hindi · Hinglish · English',
                'pattern' => [
                    ['label' => 'Exams', 'value' => 'SSC CGL, CHSL, IBPS PO, SBI'],
                    ['label' => 'Focus Areas', 'value' => 'Quant, DI, Reasoning, English'],
                    ['label' => 'AI Support', 'value' => 'Formula Hooks + Flashcards'],
                ],
                'subjects' => ['Arithmetic & Advance Maths', 'General Intelligence', 'English Comprehension', 'Data Interpretation', 'General Awareness', 'Banking & Economy'],
                'related_tracks' => [
                    ['slug' => 'ssc-cgl', 'title' => 'SSC CGL Quant & Reasoning', 'meta' => '11 Units · 60 hrs plan', 'lang' => 'Hindi'],
                ],
            ],
            'upsc-psc' => [
                'name' => 'UPSC & State PSC',
                'tagline' => 'Prelims GS and Mains concepts turned into crisp visual mind maps.',
                'languages' => 'Hindi · Hinglish · English',
                'pattern' => [
                    ['label' => 'Stages', 'value' => 'Prelims GS, CSAT & Mains'],
                    ['label' => 'Focus Areas', 'value' => 'Polity, Economy, History, Geo'],
                    ['label' => 'AI Support', 'value' => 'Audio Overview + Briefing Docs'],
                ],
                'subjects' => ['Indian Polity', 'Indian Economy', 'Modern History', 'Geography', 'Environment & Ecology', 'CSAT Aptitude'],
                'related_tracks' => [
                    ['slug' => 'upsc-gs', 'title' => 'UPSC General Studies', 'meta' => '16 Units · 92 hrs plan', 'lang' => 'Hindi'],
                ],
            ],
            'college' => [
                'name' => 'B.Tech / M.Tech Semesters',
                'tagline' => 'University semester prep tailored to your exact degree, branch, and syllabus PDF.',
                'languages' => 'Hinglish · English · Hindi',
                'pattern' => [
                    ['label' => 'Degrees', 'value' => 'B.Tech, M.Tech, BCA, MCA, B.Sc'],
                    ['label' => 'Streams', 'value' => 'CSE, IT, AI & DS, ECE, EE, ME, CE'],
                    ['label' => 'AI Support', 'value' => 'Upload University PDFs'],
                ],
                'subjects' => ['Operating Systems', 'DBMS', 'Computer Networks', 'Data Structures', 'Software Engineering', 'Engineering Mathematics'],
                'related_tracks' => [
                    ['slug' => 'btech-os', 'title' => 'B.Tech Operating Systems', 'meta' => '8 Units · 36 hrs plan', 'lang' => 'Hinglish'],
                    ['slug' => 'eng-math', 'title' => 'Engineering Mathematics', 'meta' => '9 Units · 51 hrs plan', 'lang' => 'Hinglish'],
                ],
            ],
            'tech-skills' => [
                'name' => 'Tech & AI Skills',
                'tagline' => 'Hands-on mastery paths for modern web development, DSA, Python, and AI.',
                'languages' => 'English · Hinglish',
                'pattern' => [
                    ['label' => 'Tracks', 'value' => 'Web Dev, DSA, Data & AI'],
                    ['label' => 'Format', 'value' => 'Visual Flows + Practice Labs'],
                    ['label' => 'AI Support', 'value' => 'Code Concepts + Quizzes'],
                ],
                'subjects' => ['Laravel & PHP', 'JavaScript & Alpine', 'Python & Pandas', 'Data Structures & Algorithms', 'Gemini AI & RAG', 'SQL & Databases'],
                'related_tracks' => [
                    ['slug' => 'laravel-ai', 'title' => 'Full-Stack Laravel & AI', 'meta' => '10 Units · 48 hrs plan', 'lang' => 'English'],
                    ['slug' => 'dsa', 'title' => 'Data Structures & Algorithms', 'meta' => '14 Units · 76 hrs plan', 'lang' => 'English'],
                    ['slug' => 'python-ds', 'title' => 'Python for Data Science', 'meta' => '9 Units · 44 hrs plan', 'lang' => 'English'],
                ],
            ],
        ];

        abort_unless(array_key_exists($slug, $categories), 404);

        return view('public.exam-category', [
            'slug' => $slug,
            'category' => $categories[$slug],
        ]);
    }
    /* END: examCategory */
}
/* END: PublicPageController */
