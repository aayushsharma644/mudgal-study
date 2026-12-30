<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseSource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Throwable;

/* START: CourseSourceController - Manages NotebookLM-style multi-source uploads, toggles, and deletion per course */
class CourseSourceController extends Controller
{
    /* START: index - List all sources belonging to a course */
    public function index(Request $request, Course $course): JsonResponse
    {
        abort_unless($course->user_id === $request->user()->id, 403);

        $sources = $course->sources()
            ->latest()
            ->get()
            ->map(fn (CourseSource $s) => $this->formatSource($s));

        return response()->json(['sources' => $sources]);
    }
    /* END: index */

    /* START: store - Add a PDF, TXT, Image, pasted notes, or URL/YouTube source to a course */
    public function store(Request $request, Course $course): JsonResponse
    {
        abort_unless($course->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'type' => ['required', 'string', Rule::in(array_keys(CourseSource::TYPES))],
            'title' => ['required', 'string', 'min:2', 'max:180'],
            'content_text' => ['nullable', 'string'],
            'source_url' => ['nullable', 'url', 'max:500'],
            'source_file' => ['nullable', 'file', 'mimes:pdf,txt,md,png,jpg,jpeg,webp', 'max:15360'],
        ]);

        $filePath = null;
        $extractedText = trim((string) ($validated['content_text'] ?? '')) ?: null;

        if ($request->hasFile('source_file')) {
            $file = $request->file('source_file');
            $filePath = $file->store("courses/{$course->user_id}/sources", 'local');

            $ext = strtolower($file->getClientOriginalExtension());
            if (in_array($ext, ['txt', 'md'], true)) {
                $extractedText = trim((string) file_get_contents($file->getRealPath())) ?: $extractedText;
            } elseif ($ext === 'pdf') {
                $extractedText = $this->extractPdfViaPython($file) ?? $extractedText;
            }
        }

        $source = $course->sources()->create([
            'type' => $validated['type'],
            'title' => trim($validated['title']),
            'file_path' => $filePath,
            'source_url' => $validated['source_url'] ?? null,
            'content_text' => $extractedText,
            'is_active' => true,
        ]);

        return response()->json([
            'message' => 'Source added to notebook.',
            'source' => $this->formatSource($source),
        ], 201);
    }
    /* END: store */

    /* START: toggle - Switch a source ON/OFF for AI grounding */
    public function toggle(Request $request, Course $course, CourseSource $source): JsonResponse
    {
        abort_unless($course->user_id === $request->user()->id && $source->course_id === $course->id, 403);

        $source->is_active = ! $source->is_active;
        $source->save();

        return response()->json([
            'source' => $this->formatSource($source),
        ]);
    }
    /* END: toggle */

    /* START: destroy - Remove a source and its uploaded file if present */
    public function destroy(Request $request, Course $course, CourseSource $source): JsonResponse
    {
        abort_unless($course->user_id === $request->user()->id && $source->course_id === $course->id, 403);

        if ($source->file_path && Storage::disk('local')->exists($source->file_path)) {
            Storage::disk('local')->delete($source->file_path);
        }

        $source->delete();

        return response()->json(['message' => 'Source removed.']);
    }
    /* END: destroy */

    /* START: extractPdfViaPython - Best-effort PDF text extraction via local FastAPI microservice */
    private function extractPdfViaPython($file): ?string
    {
        $baseUrl = rtrim((string) config('services.ai_service.url', env('AI_SERVICE_URL', 'http://127.0.0.1:8001')), '/');

        try {
            $response = Http::timeout(20)
                ->attach('file', file_get_contents($file->getRealPath()), $file->getClientOriginalName())
                ->post("{$baseUrl}/ai/extract-pdf");

            if ($response->successful()) {
                $text = trim((string) $response->json('text', ''));
                return $text !== '' ? $text : null;
            }
        } catch (Throwable) {
            return null;
        }

        return null;
    }
    /* END: extractPdfViaPython */

    /* START: formatSource - Clean JSON payload for the NotebookLM Sources pane */
    private function formatSource(CourseSource $source): array
    {
        return [
            'id' => $source->id,
            'type' => $source->type,
            'type_label' => $source->type_label,
            'title' => $source->title,
            'source_url' => $source->source_url,
            'has_file' => ! empty($source->file_path),
            'has_text' => ! empty($source->content_text),
            'is_active' => (bool) $source->is_active,
            'created_at' => $source->created_at?->diffForHumans(),
        ];
    }
    /* END: formatSource */
}
/* END: CourseSourceController */
