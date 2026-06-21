<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Models\VideoNote;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VideoNoteController extends Controller
{
    use ApiResponse;

    public function index(Request $request, int $lessonId): JsonResponse
    {
        $notes = VideoNote::where('user_id', $request->user()->id)
            ->where('lesson_id', $lessonId)
            ->orderBy('timestamp_seconds')
            ->get();

        return $this->success($notes);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'lesson_id' => 'required|exists:lessons,id',
            'timestamp_seconds' => 'required|integer|min:0',
            'content' => 'required|string|max:2000',
        ]);

        $note = VideoNote::create([
            ...$validated,
            'user_id' => $request->user()->id,
        ]);

        return $this->success($note, 'Đã lưu ghi chú', 201);
    }

    public function update(Request $request, VideoNote $videoNote): JsonResponse
    {
        if ($videoNote->user_id !== $request->user()->id) {
            return $this->error('Unauthorized', 403);
        }

        $validated = $request->validate([
            'content' => 'required|string|max:2000',
            'timestamp_seconds' => 'sometimes|integer|min:0',
        ]);

        $videoNote->update($validated);

        return $this->success($videoNote, 'Cập nhật ghi chú thành công');
    }

    public function destroy(Request $request, VideoNote $videoNote): JsonResponse
    {
        if ($videoNote->user_id !== $request->user()->id) {
            return $this->error('Unauthorized', 403);
        }

        $videoNote->delete();

        return $this->success(null, 'Đã xóa ghi chú');
    }
}
