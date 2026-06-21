<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Models\Discussion;
use App\Models\DiscussionReply;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DiscussionController extends Controller
{
    use ApiResponse;

    public function index(int $lessonId): JsonResponse
    {
        $discussions = Discussion::where('lesson_id', $lessonId)
            ->with(['user:id,name,avatar', 'replies.user:id,name,avatar'])
            ->orderByDesc('created_at')
            ->paginate(15);

        return $this->paginated($discussions);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'lesson_id' => 'required|exists:lessons,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string|max:5000',
        ]);

        $discussion = Discussion::create([
            ...$validated,
            'user_id' => $request->user()->id,
        ]);

        return $this->success($discussion->load('user:id,name,avatar'), 'Đặt câu hỏi thành công', 201);
    }

    public function reply(Request $request, Discussion $discussion): JsonResponse
    {
        $discussion->load('lesson.chapter.course');

        $validated = $request->validate(['content' => 'required|string|max:5000']);

        $isInstructor = $discussion->lesson->chapter->course->instructor_id === $request->user()->id;

        $reply = DiscussionReply::create([
            'discussion_id' => $discussion->id,
            'user_id' => $request->user()->id,
            'content' => $validated['content'],
            'is_instructor_answer' => $isInstructor,
        ]);

        if ($isInstructor) {
            $discussion->update(['is_resolved' => true]);
        }

        return $this->success($reply->load('user:id,name,avatar'), 'Trả lời thành công', 201);
    }
}
