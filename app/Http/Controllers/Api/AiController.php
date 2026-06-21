<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Models\AiChatMessage;
use App\Models\AiSummary;
use App\Models\Lesson;
use App\Services\GeminiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AiController extends Controller
{
    use ApiResponse;

    public function chat(Request $request, GeminiService $gemini): JsonResponse
    {
        $validated = $request->validate([
            'message' => 'required|string|max:2000',
            'lesson_id' => 'nullable|exists:lessons,id',
        ]);

        $context = null;
        if (! empty($validated['lesson_id'])) {
            $lesson = Lesson::find($validated['lesson_id']);
            $context = $lesson?->content ?? $lesson?->title;
        }

        AiChatMessage::create([
            'user_id' => $request->user()->id,
            'lesson_id' => $validated['lesson_id'] ?? null,
            'role' => 'user',
            'content' => $validated['message'],
        ]);

        $response = $gemini->chat($validated['message'], $context);

        AiChatMessage::create([
            'user_id' => $request->user()->id,
            'lesson_id' => $validated['lesson_id'] ?? null,
            'role' => 'assistant',
            'content' => $response,
        ]);

        return $this->success(['reply' => $response]);
    }

    public function summarize(Request $request, Lesson $lesson, GeminiService $gemini): JsonResponse
    {
        $language = $request->get('language', 'vi');

        $existing = AiSummary::where('lesson_id', $lesson->id)->where('language', $language)->first();

        if ($existing) {
            return $this->success(['summary' => $existing->summary]);
        }

        $content = $lesson->content ?? $lesson->title;
        $summary = $gemini->summarize($content);

        AiSummary::create([
            'lesson_id' => $lesson->id,
            'summary' => $summary,
            'language' => $language,
        ]);

        return $this->success(['summary' => $summary]);
    }

    public function chatHistory(Request $request): JsonResponse
    {
        $messages = AiChatMessage::where('user_id', $request->user()->id)
            ->when($request->lesson_id, fn ($q) => $q->where('lesson_id', $request->lesson_id))
            ->orderBy('created_at')
            ->limit(50)
            ->get();

        return $this->success($messages);
    }
}
