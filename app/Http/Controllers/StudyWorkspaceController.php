<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\PracticeAttempt;
use App\Models\SyllabusTopic;
use App\Models\UserLearningProfile;
use App\Services\AiTutorService;
use App\Services\GeminiProfessorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

/* START: StudyWorkspaceController - Powers the split-pane topic tree, visual lesson caching, status tracking, and adaptive quiz engine */
class StudyWorkspaceController extends Controller
{
    /* START: show - Render the full-width 28%/72% academic study workspace */
    public function show(Request $request, Course $course): View
    {
        $user = $request->user();
        $this->authorizeCourse($user->id, $course);

        $profile = $user->learningProfile;
        $courses = $user->courses()->select('id', 'title', 'goal_type')->get();
        $topics = $course->topics()
            ->withCount([
                'practiceAttempts',
                'practiceAttempts as correct_attempts_count' => fn ($query) => $query->where('is_correct', true),
            ])
            ->get();

        $groupedUnits = $topics->groupBy('unit_name');
        $activeTopic = $topics->firstWhere('id', (int) $request->query('topic'))
            ?? $topics->firstWhere('status', SyllabusTopic::STATUS_IN_PROGRESS)
            ?? $topics->first();

        $total = $topics->count();
        $mastered = $topics->where('status', SyllabusTopic::STATUS_MASTERED)->count();
        $masteryPercent = $total > 0 ? (int) round(($mastered / $total) * 100) : 0;

        /* START: Auto-backfill uploaded course PDFs into course_sources if missing */
        if (! empty($course->syllabus_pdf_path) && ! $course->sources()->where('file_path', $course->syllabus_pdf_path)->exists()) {
            $course->sources()->create([
                'type' => 'syllabus',
                'title' => 'Official Syllabus PDF',
                'file_path' => $course->syllabus_pdf_path,
                'is_active' => true,
            ]);
        }
        if (! empty($course->past_paper_pdf_path) && ! $course->sources()->where('file_path', $course->past_paper_pdf_path)->exists()) {
            $course->sources()->create([
                'type' => 'pyq',
                'title' => 'Past Year Question Paper (PYQ)',
                'file_path' => $course->past_paper_pdf_path,
                'is_active' => true,
            ]);
        }
        /* END: Auto-backfill uploaded course PDFs */

        /* START: Query PracticeAttempt directly to avoid HasManyThrough adding laravel_through_key (MySQL ONLY_FULL_GROUP_BY fix) */
        $topicIds = $topics->pluck('id');
        $attemptStats = $topicIds->isNotEmpty()
            ? \App\Models\PracticeAttempt::whereIn('topic_id', $topicIds)
                ->selectRaw('COUNT(*) as total, COALESCE(SUM(CASE WHEN is_correct = 1 THEN 1 ELSE 0 END), 0) as correct')
                ->first()
            : (object) ['total' => 0, 'correct' => 0];
        /* END: Query PracticeAttempt directly */

        return view('study.workspace', [
            'profile' => $profile,
            'course' => $course,
            'courses' => $courses,
            'sources' => $course->sources()->get(),
            'studioArtifacts' => $course->studioArtifacts()->limit(30)->get(),
            'chatMessages' => $course->chatMessages()->limit(60)->get(),
            'groupedUnits' => $groupedUnits,
            'topics' => $topics,
            'activeTopic' => $activeTopic,
            'masteryPercent' => $masteryPercent,
            'masteredCount' => $mastered,
            'totalTopics' => $total,
            'languages' => UserLearningProfile::SUPPORTED_LANGUAGES,
            'styles' => UserLearningProfile::LEARNING_STYLES,
            'quizStats' => [
                'total' => (int) ($attemptStats->total ?? 0),
                'correct' => (int) ($attemptStats->correct ?? 0),
            ],
        ]);
    }
    /* END: show */

    /* START: loadTopic - Return cached lesson/diagram or generate it via Gemini on first visit */
    public function loadTopic(
        Request $request,
        Course $course,
        SyllabusTopic $topic,
        AiTutorService $aiTutor,
        GeminiProfessorService $gemini
    ): JsonResponse {
        @set_time_limit(120);
        $this->authorizeTopic($request->user()->id, $course, $topic);
        $profile = $request->user()->learningProfile;

        try {
            if (! $topic->hasCachedLesson()) {
                try {
                    $generated = $aiTutor->generateLesson($profile, $course, $topic);
                } catch (Throwable) {
                    $generated = $gemini->generateTopicLesson($profile, $course, $topic);
                }
                $topic->lesson_content = $generated['lesson_content'];
                $topic->mermaid_diagram = $generated['mermaid_diagram'];
            }

            if ($topic->status === SyllabusTopic::STATUS_PENDING) {
                $topic->status = SyllabusTopic::STATUS_IN_PROGRESS;
            }

            $topic->save();
        } catch (Throwable $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 502);
        }

        return response()->json($this->formatTopicPayload($topic, $course));
    }
    /* END: loadTopic */

    /* START: regenerateTopic - Force-refresh a topic lesson and Mermaid diagram using current language/style settings */
    public function regenerateTopic(
        Request $request,
        Course $course,
        SyllabusTopic $topic,
        AiTutorService $aiTutor,
        GeminiProfessorService $gemini
    ): JsonResponse {
        @set_time_limit(120);
        $this->authorizeTopic($request->user()->id, $course, $topic);
        $profile = $request->user()->learningProfile;

        try {
            try {
                $generated = $aiTutor->generateLesson($profile, $course, $topic);
            } catch (Throwable) {
                $generated = $gemini->generateTopicLesson($profile, $course, $topic);
            }
            $topic->update([
                'lesson_content' => $generated['lesson_content'],
                'mermaid_diagram' => $generated['mermaid_diagram'],
                'status' => $topic->status === SyllabusTopic::STATUS_PENDING
                    ? SyllabusTopic::STATUS_IN_PROGRESS
                    : $topic->status,
            ]);
        } catch (Throwable $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 502);
        }

        return response()->json($this->formatTopicPayload($topic->fresh(), $course));
    }
    /* END: regenerateTopic */

    /* START: updateStatus - Update a topic's mastery status and return recalculated course mastery progress */
    public function updateStatus(
        Request $request,
        Course $course,
        SyllabusTopic $topic
    ): JsonResponse {
        @set_time_limit(120);
        $this->authorizeTopic($request->user()->id, $course, $topic);

        $validated = $request->validate([
            'status' => [
                'required',
                'string',
                Rule::in([
                    SyllabusTopic::STATUS_PENDING,
                    SyllabusTopic::STATUS_IN_PROGRESS,
                    SyllabusTopic::STATUS_MASTERED,
                ]),
            ],
        ]);

        $topic->update(['status' => $validated['status']]);

        $total = $course->topics()->count();
        $mastered = $course->topics()->where('status', SyllabusTopic::STATUS_MASTERED)->count();

        return response()->json([
            'topic_id' => $topic->id,
            'status' => $topic->status,
            'mastered_count' => $mastered,
            'total_topics' => $total,
            'mastery_percent' => $total > 0 ? (int) round(($mastered / $total) * 100) : 0,
        ]);
    }
    /* END: updateStatus */

    /* START: generateQuiz - Create a new adaptive MCQ attempt for the active topic */
    public function generateQuiz(
        Request $request,
        Course $course,
        SyllabusTopic $topic,
        AiTutorService $aiTutor,
        GeminiProfessorService $gemini
    ): JsonResponse {
        @set_time_limit(120);
        $this->authorizeTopic($request->user()->id, $course, $topic);
        $profile = $request->user()->learningProfile;

        $difficulty = (string) $request->input('difficulty', 'adaptive');

        try {
            try {
                $questionData = $aiTutor->generateQuizQuestion($profile, $course, $topic, $difficulty);
            } catch (Throwable) {
                $questionData = $gemini->generatePracticeQuestion($profile, $course, $topic, $difficulty);
            }
        } catch (Throwable $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 502);
        }

        $attempt = PracticeAttempt::create([
            'topic_id' => $topic->id,
            'question_data' => $questionData,
            'user_answer' => null,
            'is_correct' => false,
            'ai_remediation' => null,
        ]);

        return response()->json([
            'attempt_id' => $attempt->id,
            'topic_id' => $topic->id,
            'question' => $questionData['question'],
            'options' => $questionData['options'],
        ]);
    }
    /* END: generateQuiz */

    /* START: submitQuiz - Grade the learner's selected option and attach personalized AI remediation */
    public function submitQuiz(
        Request $request,
        Course $course,
        SyllabusTopic $topic,
        GeminiProfessorService $gemini
    ): JsonResponse {
        @set_time_limit(120);
        $this->authorizeTopic($request->user()->id, $course, $topic);
        $profile = $request->user()->learningProfile;

        $validated = $request->validate([
            'attempt_id' => ['required', 'integer'],
            'user_answer' => ['required', 'string', Rule::in(['A', 'B', 'C', 'D'])],
        ]);

        $attempt = PracticeAttempt::where('id', $validated['attempt_id'])
            ->where('topic_id', $topic->id)
            ->firstOrFail();

        $questionData = $attempt->question_data;
        $correctAnswer = strtoupper(trim((string) ($questionData['correct_answer'] ?? 'A')));
        $userAnswer = strtoupper(trim($validated['user_answer']));
        $isCorrect = $userAnswer === $correctAnswer;

        try {
            $remediation = $gemini->generateRemediation(
                $profile,
                $topic,
                $questionData,
                $userAnswer,
                $isCorrect
            );
        } catch (Throwable) {
            $remediation = (string) ($questionData['explanation'] ?? 'Review the lesson diagram above and retry.');
        }

        $attempt->update([
            'user_answer' => $userAnswer,
            'is_correct' => $isCorrect,
            'ai_remediation' => $remediation,
        ]);

        $stats = $topic->practiceAttempts()
            ->whereNotNull('user_answer')
            ->selectRaw('COUNT(*) as total, COALESCE(SUM(CASE WHEN is_correct = 1 THEN 1 ELSE 0 END), 0) as correct')
            ->first();

        return response()->json([
            'attempt_id' => $attempt->id,
            'is_correct' => $isCorrect,
            'user_answer' => $userAnswer,
            'correct_answer' => $correctAnswer,
            'explanation' => (string) ($questionData['explanation'] ?? ''),
            'ai_remediation' => $remediation,
            'topic_stats' => [
                'total' => (int) ($stats->total ?? 0),
                'correct' => (int) ($stats->correct ?? 0),
            ],
        ]);
    }
    /* END: submitQuiz */

    /* START: askDoubt - Proxy student Socratic RAG doubt to FastAPI /ai/rag-doubt */
    public function askDoubt(
        Request $request,
        Course $course,
        SyllabusTopic $topic,
        AiTutorService $aiTutor
    ): JsonResponse {
        @set_time_limit(120);
        $this->authorizeTopic($request->user()->id, $course, $topic);
        $validated = $request->validate([
            'question' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        try {
            $data = $aiTutor->askRagDoubt($request->user()->learningProfile, $course, $validated['question']);
        } catch (Throwable $exception) {
            return response()->json(['message' => $exception->getMessage()], 502);
        }

        return response()->json($data);
    }
    /* END: askDoubt */

    /* START: generateFlashcards - Proxy SM-2 flashcard generation to FastAPI /ai/flashcards */
    public function generateFlashcards(
        Request $request,
        Course $course,
        SyllabusTopic $topic,
        AiTutorService $aiTutor
    ): JsonResponse {
        @set_time_limit(120);
        $this->authorizeTopic($request->user()->id, $course, $topic);
        $weak = is_array($request->input('weak_concepts')) ? $request->input('weak_concepts') : [];
        $count = (int) $request->input('count', 6);

        try {
            $data = $aiTutor->generateFlashcards($request->user()->learningProfile, $topic, $weak, $count);
        } catch (Throwable $exception) {
            return response()->json(['message' => $exception->getMessage()], 502);
        }

        return response()->json($data);
    }
    /* END: generateFlashcards */

    /* START: buildStudyPlan - Proxy adaptive daily schedule generation to FastAPI /ai/study-plan */
    public function buildStudyPlan(
        Request $request,
        Course $course,
        AiTutorService $aiTutor
    ): JsonResponse {
        $this->authorizeCourse($request->user()->id, $course);
        $validated = $request->validate([
            'exam_date' => ['required', 'date'],
        ]);

        try {
            $data = $aiTutor->buildStudyPlan($request->user()->learningProfile, $course, $validated['exam_date']);
        } catch (Throwable $exception) {
            return response()->json(['message' => $exception->getMessage()], 502);
        }

        return response()->json($data);
    }
    /* END: buildStudyPlan */

    /* START: runViva - Proxy oral mock interview turn to FastAPI /ai/viva */
    public function runViva(
        Request $request,
        Course $course,
        SyllabusTopic $topic,
        AiTutorService $aiTutor
    ): JsonResponse {
        @set_time_limit(120);
        $this->authorizeTopic($request->user()->id, $course, $topic);
        $validated = $request->validate([
            'student_reply' => ['required', 'string', 'min:2', 'max:2000'],
            'conversation_history' => ['nullable', 'array'],
        ]);

        try {
            $data = $aiTutor->runVivaTurn(
                $request->user()->learningProfile,
                $topic,
                $validated['conversation_history'] ?? [],
                $validated['student_reply']
            );
        } catch (Throwable $exception) {
            return response()->json(['message' => $exception->getMessage()], 502);
        }

        return response()->json($data);
    }
    /* END: runViva */

    /* START: authorizeCourse - Allow owner OR enrolled students (for published official teacher courses) */
    private function authorizeCourse(int $userId, Course $course): void
    {
        if ($course->user_id === $userId) {
            return;
        }

        $isEnrolled = $course->isPublic()
            && $course->enrollments()->where('user_id', $userId)->exists();

        abort_unless($isEnrolled, 403);
    }
    /* END: authorizeCourse */

    /* START: authorizeTopic - Enforce both course ownership and topic-to-course integrity */
    private function authorizeTopic(int $userId, Course $course, SyllabusTopic $topic): void
    {
        $this->authorizeCourse($userId, $course);
        abort_unless($topic->course_id === $course->id, 404);
    }
    /* END: authorizeTopic */

    /* START: formatTopicPayload - Shape the JSON response for the Visual Learning Canvas */
    private function formatTopicPayload(SyllabusTopic $topic, Course $course): array
    {
        $total = $course->topics()->count();
        $mastered = $course->topics()->where('status', SyllabusTopic::STATUS_MASTERED)->count();

        return [
            'id' => $topic->id,
            'unit_name' => $topic->unit_name,
            'topic_title' => $topic->topic_title,
            'video_url' => $topic->video_url,
            'youtube_embed_url' => $topic->youtube_embed_url,
            'notes_pdf_url' => $topic->notes_pdf_path ? asset('storage/' . $topic->notes_pdf_path) : null,
            'duration_minutes' => $topic->duration_minutes,
            'priority' => $topic->priority,
            'status' => $topic->status,
            'lesson_content' => $topic->lesson_content,
            'mermaid_diagram' => $topic->mermaid_diagram,
            'mastered_count' => $mastered,
            'total_topics' => $total,
            'mastery_percent' => $total > 0 ? (int) round(($mastered / $total) * 100) : 0,
            'recent_attempts' => $topic->practiceAttempts()
                ->whereNotNull('user_answer')
                ->limit(5)
                ->get(['id', 'user_answer', 'is_correct', 'created_at']),
        ];
    }
    /* END: formatTopicPayload */
}
/* END: StudyWorkspaceController */
