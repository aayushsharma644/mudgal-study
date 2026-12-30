<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseChatMessage;
use App\Models\CourseStudioArtifact;
use App\Models\UserLearningProfile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rule;
use Throwable;

/* START: NotebookStudioController - Powers grounded source-cited Chat and full NotebookLM Studio generators */
class NotebookStudioController extends Controller
{
    public const STUDIO_TOOLS = [
        'audio_overview',
        'briefing_doc',
        'faq',
        'timeline',
        'mind_map',
        'study_guide',
        'books_videos',
    ];

    /* START: chat - Grounded Q&A over checked course_sources with [S1]/[S2] citation tags */
    public function chat(Request $request, Course $course): JsonResponse
    {
        abort_unless($course->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'question' => ['required', 'string', 'min:2', 'max:2000'],
            'source_ids' => ['nullable', 'array'],
            'source_ids.*' => ['integer'],
        ]);

        $profile = $request->user()->learningProfile;
        $sources = $this->resolveActiveSources($course, $validated['source_ids'] ?? null);

        $citations = [];
        $contextBlocks = [];
        foreach ($sources as $idx => $source) {
            $tag = 'S' . ($idx + 1);
            $citations[] = [
                'tag' => $tag,
                'id' => $source->id,
                'title' => $source->title,
                'type_label' => $source->type_label,
            ];
            $snippet = mb_substr(trim((string) ($source->content_text ?: $source->source_url ?: $source->title)), 0, 1200);
            $contextBlocks[] = "[{$tag}] {$source->title} ({$source->type_label}):\n{$snippet}";
        }

        $language = $profile?->preferred_language ?? 'Hinglish';
        $style = $profile?->learning_style_label ?? 'Visual Diagrams';
        $promptContext = implode("\n\n", $contextBlocks);

        $prompt = "You are Mudgal-Study, an expert AI Professor using Gap-Fill Hybrid Mode. "
            . "Use the student's uploaded sources below first (citing inline like [S1], [S2]), and generate ONLY missing concepts/examples concisely to keep study focused. "
            . "Explain clearly in {$language} while keeping technical terms in English. Learning style: {$style}.\n\n"
            . "Course: {$course->title}\n"
            . ($promptContext !== '' ? "Sources:\n{$promptContext}\n\n" : "No text sources attached yet; build the missing explanation concisely from standard syllabus knowledge and remind the student they can upload PDFs/links anytime.\n\n")
            . "Student Question: {$validated['question']}";

        $answer = $this->callGemini($profile, $prompt)
            ?? $this->fallbackChatAnswer($validated['question'], $citations, $language);

        $thoughts = count($citations) > 0
            ? 'Reviewed ' . count($citations) . ' active source(s) and wrote a grounded answer in ' . $language . '.'
            : 'No sources checked yet — answered from standard syllabus knowledge in ' . $language . '.';

        $course->chatMessages()->create([
            'user_id' => $request->user()->id,
            'role' => 'user',
            'content' => $validated['question'],
        ]);

        $aiMessage = $course->chatMessages()->create([
            'user_id' => $request->user()->id,
            'role' => 'ai',
            'content' => $answer,
            'citations' => $citations,
            'thoughts' => $thoughts,
        ]);

        return response()->json([
            'id' => $aiMessage->id,
            'answer' => $answer,
            'citations' => $citations,
            'thoughts' => $thoughts,
            'feedback' => null,
            'created_at' => $aiMessage->created_at?->format('g:i A'),
            'source_count' => count($citations),
        ]);
    }
    /* END: chat */

    /* START: generateStudioTool - Generate Audio Overview, Briefing Doc, FAQ, Timeline, Mind Map, or Study Guide */
    public function generateStudioTool(Request $request, Course $course, string $tool): JsonResponse
    {
        abort_unless($course->user_id === $request->user()->id, 403);
        abort_unless(in_array($tool, self::STUDIO_TOOLS, true), 404);

        $profile = $request->user()->learningProfile;
        $language = $profile?->preferred_language ?? 'Hinglish';
        $sources = $this->resolveActiveSources($course, $request->input('source_ids'));

        $sourceSummary = $sources->map(function ($s, $i) {
            $tag = 'S' . ($i + 1);
            $body = mb_substr(trim((string) ($s->content_text ?: $s->title)), 0, 900);
            return "[{$tag}] {$s->title}: {$body}";
        })->implode("\n\n");

        $instructions = match ($tool) {
            'audio_overview' => "Write an engaging, realistic 2-host podcast script ('Host A:' and 'Host B:') discussing the core exam concepts of \"{$course->title}\" in {$language} (technical terms in English). Keep each line short, natural, and crisp (8-12 exchanges total).",
            'briefing_doc' => "Create a crisp Briefing Doc for \"{$course->title}\" in {$language} (technical terms in English) with sections: Executive Summary, Key Exam Concepts, High-Yield Formulas/Facts, and Common Mistakes.",
            'faq' => "Generate 6 high-yield exam FAQ pairs (Q: / A:) for \"{$course->title}\" in {$language} (technical terms in English). Cite [S1], [S2] where applicable.",
            'timeline' => "Create a clear chronological / 7-day Study Timeline for \"{$course->title}\" in {$language}, ordering foundations first and high-priority revision + PYQs last.",
            'mind_map' => "Return ONLY valid Mermaid.js flowchart syntax starting with `graph TD` mapping the major concepts and relationships of \"{$course->title}\". Do not include markdown fences or extra prose.",
            'study_guide' => "Write a structured exam-ready Study Guide for \"{$course->title}\" in {$language} with bullet summaries, definitions, and a 5-point quick revision checklist.",
            'books_videos' => "For the exam/subject \"{$course->title}\" ({$language}, technical terms in English), recommend:\n1. **Standard Textbooks & Exact Chapters** (Book title, author, and exact chapter name/number mapped to each unit — only real, well-known books).\n2. **Recommended YouTube Channels & Search Queries** (for each key unit, give the best real channel type like NPTEL / Gate Smashers / Neso Academy and a direct clickable markdown link WITHOUT backticks, formatted exactly like: [Watch Topic Lecture](https://www.youtube.com/results?search_query=topic+lecture)). Never wrap markdown links in backticks or code blocks.\n3. **Exam-Clearing Study Order** (which chapters to finish first for maximum marks).",
        };

        $fullPrompt = $instructions . "\n\n"
            . ($sourceSummary !== '' ? "Grounded Sources:\n{$sourceSummary}" : "Use standard syllabus topics for {$course->title}.");

        $thinkingLevel = match ($tool) {
            'faq' => 'LOW',
            'mind_map' => 'HIGH',
            default => 'MEDIUM',
        };

        $output = $this->callGemini($profile, $fullPrompt, $thinkingLevel)
            ?? $this->fallbackStudioOutput($tool, $course, $sources);

        if ($tool === 'mind_map') {
            $output = trim(preg_replace('/^```(?:mermaid)?\s*|\s*```$/m', '', $output));
            if (! str_starts_with($output, 'graph') && ! str_starts_with($output, 'mindmap') && ! str_starts_with($output, 'flowchart')) {
                $output = $this->fallbackMindMap($course);
            }
        }

        $titleMap = [
            'audio_overview' => 'Audio Overview',
            'briefing_doc' => 'Briefing Doc',
            'faq' => 'Exam FAQs',
            'timeline' => '7-Day Study Plan',
            'mind_map' => 'Mind Map',
            'study_guide' => 'Study Guide',
            'books_videos' => 'Books & Videos',
        ];
        $artifactTitle = ($titleMap[$tool] ?? ucfirst(str_replace('_', ' ', $tool))) . ' · ' . mb_substr($course->title, 0, 60);

        $artifact = $course->studioArtifacts()->create([
            'user_id' => $request->user()->id,
            'tool_key' => $tool,
            'title' => $artifactTitle,
            'content' => $output,
            'source_count' => $sources->count(),
            'is_unread' => true,
        ]);

        return response()->json([
            'tool' => $tool,
            'content' => $output,
            'source_count' => $sources->count(),
            'generated_at' => now()->format('H:i'),
            'artifact' => [
                'id' => $artifact->id,
                'tool_key' => $artifact->tool_key,
                'title' => $artifact->title,
                'content' => $artifact->content,
                'source_count' => $artifact->source_count,
                'is_unread' => (bool) $artifact->is_unread,
                'created_at_human' => $artifact->created_at?->diffForHumans(null, true) . ' ago',
            ],
        ]);
    }
    /* END: generateStudioTool */

    /* START: saveNote - Persists "+ Create note" and "Save to note" directly into course_studio_artifacts */
    public function saveNote(Request $request, Course $course): JsonResponse
    {
        abort_unless($course->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'content' => ['required', 'string', 'min:1', 'max:30000'],
        ]);

        $title = trim((string) ($validated['title'] ?? ''));
        if ($title === '') {
            $firstLine = trim(strtok($validated['content'], "\n") ?: 'Saved Note');
            $title = mb_substr(preg_replace('/[#*_`]+/', '', $firstLine), 0, 80) ?: 'Saved Note';
        }

        $artifact = $course->studioArtifacts()->create([
            'user_id' => $request->user()->id,
            'tool_key' => 'notes',
            'title' => $title,
            'content' => $validated['content'],
            'source_count' => $course->sources()->where('is_active', true)->count(),
            'is_unread' => false,
        ]);

        return response()->json([
            'artifact' => [
                'id' => $artifact->id,
                'tool_key' => $artifact->tool_key,
                'title' => $artifact->title,
                'content' => $artifact->content,
                'source_count' => $artifact->source_count,
                'is_unread' => false,
                'created_at_human' => 'just now',
            ],
        ]);
    }
    /* END: saveNote */

    /* START: markArtifactRead - Clears unread blue dot when an artifact is opened */
    public function markArtifactRead(Request $request, Course $course, CourseStudioArtifact $artifact): JsonResponse
    {
        abort_unless($course->user_id === $request->user()->id && $artifact->course_id === $course->id, 403);
        $artifact->update(['is_unread' => false]);

        return response()->json(['ok' => true]);
    }
    /* END: markArtifactRead */

    /* START: deleteArtifact - Deletes a Studio artifact row from the DB */
    public function deleteArtifact(Request $request, Course $course, CourseStudioArtifact $artifact): JsonResponse
    {
        abort_unless($course->user_id === $request->user()->id && $artifact->course_id === $course->id, 403);
        $artifact->delete();

        return response()->json(['ok' => true]);
    }
    /* END: deleteArtifact */

    /* START: feedbackMessage - Saves thumbs up / down feedback on AI chat responses */
    public function feedbackMessage(Request $request, Course $course, CourseChatMessage $message): JsonResponse
    {
        abort_unless($course->user_id === $request->user()->id && $message->course_id === $course->id, 403);

        $validated = $request->validate([
            'feedback' => ['nullable', Rule::in(['up', 'down'])],
        ]);

        $next = ($message->feedback === ($validated['feedback'] ?? null)) ? null : ($validated['feedback'] ?? null);
        $message->update(['feedback' => $next]);

        return response()->json(['feedback' => $next]);
    }
    /* END: feedbackMessage */

    /* START: clearChat - Deletes persisted chat history for this notebook */
    public function clearChat(Request $request, Course $course): JsonResponse
    {
        abort_unless($course->user_id === $request->user()->id, 403);
        $course->chatMessages()->delete();

        return response()->json(['ok' => true]);
    }
    /* END: clearChat */

    /* START: resolveActiveSources - Fetch checked sources belonging to this course */
    private function resolveActiveSources(Course $course, ?array $sourceIds)
    {
        $query = $course->sources()->where('is_active', true);

        if (is_array($sourceIds) && count($sourceIds) > 0) {
            $query->whereIn('id', array_map('intval', $sourceIds));
        }

        return $query->limit(12)->get();
    }
    /* END: resolveActiveSources */

    /* START: callGemini - Direct Gemini REST call with local XAMPP CA bundle + fast fallback to gemini-3.5-flash-lite */
    private function callGemini(?UserLearningProfile $profile, string $prompt, string $thinkingLevel = 'MEDIUM'): ?string
    {
        $apiKey = trim((string) ($profile?->custom_gemini_key ?: config('services.gemini.api_key') ?: env('GEMINI_API_KEY', '')));
        if ($apiKey === '') {
            return null;
        }

        $primaryModel = (string) (config('services.gemini.model') ?: env('GEMINI_MODEL', 'gemini-3.8-flash'));
        $modelsToTry = array_values(array_unique([$primaryModel, 'gemini-3.5-flash-lite']));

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

        foreach ($modelsToTry as $idx => $modelName) {
            $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$modelName}:generateContent";
            $timeout = ($idx === 0 && count($modelsToTry) > 1) ? 12 : 35;

            try {
                $request = Http::withHeaders([
                    'x-goog-api-key' => $apiKey,
                ])->timeout($timeout);

                if ($verifyOption) {
                    $request = $request->withOptions(['verify' => $verifyOption]);
                }

                $response = $request->post($endpoint, [
                    'contents' => [
                        [
                            'role' => 'user',
                            'parts' => [['text' => $prompt]],
                        ],
                    ],
                    'generationConfig' => [
                        'thinkingConfig' => [
                            'thinkingLevel' => $thinkingLevel,
                        ],
                        'maxOutputTokens' => 1800,
                    ],
                ]);

                if ($response->successful()) {
                    $text = trim((string) data_get($response->json(), 'candidates.0.content.parts.0.text', ''));
                    if ($text !== '') {
                        return $text;
                    }
                }
            } catch (Throwable) {
                continue;
            }
        }

        return null;
    }
    /* END: callGemini */

    /* START: fallbackChatAnswer - Helpful message when GEMINI_API_KEY is not configured yet */
    private function fallbackChatAnswer(string $question, array $citations, string $language): string
    {
        $citeNote = count($citations) > 0
            ? 'Checked sources ready: ' . implode(', ', array_map(fn ($c) => "[{$c['tag']}] {$c['title']}", $citations)) . '.'
            : 'No sources checked yet — click "+ Add" in the left Sources pane to upload PDFs, notes, or links.';

        return "Live Gemini AI response requires `GEMINI_API_KEY` in `.env` (or your personal key in Settings).\n\n"
            . "Your question: \"{$question}\" ({$language})\n"
            . $citeNote;
    }
    /* END: fallbackChatAnswer */

    /* START: fallbackStudioOutput - Structured preview when GEMINI_API_KEY is not configured */
    private function fallbackStudioOutput(string $tool, Course $course, $sources): string
    {
        if ($tool === 'mind_map') {
            return $this->fallbackMindMap($course);
        }

        $sourceList = $sources->pluck('title')->take(5)->implode(', ') ?: 'No active sources yet';

        return match ($tool) {
            'audio_overview' => "Host A: Welcome to your Mudgal-Study Audio Overview for {$course->title}.\n"
                . "Host B: Add `GEMINI_API_KEY` in `.env` (or your own key in Settings) to generate a full AI podcast from: {$sourceList}.\n"
                . "Host A: You can already press Play to test the built-in browser voice reader!",
            'briefing_doc' => "Briefing Doc — {$course->title}\n\n"
                . "Active sources: {$sourceList}\n\n"
                . "Connect `GEMINI_API_KEY` in `.env` or Settings to auto-generate Executive Summary, Key Concepts, and Exam Traps from your checked sources.",
            'faq' => "Q: How do I generate exam FAQs from my notes?\n"
                . "A: Check your uploaded sources on the left pane, add `GEMINI_API_KEY` in `.env` or Settings, and click Generate FAQ again.",
            'timeline' => "7-Day Study Timeline — {$course->title}\n\n"
                . "Day 1-2: Core fundamentals from syllabus\n"
                . "Day 3-4: High-priority topics + diagrams\n"
                . "Day 5: Previous Year Questions (PYQs)\n"
                . "Day 6: Flashcards & weak-area quiz\n"
                . "Day 7: Full mock revision",
            default => "Study Guide — {$course->title}\n\n"
                . "Active sources: {$sourceList}\n"
                . "Add `GEMINI_API_KEY` in `.env` or Settings to generate a source-grounded guide.",
        };
    }
    /* END: fallbackStudioOutput */

    /* START: fallbackMindMap - Generates a valid Mermaid diagram from the course's real syllabus topics */
    private function fallbackMindMap(Course $course): string
    {
        $title = addslashes(mb_substr($course->title, 0, 36));
        $topics = $course->topics()->limit(6)->get();
        $lines = ["graph TD", "    Root[\"{$title}\"]"];

        foreach ($topics as $idx => $topic) {
            $id = 'T' . ($idx + 1);
            $label = addslashes(mb_substr($topic->topic_title, 0, 34));
            $lines[] = "    Root --> {$id}[\"{$label}\"]";
        }

        if ($topics->isEmpty()) {
            $lines[] = '    Root --> T1["Add Sources or Syllabus"]';
        }

        return implode("\n", $lines);
    }
    /* END: fallbackMindMap */
}
/* END: NotebookStudioController */
