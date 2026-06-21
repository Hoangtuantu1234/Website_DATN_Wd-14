<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Review;
use App\Models\ReviewReply;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    use ApiResponse;

    public function index(Course $course): JsonResponse
    {
        $reviews = Review::where('course_id', $course->id)
            ->with(['user:id,name,avatar', 'replies.user:id,name,avatar'])
            ->orderByDesc('created_at')
            ->paginate(10);

        return $this->paginated($reviews);
    }

    public function store(Request $request, Course $course): JsonResponse
    {
        $enrolled = Enrollment::where('user_id', $request->user()->id)
            ->where('course_id', $course->id)
            ->whereNotNull('completed_at')
            ->exists();

        if (! $enrolled) {
            $enrolled = Enrollment::where('user_id', $request->user()->id)
                ->where('course_id', $course->id)
                ->where('progress_percent', '>=', 50)
                ->exists();
        }

        if (! $enrolled) {
            return $this->error('Bạn cần học ít nhất 50% khóa học để đánh giá', 422);
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:2000',
        ]);

        $review = Review::updateOrCreate(
            ['user_id' => $request->user()->id, 'course_id' => $course->id],
            $validated
        );

        $this->updateCourseRating($course);

        return $this->success($review->load('user:id,name,avatar'), 'Đánh giá thành công', 201);
    }

    protected function updateCourseRating(Course $course): void
    {
        $stats = Review::where('course_id', $course->id)
            ->selectRaw('AVG(rating) as avg, COUNT(*) as count')
            ->first();

        $course->update([
            'rating_avg' => round($stats->avg ?? 0, 2),
            'rating_count' => $stats->count ?? 0,
        ]);
    }

    public function reply(Request $request, Review $review): JsonResponse
    {
        $course = $review->course;

        if ($request->user()->id !== $course->instructor_id && ! $request->user()->isAdmin()) {
            return $this->error('Chỉ giảng viên mới có thể trả lời đánh giá', 403);
        }

        $validated = $request->validate(['content' => 'required|string|max:2000']);

        $reply = ReviewReply::create([
            'review_id' => $review->id,
            'user_id' => $request->user()->id,
            'content' => $validated['content'],
        ]);

        return $this->success($reply->load('user:id,name,avatar'), 'Trả lời thành công', 201);
    }
}
