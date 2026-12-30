<?php

namespace App\Services;

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/* START: PythonAiClient - Thin Laravel HTTP bridge to the modular FastAPI Google GenAI microservice (python-ai/) */
class PythonAiClient
{
    private string $baseUrl;
    private int $timeout;

    /* START: __construct - Load microservice endpoint and timeout from config/services.php */
    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('services.python_ai.url', 'http://127.0.0.1:8001'), '/');
        $this->timeout = (int) config('services.python_ai.timeout', 90);
    }
    /* END: __construct */

    /* START: reverseEngineerExam - Call /ai/reverse-engineer */
    public function reverseEngineerExam(array $payload): array
    {
        return $this->post('/ai/reverse-engineer', $payload);
    }
    /* END: reverseEngineerExam */

    /* START: generateVisualLesson - Call /ai/lesson */
    public function generateVisualLesson(array $payload): array
    {
        return $this->post('/ai/lesson', $payload);
    }
    /* END: generateVisualLesson */

    /* START: generateQuestionBank - Call /ai/question-bank */
    public function generateQuestionBank(array $payload): array
    {
        return $this->post('/ai/question-bank', $payload);
    }
    /* END: generateQuestionBank */

    /* START: answerRagDoubt - Call /ai/rag-doubt */
    public function answerRagDoubt(array $payload): array
    {
        return $this->post('/ai/rag-doubt', $payload);
    }
    /* END: answerRagDoubt */

    /* START: solvePhotoDoubt - Call /ai/photo-doubt */
    public function solvePhotoDoubt(array $payload): array
    {
        return $this->post('/ai/photo-doubt', $payload);
    }
    /* END: solvePhotoDoubt */

    /* START: generateFlashcards - Call /ai/flashcards */
    public function generateFlashcards(array $payload): array
    {
        return $this->post('/ai/flashcards', $payload);
    }
    /* END: generateFlashcards */

    /* START: buildStudyPlan - Call /ai/study-plan */
    public function buildStudyPlan(array $payload): array
    {
        return $this->post('/ai/study-plan', $payload);
    }
    /* END: buildStudyPlan */

    /* START: gradeSubjectiveRubric - Call /ai/grade-rubric */
    public function gradeSubjectiveRubric(array $payload): array
    {
        return $this->post('/ai/grade-rubric', $payload);
    }
    /* END: gradeSubjectiveRubric */

    /* START: runVivaTurn - Call /ai/viva */
    public function runVivaTurn(array $payload): array
    {
        return $this->post('/ai/viva', $payload);
    }
    /* END: runVivaTurn */

    /* START: reviewCodeSubmission - Call /ai/code-review */
    public function reviewCodeSubmission(array $payload): array
    {
        return $this->post('/ai/code-review', $payload);
    }
    /* END: reviewCodeSubmission */

    /* START: runAnalytics - Call /ai/analytics (mode: churn | bottlenecks | weekly_digest) */
    public function runAnalytics(array $payload): array
    {
        return $this->post('/ai/analytics', $payload);
    }
    /* END: runAnalytics */

    /* START: post - Shared HTTP POST executor with 90s timeout and safe JSON decoding */
    private function post(string $endpoint, array $payload): array
    {
        $url = "{$this->baseUrl}{$endpoint}";

        try {
            $response = Http::timeout($this->timeout)
                ->acceptJson()
                ->post($url, $payload);

            $response->throw();
        } catch (RequestException $exception) {
            $detail = data_get($exception->response?->json(), 'detail') ?? $exception->getMessage();

            throw new RuntimeException(
                "Python AI service error on {$endpoint}: {$detail}",
                (int) ($exception->response?->status() ?? 502),
                $exception
            );
        }

        $data = $response->json();

        if (! is_array($data)) {
            throw new RuntimeException("Unexpected non-JSON response from Python AI service at {$endpoint}.");
        }

        return $data;
    }
    /* END: post */
}
/* END: PythonAiClient */
