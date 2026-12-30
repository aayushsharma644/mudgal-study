<?php

namespace App\Http\Controllers;

use App\Models\CourseContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Throwable;

/* START: CourseContextController - Manages saving, PDF/TXT extraction, activating, and deleting Exam & Subject AI contexts */
class CourseContextController extends Controller
{
    /* START: index - Return all saved contexts for the authenticated user plus the active context */
    public function index(Request $request): JsonResponse
    {
        $contexts = CourseContext::where('user_id', $request->user()->id)
            ->orderByDesc('is_active')
            ->latest('updated_at')
            ->get(['id', 'exam_name', 'subject_name', 'syllabus_text', 'pyq_text', 'is_active', 'updated_at']);

        return response()->json([
            'contexts' => $contexts,
            'active' => $contexts->firstWhere('is_active', true),
        ]);
    }
    /* END: index */

    /* START: store - Create or update a context, extracting text from optional PDF/TXT uploads */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['nullable', 'integer'],
            'exam_name' => ['required', 'string', 'min:2', 'max:160'],
            'subject_name' => ['required', 'string', 'min:2', 'max:160'],
            'syllabus_text' => ['nullable', 'string'],
            'pyq_text' => ['nullable', 'string'],
            'syllabus_file' => ['nullable', 'file', 'mimes:pdf,txt', 'max:15360'],
            'pyq_file' => ['nullable', 'file', 'mimes:pdf,txt', 'max:15360'],
        ]);

        $userId = $request->user()->id;

        $syllabusText = trim((string) ($validated['syllabus_text'] ?? ''));
        if ($request->hasFile('syllabus_file')) {
            $extracted = $this->extractUploadedText($request->file('syllabus_file'));
            $syllabusText = $syllabusText !== '' ? "{$syllabusText}\n\n{$extracted}" : $extracted;
        }

        $pyqText = trim((string) ($validated['pyq_text'] ?? ''));
        if ($request->hasFile('pyq_file')) {
            $extracted = $this->extractUploadedText($request->file('pyq_file'));
            $pyqText = $pyqText !== '' ? "{$pyqText}\n\n{$extracted}" : $extracted;
        }

        $context = DB::transaction(function () use ($userId, $validated, $syllabusText, $pyqText) {
            CourseContext::where('user_id', $userId)->update(['is_active' => false]);

            if (! empty($validated['id'])) {
                $existing = CourseContext::where('id', $validated['id'])
                    ->where('user_id', $userId)
                    ->firstOrFail();

                $existing->update([
                    'exam_name' => trim($validated['exam_name']),
                    'subject_name' => trim($validated['subject_name']),
                    'syllabus_text' => $syllabusText !== '' ? $syllabusText : $existing->syllabus_text,
                    'pyq_text' => $pyqText !== '' ? $pyqText : $existing->pyq_text,
                    'is_active' => true,
                ]);

                return $existing->fresh();
            }

            return CourseContext::create([
                'user_id' => $userId,
                'exam_name' => trim($validated['exam_name']),
                'subject_name' => trim($validated['subject_name']),
                'syllabus_text' => $syllabusText ?: null,
                'pyq_text' => $pyqText ?: null,
                'is_active' => true,
            ]);
        });

        return response()->json([
            'message' => 'Course & Exam context saved and activated.',
            'context' => $context,
        ]);
    }
    /* END: store */

    /* START: activate - Switch the active CourseContext so all AI calls use it automatically */
    public function activate(Request $request, CourseContext $context): JsonResponse
    {
        abort_unless($context->user_id === $request->user()->id, 403);

        DB::transaction(function () use ($request, $context) {
            CourseContext::where('user_id', $request->user()->id)->update(['is_active' => false]);
            $context->update(['is_active' => true]);
        });

        return response()->json([
            'message' => "Switched active context to {$context->exam_name} · {$context->subject_name}.",
            'context' => $context->fresh(),
        ]);
    }
    /* END: activate */

    /* START: destroy - Delete an owned CourseContext */
    public function destroy(Request $request, CourseContext $context): JsonResponse
    {
        abort_unless($context->user_id === $request->user()->id, 403);
        $context->delete();

        return response()->json([
            'message' => 'Course context removed.',
        ]);
    }
    /* END: destroy */

    /* START: extractUploadedText - Reads .txt directly or forwards .pdf to Python FastAPI /ai/extract-pdf */
    private function extractUploadedText(UploadedFile $file): string
    {
        $ext = strtolower($file->getClientOriginalExtension());

        if ($ext === 'txt') {
            return trim((string) file_get_contents($file->getRealPath()));
        }

        $aiUrl = rtrim((string) config('services.ai_service.url', 'http://127.0.0.1:8001'), '/');

        try {
            $response = Http::timeout(30)
                ->attach('file', file_get_contents($file->getRealPath()), $file->getClientOriginalName())
                ->post("{$aiUrl}/ai/extract-pdf");

            if ($response->successful()) {
                return trim((string) data_get($response->json(), 'text', ''));
            }
        } catch (Throwable) {
            // Leave empty if Python extraction service is temporarily offline
        }

        return '';
    }
    /* END: extractUploadedText */
}
/* END: CourseContextController */
