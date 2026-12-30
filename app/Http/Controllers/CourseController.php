<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\SyllabusTopic;
use App\Models\UserLearningProfile;
use App\Services\GeminiProfessorService;
use App\Services\MentorEngine;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

/* START: CourseController - Handles the learner dashboard, dual-mode course creation, and course deletion */
class CourseController extends Controller
{
    /* START: index - Unified All-in-One Hub (Continue Studying + My Notebooks + Saved/Forked + Trending Public + 1-screen Welcome Modal) */
    public function index(Request $request): View
    {
        $user = $request->user();
        $tab = $request->query('tab', 'all') === 'saved' ? 'saved' : 'all';

        $profile = $user->learningProfile()->firstOrCreate(
            ['user_id' => $user->id],
            [
                'preferred_language' => 'Hinglish',
                'learning_style' => 'visual_diagrams',
                'current_level' => 'beginner',
                'daily_study_minutes' => 30,
            ]
        );

        $allCourses = $user->courses()
            ->with('forkedFrom:id,title')
            ->withCount([
                'topics',
                'sources',
                'topics as mastered_topics_count' => fn ($query) => $query->where('status', SyllabusTopic::STATUS_MASTERED),
                'topics as high_priority_count' => fn ($query) => $query->where('priority', SyllabusTopic::PRIORITY_HIGH),
                'practiceAttempts',
                'practiceAttempts as correct_attempts_count' => fn ($query) => $query->where('is_correct', true),
            ])
            ->latest('updated_at')
            ->get();

        $courses = $tab === 'saved'
            ? $allCourses->filter(fn (Course $c) => ! empty($c->forked_from_course_id))->values()
            : $allCourses;

        $trendingPublic = Course::public()
            ->where('user_id', '!=', $user->id)
            ->with('user:id,name')
            ->withCount(['topics', 'sources'])
            ->orderByDesc('forks_count')
            ->latest()
            ->limit(4)
            ->get();

        $totalTopics = $allCourses->sum('topics_count');
        $masteredTopics = $allCourses->sum('mastered_topics_count');
        $totalAttempts = $allCourses->sum('practice_attempts_count');
        $correctAttempts = $allCourses->sum('correct_attempts_count');

        $showWelcomeModal = (bool) $request->query('welcome') || (! $user->hasCompletedOnboarding() && $allCourses->isEmpty());
        $mentor = app(MentorEngine::class)->buildFor($user);

        return view('dashboard', [
            'profile' => $profile,
            'mentor' => $mentor,
            'courses' => $courses,
            'allCourses' => $allCourses,
            'lastCourse' => $allCourses->first(),
            'trendingPublic' => $trendingPublic,
            'activeTab' => $tab,
            'showWelcomeModal' => $showWelcomeModal,
            'goalTypes' => Course::GOAL_TYPES,
            'languages' => UserLearningProfile::SUPPORTED_LANGUAGES,
            'styles' => UserLearningProfile::LEARNING_STYLES,
            'levels' => UserLearningProfile::LEVELS,
            'metrics' => [
                'course_count' => $allCourses->count(),
                'saved_count' => $allCourses->filter(fn (Course $c) => ! empty($c->forked_from_course_id))->count(),
                'total_topics' => $totalTopics,
                'mastered_topics' => $masteredTopics,
                'overall_mastery' => $totalTopics > 0 ? (int) round(($masteredTopics / $totalTopics) * 100) : 0,
                'total_attempts' => $totalAttempts,
                'accuracy' => $totalAttempts > 0 ? (int) round(($correctAttempts / $totalAttempts) * 100) : 0,
            ],
        ]);
    }
    /* END: index */

    /* START: create - Display the dedicated Dual-Input course creation page */
    public function create(Request $request): View|RedirectResponse
    {
        if (! $request->user()->hasCompletedOnboarding()) {
            return redirect()->route('onboarding.show');
        }

        return view('courses.create', [
            'goalTypes' => Course::GOAL_TYPES,
        ]);
    }
    /* END: create */

    /* START: store - Create a course using uploaded PDFs or auto-generated syllabus roadmap via GeminiProfessorService */
    public function store(Request $request, GeminiProfessorService $gemini): RedirectResponse
    {
        @set_time_limit(120);
        $user = $request->user();
        $profile = $user->learningProfile;

        if (! $profile) {
            return redirect()
                ->route('onboarding.show')
                ->withErrors(['profile' => 'Please complete your learning profile first.']);
        }

        $validated = $request->validate([
            'goal_type' => ['required', 'string', Rule::in(array_keys(Course::GOAL_TYPES))],
            'visibility' => ['nullable', 'string', Rule::in([Course::VISIBILITY_PRIVATE, Course::VISIBILITY_PUBLIC])],
            'title' => ['required', 'string', 'min:3', 'max:180'],
            'university' => ['nullable', 'string', 'max:160'],
            'degree' => ['nullable', 'string', 'max:60'],
            'branch' => ['nullable', 'string', 'max:80'],
            'semester' => ['nullable', 'required_if:goal_type,university_exam', 'string', 'max:30'],
            'exam_name' => ['nullable', 'string', 'max:80'],
            'target_year' => ['nullable', 'string', 'max:10'],
            'skill_level' => ['nullable', 'string', 'max:40'],
            'skill_focus' => ['nullable', 'string', 'max:60'],
            'syllabus_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:15360'],
            'past_paper_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:15360'],
        ]);

        /* START: Persist optional PDF uploads securely on local disk */
        $syllabusPath = $request->hasFile('syllabus_pdf')
            ? $request->file('syllabus_pdf')->store("courses/{$user->id}/syllabi", 'local')
            : null;

        $pastPaperPath = $request->hasFile('past_paper_pdf')
            ? $request->file('past_paper_pdf')->store("courses/{$user->id}/past_papers", 'local')
            : null;
        /* END: Persist optional PDF uploads securely on local disk */

        $contextMeta = array_filter([
            'university' => $validated['university'] ?? null,
            'degree' => $validated['degree'] ?? null,
            'branch' => $validated['branch'] ?? null,
            'semester' => $validated['semester'] ?? null,
            'exam_name' => $validated['exam_name'] ?? null,
            'target_year' => $validated['target_year'] ?? null,
            'skill_level' => $validated['skill_level'] ?? null,
            'skill_focus' => $validated['skill_focus'] ?? null,
        ]);

        $course = new Course([
            'user_id' => $user->id,
            'goal_type' => $validated['goal_type'],
            'visibility' => $validated['visibility'] ?? Course::VISIBILITY_PRIVATE,
            'title' => trim($validated['title']),
            'syllabus_pdf_path' => $syllabusPath,
            'past_paper_pdf_path' => $pastPaperPath,
        ]);

        try {
            $blueprint = $gemini->buildCourseBlueprint($profile, $course);

            DB::transaction(function () use ($course, $blueprint, $contextMeta) {
                $summary = is_array($blueprint['exam_pattern_summary'] ?? null)
                    ? $blueprint['exam_pattern_summary']
                    : [];
                if (! empty($contextMeta)) {
                    $summary['meta'] = $contextMeta;
                }
                $course->exam_pattern_summary = $summary;
                $course->save();

                $rows = collect($blueprint['topics'])->map(fn (array $topic, int $index) => [
                    'course_id' => $course->id,
                    'unit_name' => $topic['unit_name'],
                    'topic_title' => $topic['topic_title'],
                    'priority' => $topic['priority'],
                    'order_index' => $topic['order_index'] ?: ($index + 1),
                    'status' => SyllabusTopic::STATUS_PENDING,
                    'created_at' => now(),
                    'updated_at' => now(),
                ])->all();

                SyllabusTopic::insert($rows);

                /* START: Auto-register uploaded Syllabus & Past Paper PDFs inside course_sources so NotebookLM Sources pane starts ready */
                if (! empty($course->syllabus_pdf_path)) {
                    $course->sources()->create([
                        'type' => 'syllabus',
                        'title' => 'Official Syllabus PDF',
                        'file_path' => $course->syllabus_pdf_path,
                        'is_active' => true,
                    ]);
                }
                if (! empty($course->past_paper_pdf_path)) {
                    $course->sources()->create([
                        'type' => 'pyq',
                        'title' => 'Past Year Question Paper (PYQ)',
                        'file_path' => $course->past_paper_pdf_path,
                        'is_active' => true,
                    ]);
                }
                /* END: Auto-register uploaded PDFs */
            });
        } catch (Throwable $exception) {
            if ($syllabusPath) {
                Storage::disk('local')->delete($syllabusPath);
            }
            if ($pastPaperPath) {
                Storage::disk('local')->delete($pastPaperPath);
            }

            return back()
                ->withInput()
                ->withErrors(['course' => $exception->getMessage()]);
        }

        return redirect()
            ->route('workspace.show', $course)
            ->with('status', 'Syllabus roadmap built successfully. Select a topic to start learning.');
    }
    /* END: store */

    /* START: explore - 3-Pillar Official Courses Catalog (University Exams | Government Exams | Professional Courses) */
    public function explore(Request $request): View
    {
        $user = $request->user();
        $search = trim((string) $request->query('q', ''));
        $goalFilter = trim((string) $request->query('goal_type', ''));
        $sub = trim((string) $request->query('sub', ''));
        $sort = $request->query('sort', 'newest') === 'lessons' ? 'lessons' : 'newest';

        if (! array_key_exists($goalFilter, Course::GOAL_TYPES)) {
            $goalFilter = '';
        }

        $pillarCounts = Course::public()
            ->official()
            ->selectRaw('goal_type, COUNT(*) as total')
            ->groupBy('goal_type')
            ->pluck('total', 'goal_type');

        $query = Course::public()
            ->official()
            ->with('user:id,name')
            ->withCount(['topics', 'enrollments']);

        if ($goalFilter !== '') {
            $query->where('goal_type', $goalFilter);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        $subKeywords = [
            'mtech' => ['CSME', 'M.Tech', 'M.E.'],
            'btech' => ['B.Tech', 'B.E.'],
            'bsc' => ['B.Sc', 'BSC'],
            'msc' => ['M.Sc', 'MSC'],
            'cs' => ['Operating Systems', 'Algorithms', 'Networks', 'Machine Learning', 'DBMS', 'CS'],
            'gate' => ['GATE', 'ESE'],
            'upsc' => ['UPSC', 'PSC'],
            'ssc' => ['SSC'],
            'rrb' => ['RRB', 'Railway'],
            'banking' => ['IBPS', 'SBI', 'Bank'],
            'web' => ['Web', 'Laravel', 'Full-Stack', 'React'],
            'ml' => ['Machine Learning', 'AI', 'Deep Learning'],
            'dsa' => ['DSA', 'Algorithm'],
            'data' => ['Data Science', 'Analytics', 'SQL'],
            'cloud' => ['Cloud', 'DevOps', 'Docker'],
        ];

        if ($sub !== '' && isset($subKeywords[$sub])) {
            $terms = $subKeywords[$sub];
            $query->where(function ($q) use ($terms) {
                foreach ($terms as $term) {
                    $q->orWhere('title', 'like', '%' . $term . '%')
                        ->orWhere('description', 'like', '%' . $term . '%');
                }
            });
        }

        if ($sort === 'lessons') {
            $query->orderByDesc('topics_count')->latest();
        } else {
            $query->orderBy('title');
        }

        $publicCourses = $query->paginate(12)->withQueryString();
        $userCourses = $user
            ? $user->courses()->select('id', 'title', 'goal_type')->latest('updated_at')->get()
            : collect();

        return view('courses.explore', [
            'publicCourses' => $publicCourses,
            'userCourses' => $userCourses,
            'goalTypes' => Course::GOAL_TYPES,
            'pillarCounts' => $pillarCounts,
            'search' => $search,
            'goalFilter' => $goalFilter,
            'sub' => $sub,
            'sort' => $sort,
        ]);
    }
    /* END: explore */

    /* START: toggleVisibility - Creator switches a notebook between private and public */
    public function toggleVisibility(Request $request, Course $course): RedirectResponse
    {
        abort_unless($course->user_id === $request->user()->id, 403);

        $course->visibility = $course->isPublic()
            ? Course::VISIBILITY_PRIVATE
            : Course::VISIBILITY_PUBLIC;
        $course->save();

        $label = $course->isPublic()
            ? 'Notebook is now Public — other students can discover and fork it.'
            : 'Notebook is now Private — only you can access it.';

        return back()->with('status', $label);
    }
    /* END: toggleVisibility */

    /* START: fork - Clone a public notebook (topics + sources) into the current user's private workspace */
    public function fork(Request $request, Course $course): RedirectResponse
    {
        abort_unless($course->isPublic(), 403);

        $user = $request->user();

        if ($course->user_id === $user->id) {
            return redirect()
                ->route('study.show', $course)
                ->with('status', 'You already own this notebook.');
        }

        $forked = DB::transaction(function () use ($course, $user) {
            $copy = Course::create([
                'user_id' => $user->id,
                'goal_type' => $course->goal_type,
                'visibility' => Course::VISIBILITY_PRIVATE,
                'forked_from_course_id' => $course->id,
                'title' => $course->title,
                'exam_pattern_summary' => $course->exam_pattern_summary,
            ]);

            $topics = $course->topics()->get();
            if ($topics->isNotEmpty()) {
                $now = now();
                SyllabusTopic::insert($topics->map(fn (SyllabusTopic $topic) => [
                    'course_id' => $copy->id,
                    'unit_name' => $topic->unit_name,
                    'topic_title' => $topic->topic_title,
                    'priority' => $topic->priority,
                    'order_index' => $topic->order_index,
                    'status' => SyllabusTopic::STATUS_PENDING,
                    'created_at' => $now,
                    'updated_at' => $now,
                ])->all());
            }

            $sources = $course->sources()->get();
            foreach ($sources as $src) {
                $copiedPath = null;
                if ($src->file_path && Storage::disk('local')->exists($src->file_path)) {
                    $ext = pathinfo($src->file_path, PATHINFO_EXTENSION);
                    $target = "courses/{$user->id}/sources/" . uniqid('fork_', true) . ($ext ? ".{$ext}" : '');
                    Storage::disk('local')->copy($src->file_path, $target);
                    $copiedPath = $target;
                }

                $copy->sources()->create([
                    'type' => $src->type,
                    'title' => $src->title,
                    'file_path' => $copiedPath,
                    'source_url' => $src->source_url,
                    'content_text' => $src->content_text,
                    'is_active' => $src->is_active,
                ]);
            }

            $course->increment('forks_count');

            return $copy;
        });

        return redirect()
            ->route('study.show', $forked)
            ->with('status', "Forked \"{$course->title}\" into your private notebooks.");
    }
    /* END: fork */

    /* START: destroy - Delete an owned course and remove any stored PDF artifacts */
    public function destroy(Request $request, Course $course): RedirectResponse
    {
        abort_unless($course->user_id === $request->user()->id, 403);

        if ($course->syllabus_pdf_path) {
            Storage::disk('local')->delete($course->syllabus_pdf_path);
        }
        if ($course->past_paper_pdf_path) {
            Storage::disk('local')->delete($course->past_paper_pdf_path);
        }

        $course->delete();

        return redirect()
            ->route('dashboard')
            ->with('status', 'Course removed from your workspace.');
    }
    /* END: destroy */
}
/* END: CourseController */
