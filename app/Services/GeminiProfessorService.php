<?php

namespace App\Services;

use App\Models\Course;
use App\Models\SyllabusTopic;
use App\Models\UserLearningProfile;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/* START: GeminiProfessorService - Centralizes all Google Gemini API calls, PDF base64 extraction, and adaptive prompt assembly */
class GeminiProfessorService
{
    private const MAX_PDF_BYTES = 15728640; // 15 MB per uploaded document

    private string $baseUrl;
    private string $model;
    private int $timeout;
    private ?string $defaultApiKey;

    /* START: __construct - Load Gemini API defaults from config/services.php */
    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('services.gemini.base_url', 'https://generativelanguage.googleapis.com/v1beta'), '/');
        $this->model = (string) config('services.gemini.model', 'gemini-2.0-flash');
        $this->timeout = (int) config('services.gemini.timeout', 90);
        $this->defaultApiKey = config('services.gemini.api_key');
    }
    /* END: __construct */

    /* START: buildCourseBlueprint - Dual Input Mode router: parses uploaded PDFs or generates a roadmap from title alone */
    public function buildCourseBlueprint(UserLearningProfile $profile, Course $course): array
    {
        if ($course->hasUploadedDocuments()) {
            return $this->analyzeDocumentsAndBuildSyllabus($profile, $course);
        }

        return $this->generateRoadmapWithoutDocuments($profile, $course);
    }
    /* END: buildCourseBlueprint */

    /* START: analyzeDocumentsAndBuildSyllabus - Parses Syllabus and Past Paper PDFs via Gemini inline_data to map priorities and exam pattern */
    public function analyzeDocumentsAndBuildSyllabus(UserLearningProfile $profile, Course $course): array
    {
        $persona = $this->buildPersonaInstruction($profile);

        $prompt = <<<PROMPT
{$persona}

You are analyzing uploaded course documents for:
- Goal Type: {$course->goal_type}
- Course Title: {$course->title}

TASK:
1. Extract the syllabus units and individual topics from the attached PDF(s).
2. If a Past Paper PDF is also attached, map recurring past paper questions to the matching syllabus units/topics.
3. Assign each topic a priority strictly from: "high", "medium", "low" based on past paper frequency, marks weightage, and foundational importance.
4. Build an exam pattern summary with weightage breakdown, question types, and a practical study strategy tailored to {$profile->daily_study_minutes} minutes/day.

Return ONLY valid JSON matching this exact schema (no markdown fences, no commentary):
{
  "exam_pattern_summary": {
    "weightage_breakdown": [
      { "unit": "Unit name", "percentage": 25, "notes": "Why it matters" }
    ],
    "question_types": [
      { "type": "MCQ / Short Answer / Numerical", "share_percent": 40, "tip": "Scoring tip" }
    ],
    "study_strategy": "Concise action plan tailored to {$profile->daily_study_minutes} min/day in {$profile->preferred_language} with English technical terms."
  },
  "topics": [
    { "unit_name": "Unit 1: Name", "topic_title": "Specific Topic", "priority": "high", "order_index": 1 }
  ]
}
PROMPT;

        /* START: Option 1 — Extract PDF text locally via Python FastAPI first (5-10x faster than base64 upload); fall back to inline_data if scanned/offline */
        $parts = [['text' => $prompt]];

        if (! empty($course->syllabus_pdf_path)) {
            $extracted = $this->tryExtractPdfText($course->syllabus_pdf_path);
            if ($extracted !== null) {
                $parts[] = ['text' => "Attached Document 1: OFFICIAL SYLLABUS (extracted text)\n{$extracted}"];
            } else {
                $parts[] = ['text' => 'Attached Document 1: OFFICIAL SYLLABUS PDF'];
                $parts[] = $this->encodePdfAsInlinePart($course->syllabus_pdf_path);
            }
        }

        if (! empty($course->past_paper_pdf_path)) {
            $extracted = $this->tryExtractPdfText($course->past_paper_pdf_path);
            if ($extracted !== null) {
                $parts[] = ['text' => "Attached Document 2: PAST QUESTION PAPER (extracted text)\n{$extracted}"];
            } else {
                $parts[] = ['text' => 'Attached Document 2: PAST QUESTION PAPER PDF'];
                $parts[] = $this->encodePdfAsInlinePart($course->past_paper_pdf_path);
            }
        }
        /* END: Option 1 — Fast PDF text extraction */

        $raw = $this->sendGenerateContentRequest($profile, $parts, true);
        $decoded = $this->decodeJsonResponse($raw);

        return $this->normalizeCourseBlueprint($decoded, $course);
    }
    /* END: analyzeDocumentsAndBuildSyllabus */

    /* START: generateRoadmapWithoutDocuments - Auto-generates a beginner-to-advanced syllabus roadmap when no PDFs are uploaded */
    public function generateRoadmapWithoutDocuments(UserLearningProfile $profile, Course $course): array
    {
        $persona = $this->buildPersonaInstruction($profile);

        $prompt = <<<PROMPT
{$persona}

No PDFs were uploaded. Design a complete, structured beginner-to-advanced syllabus roadmap for:
- Goal Type: {$course->goal_type}
- Course / Exam / Skill Title: {$course->title}
- Daily Study Commitment: {$profile->daily_study_minutes} minutes/day

TASK:
1. Organize 4 to 6 logical units with 3 to 4 focused topics each (14 to 20 topics total).
2. Assign each topic a priority strictly from: "high", "medium", "low" based on real-world exam or mastery impact.
3. Provide an exam/mastery pattern summary with unit weightage percentages summing to 100, expected question/practice types, and a concise daily study strategy.

Return ONLY valid JSON matching this exact schema (no markdown fences, no commentary):
{
  "exam_pattern_summary": {
    "weightage_breakdown": [
      { "unit": "Unit 1: Name", "percentage": 25, "notes": "Core foundation" }
    ],
    "question_types": [
      { "type": "Conceptual / Practical / Problem Solving", "share_percent": 50, "tip": "Practice focus" }
    ],
    "study_strategy": "Actionable roadmap tailored to {$profile->daily_study_minutes} min/day."
  },
  "topics": [
    { "unit_name": "Unit 1: Name", "topic_title": "Specific Topic", "priority": "high", "order_index": 1 }
  ]
}
PROMPT;

        $raw = $this->sendGenerateContentRequest($profile, [['text' => $prompt]], true);
        $decoded = $this->decodeJsonResponse($raw);

        return $this->normalizeCourseBlueprint($decoded, $course);
    }
    /* END: generateRoadmapWithoutDocuments */

    /* START: generateTopicLesson - Generates adaptive Markdown lesson content plus a valid Mermaid.js diagram for a syllabus topic */
    public function generateTopicLesson(
        UserLearningProfile $profile,
        Course $course,
        SyllabusTopic $topic
    ): array {
        $persona = $this->buildPersonaInstruction($profile);

        $prompt = <<<PROMPT
{$persona}

Teach the following syllabus topic inside the course "{$course->title}":
- Unit: {$topic->unit_name}
- Topic: {$topic->topic_title}
- Priority Level: {$topic->priority}

TEACHING REQUIREMENTS:
1. Explain every concept in {$profile->preferred_language}, keeping technical terms, formulas, and code keywords in English.
2. Follow the "{$profile->learning_style}" learning style strictly:
   - visual_diagrams: Anchor every explanation around clear mental models, comparisons, and diagram callouts.
   - real_world_analogies: Teach using vivid everyday analogies before formal definitions.
   - exam_cram: Deliver high-yield bullet takeaways, common exam traps, memory hooks, and scoring tips.
   - step_by_step_practical: Walk through a numbered worked example and mini hands-on exercise.
3. Keep formatting clean Markdown (headings, bullet lists, bold key terms, short tables where useful). Avoid filler introductions.
4. Provide a valid Mermaid.js diagram using ONLY `graph TD` or `mindmap` syntax.
   - Keep node IDs alphanumeric without spaces.
   - Quote labels containing parentheses, slashes, colons, or punctuation.
   - Never wrap the mermaid_diagram string in backticks.

Return ONLY valid JSON matching this exact schema:
{
  "lesson_content": "## Topic Heading\n\nComplete structured lesson in Markdown...",
  "mermaid_diagram": "graph TD\n    A[\"Main Concept\"] --> B[\"Key Mechanism\"]"
}
PROMPT;

        $raw = $this->sendGenerateContentRequest($profile, [['text' => $prompt]], true);
        $decoded = $this->decodeJsonResponse($raw);

        $lessonContent = trim((string) ($decoded['lesson_content'] ?? ''));
        $mermaidDiagram = $this->sanitizeMermaidDiagram((string) ($decoded['mermaid_diagram'] ?? ''));

        if ($lessonContent === '') {
            throw new RuntimeException('Gemini returned an empty lesson payload. Please try again.');
        }

        return [
            'lesson_content' => $lessonContent,
            'mermaid_diagram' => $mermaidDiagram,
        ];
    }
    /* END: generateTopicLesson */

    /* START: generatePracticeQuestion - Generates a single adaptive MCQ question JSON for the given topic */
    public function generatePracticeQuestion(
        UserLearningProfile $profile,
        Course $course,
        SyllabusTopic $topic,
        string $difficulty = 'adaptive'
    ): array {
        $persona = $this->buildPersonaInstruction($profile);

        $prompt = <<<PROMPT
{$persona}

Create ONE sharp multiple-choice practice question for:
- Course: {$course->title}
- Unit: {$topic->unit_name}
- Topic: {$topic->topic_title}
- Priority: {$topic->priority}
- Target Difficulty: {$difficulty} (aligned with learner level: {$profile->current_level})

REQUIREMENTS:
- Write the question and explanation in {$profile->preferred_language}, keeping technical terms in English.
- Provide exactly 4 distinct options labeled "A", "B", "C", and "D" as plain strings inside the "options" object.
- "correct_answer" must be strictly one of: "A", "B", "C", or "D".

Return ONLY valid JSON:
{
  "question": "Clear question text",
  "options": {
    "A": "Option A text",
    "B": "Option B text",
    "C": "Option C text",
    "D": "Option D text"
  },
  "correct_answer": "A",
  "explanation": "Concise explanation of why the correct option wins and why distractors fail."
}
PROMPT;

        $raw = $this->sendGenerateContentRequest($profile, [['text' => $prompt]], true);
        $decoded = $this->decodeJsonResponse($raw);

        $options = is_array($decoded['options'] ?? null) ? $decoded['options'] : [];
        $correct = strtoupper(trim((string) ($decoded['correct_answer'] ?? 'A')));

        if (! array_key_exists($correct, $options)) {
            $correct = (string) (array_key_first($options) ?? 'A');
        }

        return [
            'question' => trim((string) ($decoded['question'] ?? 'Question unavailable.')),
            'options' => $options,
            'correct_answer' => $correct,
            'explanation' => trim((string) ($decoded['explanation'] ?? '')),
        ];
    }
    /* END: generatePracticeQuestion */

    /* START: generateRemediation - Produces targeted remediation feedback when a learner submits a quiz answer */
    public function generateRemediation(
        UserLearningProfile $profile,
        SyllabusTopic $topic,
        array $questionData,
        string $userAnswer,
        bool $isCorrect
    ): string {
        $persona = $this->buildPersonaInstruction($profile);
        $questionText = (string) ($questionData['question'] ?? '');
        $correctKey = (string) ($questionData['correct_answer'] ?? '');
        $correctText = (string) ($questionData['options'][$correctKey] ?? $correctKey);
        $userText = (string) ($questionData['options'][$userAnswer] ?? $userAnswer);
        $statusWord = $isCorrect ? 'CORRECT' : 'INCORRECT';

        $prompt = <<<PROMPT
{$persona}

A student just answered a quiz question for the topic "{$topic->topic_title}".
- Result: {$statusWord}
- Question: {$questionText}
- Student's Choice: {$userAnswer} ({$userText})
- Correct Answer: {$correctKey} ({$correctText})

Provide concise, encouraging, high-impact remediation (4 to 6 sentences max) in {$profile->preferred_language} (keeping technical terms in English).
- If INCORRECT: Pinpoint the likely misconception, re-explain the core idea using the "{$profile->learning_style}" style, and give one quick memory hook.
- If CORRECT: Reinforce why the reasoning is solid and share one next-level exam/application nuance.

Return plain Markdown text only (no JSON).
PROMPT;

        return trim($this->sendGenerateContentRequest($profile, [['text' => $prompt]], false));
    }
    /* END: generateRemediation */

    /* START: buildPersonaInstruction - Dynamic Prompt Engine header injected into every AI call */
    private function buildPersonaInstruction(UserLearningProfile $profile): string
    {
        return implode("\n", [
            'ROLE: You are an expert, adaptive AI Professor and personal tutor.',
            "PREFERRED LANGUAGE: {$profile->preferred_language} (explain concepts naturally in {$profile->preferred_language}, while keeping all technical terms, formulas, definitions, and code identifiers in English).",
            "LEARNING STYLE: {$profile->learning_style}.",
            "CURRENT PROFICIENCY LEVEL: {$profile->current_level}.",
            "DAILY STUDY BUDGET: {$profile->daily_study_minutes} minutes.",
            'QUALITY BAR: Accurate, structured, exam-oriented, zero fluff, zero fabricated facts.',
        ]);
    }
    /* END: buildPersonaInstruction */

    /* START: tryExtractPdfText - Fast local text extraction via Python FastAPI (caps at 16k chars so Gemini responds in ~3-5s) */
    private function tryExtractPdfText(string $storagePath): ?string
    {
        $disk = Storage::disk('local');
        if (! $disk->exists($storagePath)) {
            return null;
        }

        $baseUrl = rtrim((string) config('services.ai_service.url', env('AI_SERVICE_URL', 'http://127.0.0.1:8001')), '/');

        try {
            $response = Http::timeout(8)
                ->attach('file', $disk->get($storagePath), basename($storagePath))
                ->post("{$baseUrl}/ai/extract-pdf");

            if ($response->successful()) {
                $text = trim((string) $response->json('text', ''));
                if ($text !== '') {
                    return mb_substr($text, 0, 16000);
                }
            }
        } catch (\Throwable) {
            return null;
        }

        return null;
    }
    /* END: tryExtractPdfText */

    /* START: encodePdfAsInlinePart - Reads a stored PDF from local disk and encodes it as Gemini inline_data */
    private function encodePdfAsInlinePart(string $storagePath): array
    {
        $disk = Storage::disk('local');

        if (! $disk->exists($storagePath)) {
            throw new RuntimeException("Uploaded PDF could not be found on disk: {$storagePath}");
        }

        $size = $disk->size($storagePath);
        if ($size > self::MAX_PDF_BYTES) {
            throw new RuntimeException('Uploaded PDF exceeds the 15 MB Gemini inline processing limit.');
        }

        $contents = $disk->get($storagePath);

        return [
            'inline_data' => [
                'mime_type' => 'application/pdf',
                'data' => base64_encode($contents),
            ],
        ];
    }
    /* END: encodePdfAsInlinePart */

    /* START: sendGenerateContentRequest - Executes the authenticated HTTP call to Google Gemini */
    private function sendGenerateContentRequest(
        UserLearningProfile $profile,
        array $parts,
        bool $expectJson = true
    ): string {
        $apiKey = $this->resolveApiKey($profile);
        $endpoint = "{$this->baseUrl}/models/{$this->model}:generateContent";

        $generationConfig = [
            'thinkingConfig' => [
                'thinkingLevel' => $expectJson ? 'LOW' : 'MEDIUM',
            ],
            'maxOutputTokens' => 8192,
        ];

        if ($expectJson) {
            $generationConfig['responseMimeType'] = 'application/json';
        }

        $payload = [
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => $parts,
                ],
            ],
            'generationConfig' => $generationConfig,
        ];

        /* START: Resolve local XAMPP CA bundle when php.ini curl.cainfo is empty (keeps SSL strictly enabled) */
        $verifyOption = null;
        if (empty(ini_get('curl.cainfo')) && empty(ini_get('openssl.cafile'))) {
            foreach ([
                'H:/xampp/apache/bin/curl-ca-bundle.crt',
                'C:/xampp/apache/bin/curl-ca-bundle.crt',
                base_path('storage/certs/cacert.pem'),
            ] as $candidateCa) {
                if (is_file($candidateCa)) {
                    $verifyOption = $candidateCa;
                    break;
                }
            }
        }
        /* END: Resolve local XAMPP CA bundle */

        /* START: Retry once on 503/429 high demand and fall back cleanly to gemini-3.5-flash-lite */
        $modelsToTry = array_values(array_unique([$this->model, 'gemini-3.5-flash-lite']));
        $response = null;
        $lastException = null;

        foreach ($modelsToTry as $idx => $modelName) {
            $tryEndpoint = "{$this->baseUrl}/models/{$modelName}:generateContent";
            $attemptPayload = $payload;

            /* START: Option 2 — Use short 12s timeout on primary model so 503/hangs switch rapidly to gemini-3.5-flash-lite */
            $attemptTimeout = ($idx === 0 && count($modelsToTry) > 1)
                ? min(12, $this->timeout)
                : $this->timeout;
            /* END: Option 2 — Short primary timeout */

            try {
                $request = Http::timeout($attemptTimeout)
                    ->withHeaders([
                        'x-goog-api-key' => $apiKey,
                        'Content-Type' => 'application/json',
                    ]);
                if ($verifyOption) {
                    $request = $request->withOptions(['verify' => $verifyOption]);
                }

                $response = $request->post($tryEndpoint, $attemptPayload);
                $response->throw();
                $lastException = null;
                break;
            } catch (\Illuminate\Http\Client\ConnectionException $exception) {
                Log::warning('Gemini API timeout/connection issue, trying fallback', [
                    'model' => $modelName,
                    'message' => $exception->getMessage(),
                ]);
                $lastException = $exception;
                if ($idx < count($modelsToTry) - 1) {
                    continue;
                }
                break;
            } catch (RequestException $exception) {
                $status = (int) ($exception->response?->status() ?? 500);
                $lastException = $exception;

                Log::error('Gemini API request failed', [
                    'status' => $status,
                    'body' => $exception->response?->body(),
                    'model' => $modelName,
                ]);

                if (in_array($status, [429, 503], true) && $idx < count($modelsToTry) - 1) {
                    usleep(400000);
                    continue;
                }

                break;
            }
        }

        if ($lastException !== null || $response === null) {
            $status = $lastException instanceof RequestException
                ? (int) ($lastException->response?->status() ?? 500)
                : 504;
            $friendlyMessage = in_array($status, [429, 503, 504], true)
                ? 'Google Gemini is temporarily busy (high demand). Please wait a few seconds and click Create & Open Studio again.'
                : 'Unable to reach the Gemini AI Professor right now. Please verify your API key and try again.';

            throw new RuntimeException($friendlyMessage, $status, $lastException);
        }
        /* END: Retry once on 503/429 high demand */

        $text = data_get($response->json(), 'candidates.0.content.parts.0.text');

        if (! is_string($text) || trim($text) === '') {
            Log::warning('Gemini API returned empty content', [
                'payload_preview' => $response->json(),
            ]);

            throw new RuntimeException('Gemini did not return any readable content. Please retry.');
        }

        return $text;
    }
    /* END: sendGenerateContentRequest */

    /* START: resolveApiKey - Prefers the learner's encrypted custom Gemini key before falling back to server config */
    private function resolveApiKey(UserLearningProfile $profile): string
    {
        $key = trim((string) ($profile->custom_gemini_key ?? ''));

        if ($key === '') {
            $key = trim((string) ($this->defaultApiKey ?? ''));
        }

        if ($key === '') {
            throw new RuntimeException(
                'No Gemini API key configured. Add GEMINI_API_KEY in .env or save your personal key in Learning Profile settings.'
            );
        }

        return $key;
    }
    /* END: resolveApiKey */

    /* START: decodeJsonResponse - Safely strips markdown code fences and decodes Gemini JSON output */
    private function decodeJsonResponse(string $raw): array
    {
        $cleaned = trim($raw);

        if (preg_match('/^```(?:json)?\s*(.*?)\s*```$/is', $cleaned, $matches)) {
            $cleaned = trim($matches[1]);
        }

        $decoded = json_decode($cleaned, true);

        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($decoded)) {
            Log::warning('Failed to parse JSON from Gemini response', [
                'error' => json_last_error_msg(),
                'raw_snippet' => mb_substr($cleaned, 0, 400),
            ]);

            throw new RuntimeException('The AI response format could not be parsed cleanly. Please try again.');
        }

        return $decoded;
    }
    /* END: decodeJsonResponse */

    /* START: normalizeCourseBlueprint - Guarantees consistent keys, priority enums, and ordering for syllabus insertion */
    private function normalizeCourseBlueprint(array $decoded, Course $course): array
    {
        $validPriorities = [
            SyllabusTopic::PRIORITY_HIGH,
            SyllabusTopic::PRIORITY_MEDIUM,
            SyllabusTopic::PRIORITY_LOW,
        ];

        $topics = [];
        $rawTopics = is_array($decoded['topics'] ?? null) ? $decoded['topics'] : [];

        foreach ($rawTopics as $index => $item) {
            $priority = strtolower(trim((string) ($item['priority'] ?? 'medium')));
            if (! in_array($priority, $validPriorities, true)) {
                $priority = SyllabusTopic::PRIORITY_MEDIUM;
            }

            $topicTitle = trim((string) ($item['topic_title'] ?? ''));
            if ($topicTitle === '') {
                continue;
            }

            $topics[] = [
                'unit_name' => trim((string) ($item['unit_name'] ?? 'Unit 1: Core Foundations')),
                'topic_title' => $topicTitle,
                'priority' => $priority,
                'order_index' => (int) ($item['order_index'] ?? ($index + 1)),
            ];
        }

        if ($topics === []) {
            throw new RuntimeException("Could not generate syllabus topics for {$course->title}. Please try again.");
        }

        $pattern = is_array($decoded['exam_pattern_summary'] ?? null)
            ? $decoded['exam_pattern_summary']
            : [];

        return [
            'exam_pattern_summary' => [
                'weightage_breakdown' => is_array($pattern['weightage_breakdown'] ?? null)
                    ? $pattern['weightage_breakdown']
                    : [],
                'question_types' => is_array($pattern['question_types'] ?? null)
                    ? $pattern['question_types']
                    : [],
                'study_strategy' => trim((string) ($pattern['study_strategy'] ?? 'Focus on high-priority units first and review mistakes daily.')),
            ],
            'topics' => $topics,
        ];
    }
    /* END: normalizeCourseBlueprint */

    /* START: sanitizeMermaidDiagram - Ensures Mermaid output uses valid graph TD or mindmap header without markdown fences */
    private function sanitizeMermaidDiagram(string $diagram): string
    {
        $cleaned = trim($diagram);

        if (preg_match('/^```(?:mermaid)?\s*(.*?)\s*```$/is', $cleaned, $matches)) {
            $cleaned = trim($matches[1]);
        }

        $cleaned = str_replace("\r\n", "\n", $cleaned);

        if ($cleaned === '') {
            return "graph TD\n    A[\"Topic Overview\"] --> B[\"Core Concepts\"]\n    B --> C[\"Practice & Mastery\"]";
        }

        if (! preg_match('/^(graph\s+(?:TD|TB|LR)|mindmap)\b/i', $cleaned)) {
            return "graph TD\n    A[\"Key Concept\"] --> B[\"" . addslashes(mb_substr($cleaned, 0, 80)) . '"]';
        }

        return $cleaned;
    }
    /* END: sanitizeMermaidDiagram */
}
/* END: GeminiProfessorService */
