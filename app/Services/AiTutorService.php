<?php

namespace App\Services;

use App\Models\Course;
use App\Models\CourseContext;
use App\Models\SyllabusTopic;
use App\Models\UserLearningProfile;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/* START: AiTutorService - Dedicated Laravel HTTP service (30s timeout) wiring UI actions to Python FastAPI endpoints */
class AiTutorService
{
    private string $baseUrl;
    private int $timeout;

    /* START: __construct - Load FastAPI service URL and timeout from config/services.php */
    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('services.ai_service.url', 'http://127.0.0.1:8001'), '/');
        $this->timeout = (int) config('services.ai_service.timeout', 30);
    }
    /* END: __construct */

    /* START: isHealthy - Quick readiness probe against FastAPI /health */
    public function isHealthy(): bool
    {
        try {
            $response = Http::timeout(3)->acceptJson()->get("{$this->baseUrl}/health");

            return $response->successful();
        } catch (ConnectionException|RequestException) {
            return false;
        }
    }
    /* END: isHealthy */

    /* START: generateLesson - Calls FastAPI POST /ai/lesson and normalizes keys for existing workspace UI */
    public function generateLesson(
        UserLearningProfile $profile,
        Course $course,
        SyllabusTopic $topic
    ): array {
        $payload = $this->sendPost('/ai/lesson', [
            'course_title' => $course->title,
            'unit_name' => $topic->unit_name,
            'topic_title' => $topic->topic_title,
            'preferred_language' => $profile->preferred_language,
            'learning_style' => $profile->learning_style,
            'current_level' => $profile->current_level,
            'custom_api_key' => $profile->custom_gemini_key,
        ]);

        return [
            'lesson_content' => (string) ($payload['lesson_markdown'] ?? $payload['lesson_content'] ?? ''),
            'mermaid_diagram' => (string) ($payload['mermaid_diagram'] ?? ''),
            'prerequisites' => is_array($payload['prerequisites'] ?? null) ? $payload['prerequisites'] : [],
            'exam_trap' => (string) ($payload['exam_trap'] ?? ''),
        ];
    }
    /* END: generateLesson */

    /* START: generateQuizQuestion - Calls FastAPI POST /ai/question-bank and extracts one MCQ formatted for quiz-engine.js */
    public function generateQuizQuestion(
        UserLearningProfile $profile,
        Course $course,
        SyllabusTopic $topic,
        string $difficulty = 'adaptive'
    ): array {
        $payload = $this->sendPost('/ai/question-bank', [
            'course_title' => $course->title,
            'topic_title' => $topic->topic_title,
            'count' => 1,
            'pattern_notes' => "Target difficulty: {$difficulty}",
            'preferred_language' => $profile->preferred_language,
            'learning_style' => $profile->learning_style,
            'current_level' => $profile->current_level,
            'custom_api_key' => $profile->custom_gemini_key,
        ]);

        $first = $payload['questions'][0] ?? null;
        if (! is_array($first)) {
            throw new RuntimeException('FastAPI /ai/question-bank returned an empty questions list.');
        }

        return [
            'question' => (string) ($first['question'] ?? ''),
            'options' => is_array($first['options'] ?? null) ? $first['options'] : [],
            'correct_answer' => strtoupper(trim((string) ($first['correct_answer'] ?? 'A'))),
            'explanation' => (string) ($first['solution_steps'] ?? $first['explanation'] ?? ''),
        ];
    }
    /* END: generateQuizQuestion */

    /* START: askRagDoubt - Calls FastAPI POST /ai/rag-doubt with Socratic hints grounded in course PDFs */
    public function askRagDoubt(
        UserLearningProfile $profile,
        Course $course,
        string $question
    ): array {
        $pdfPaths = array_values(array_filter([
            $course->syllabus_pdf_path ? storage_path("app/private/{$course->syllabus_pdf_path}") : null,
            $course->past_paper_pdf_path ? storage_path("app/private/{$course->past_paper_pdf_path}") : null,
        ]));

        return $this->sendPost('/ai/rag-doubt', [
            'question' => $question,
            'pdf_paths' => $pdfPaths,
            'preferred_language' => $profile->preferred_language,
            'learning_style' => $profile->learning_style,
            'current_level' => $profile->current_level,
            'custom_api_key' => $profile->custom_gemini_key,
        ]);
    }
    /* END: askRagDoubt */

    /* START: generateFlashcards - Calls FastAPI POST /ai/flashcards for SM-2 spaced repetition cards */
    public function generateFlashcards(
        UserLearningProfile $profile,
        SyllabusTopic $topic,
        array $weakConcepts = [],
        int $count = 6
    ): array {
        return $this->sendPost('/ai/flashcards', [
            'topic_title' => $topic->topic_title,
            'weak_concepts' => $weakConcepts,
            'count' => $count,
            'preferred_language' => $profile->preferred_language,
            'current_level' => $profile->current_level,
            'custom_api_key' => $profile->custom_gemini_key,
        ]);
    }
    /* END: generateFlashcards */

    /* START: buildStudyPlan - Calls FastAPI POST /ai/study-plan to generate a daily adaptive schedule */
    public function buildStudyPlan(
        UserLearningProfile $profile,
        Course $course,
        string $examDate
    ): array {
        $topics = $course->topics()
            ->get(['unit_name', 'topic_title', 'priority', 'status'])
            ->toArray();

        return $this->sendPost('/ai/study-plan', [
            'exam_title' => $course->title,
            'exam_date' => $examDate,
            'daily_minutes' => $profile->daily_study_minutes,
            'topics' => $topics,
            'preferred_language' => $profile->preferred_language,
            'custom_api_key' => $profile->custom_gemini_key,
        ]);
    }
    /* END: buildStudyPlan */

    /* START: runVivaTurn - Calls FastAPI POST /ai/viva for realistic oral/technical mock interview feedback */
    public function runVivaTurn(
        UserLearningProfile $profile,
        SyllabusTopic $topic,
        array $history,
        string $studentReply
    ): array {
        return $this->sendPost('/ai/viva', [
            'topic_title' => $topic->topic_title,
            'conversation_history' => $history,
            'student_reply' => $studentReply,
            'preferred_language' => $profile->preferred_language,
            'current_level' => $profile->current_level,
            'custom_api_key' => $profile->custom_gemini_key,
        ]);
    }
    /* END: runVivaTurn */

    /* START: sendPost - Centralized HTTP POST helper with 30s timeout, active CourseContext injection, and error logging */
    private function sendPost(string $endpoint, array $payload): array
    {
        $url = "{$this->baseUrl}{$endpoint}";

        // Automatically inject the active Exam / Subject / Syllabus / PYQ context if available
        $activeContext = CourseContext::activeForUser(auth()->id());
        if ($activeContext) {
            $payload = array_merge([
                'exam_name' => $activeContext->exam_name,
                'subject_name' => $activeContext->subject_name,
                'syllabus' => $activeContext->syllabus_text,
                'pyq_paper' => $activeContext->pyq_text,
            ], $payload);
        }

        try {
            $response = Http::timeout($this->timeout)
                ->acceptJson()
                ->asJson()
                ->post($url, $payload);

            $response->throw();
        } catch (ConnectionException $exception) {
            Log::warning('AI FastAPI microservice unreachable', [
                'url' => $url,
                'error' => $exception->getMessage(),
            ]);

            throw new RuntimeException(
                'AI microservice is unreachable at ' . $this->baseUrl . '. Start python-ai with uvicorn on port 8001.',
                503,
                $exception
            );
        } catch (RequestException $exception) {
            $detail = data_get($exception->response?->json(), 'detail') ?? $exception->getMessage();

            Log::error('AI FastAPI microservice returned an error', [
                'url' => $url,
                'status' => $exception->response?->status(),
                'detail' => $detail,
            ]);

            throw new RuntimeException(
                "AI service error ({$endpoint}): {$detail}",
                (int) ($exception->response?->status() ?? 502),
                $exception
            );
        }

        $data = $response->json();

        if (! is_array($data)) {
            throw new RuntimeException("Invalid non-JSON response received from {$endpoint}.");
        }

        return $data;
    }
    /* END: sendPost */
}
/* END: AiTutorService */
