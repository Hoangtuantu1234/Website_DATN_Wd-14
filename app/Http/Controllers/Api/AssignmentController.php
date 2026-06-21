<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller
{
    use ApiResponse;

    public function submit(Request $request, Assignment $assignment): JsonResponse
    {
        $validated = $request->validate([
            'content' => 'nullable|string|max:10000',
            'file' => 'nullable|file|max:10240',
        ]);

        $data = [
            'assignment_id' => $assignment->id,
            'user_id' => $request->user()->id,
            'content' => $validated['content'] ?? null,
            'status' => 'submitted',
            'submitted_at' => now(),
        ];

        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('submissions', 'public');
        }

        $submission = Submission::updateOrCreate(
            ['assignment_id' => $assignment->id, 'user_id' => $request->user()->id],
            $data
        );

        return $this->success($submission, 'Nộp bài thành công', 201);
    }

    public function submissions(Request $request, Assignment $assignment): JsonResponse
    {
        $course = $assignment->lesson->chapter->course;

        if ($request->user()->id !== $course->instructor_id && ! $request->user()->isAdmin()) {
            return $this->error('Unauthorized', 403);
        }

        $submissions = Submission::where('assignment_id', $assignment->id)
            ->with('user:id,name,email,avatar')
            ->orderByDesc('submitted_at')
            ->paginate(20);

        return $this->paginated($submissions);
    }

    public function grade(Request $request, Submission $submission): JsonResponse
    {
        $course = $submission->assignment->lesson->chapter->course;

        if ($request->user()->id !== $course->instructor_id && ! $request->user()->isAdmin()) {
            return $this->error('Unauthorized', 403);
        }

        $validated = $request->validate([
            'score' => 'required|integer|min:0|max:'.$submission->assignment->max_score,
            'feedback' => 'nullable|string|max:5000',
        ]);

        $submission->update([
            ...$validated,
            'status' => 'graded',
            'graded_at' => now(),
        ]);

        return $this->success($submission->load('user:id,name'), 'Chấm điểm thành công');
    }
}
