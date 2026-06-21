<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Models\Certificate;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\UserPoint;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LearningController extends Controller
{
    use ApiResponse;

    public function myCourses(Request $request): JsonResponse
    {
        $enrollments = Enrollment::where('user_id', $request->user()->id)
            ->with(['course.instructor:id,name,avatar', 'course.category:id,name'])
            ->orderByDesc('updated_at')
            ->paginate(12);

        return $this->paginated($enrollments);
    }

    public function progress(Request $request, int $courseId): JsonResponse
    {
        $enrollment = Enrollment::where('user_id', $request->user()->id)
            ->where('course_id', $courseId)
            ->with('course.chapters.lessons')
            ->firstOrFail();

        $lessonIds = $enrollment->course->chapters
            ->flatMap(fn ($chapter) => $chapter->lessons->pluck('id'));

        $completedCount = LessonProgress::where('user_id', $request->user()->id)
            ->whereIn('lesson_id', $lessonIds)
            ->where('is_completed', true)
            ->count();

        $totalLessons = $lessonIds->count();
        $progressPercent = $totalLessons > 0 ? round(($completedCount / $totalLessons) * 100, 2) : 0;

        $enrollment->update(['progress_percent' => $progressPercent]);

        if ($progressPercent >= 100 && ! $enrollment->completed_at) {
            $enrollment->update(['completed_at' => now()]);
            $this->issueCertificate($request->user()->id, $courseId);
        }

        return $this->success([
            'enrollment' => $enrollment,
            'completed_lessons' => $completedCount,
            'total_lessons' => $totalLessons,
            'progress_percent' => $progressPercent,
        ]);
    }

    protected function issueCertificate(int $userId, int $courseId): void
    {
        Certificate::firstOrCreate(
            ['user_id' => $userId, 'course_id' => $courseId],
            [
                'certificate_code' => 'CERT-'.strtoupper(Str::random(10)),
                'issued_at' => now(),
            ]
        );

        UserPoint::create([
            'user_id' => $userId,
            'points' => 100,
            'reason' => 'Hoàn thành khóa học',
        ]);
    }

    public function showLesson(Request $request, Lesson $lesson): JsonResponse
    {
        $lesson->load([
            'chapter.course',
            'attachments',
            'subtitles',
            'quiz.questions.options',
            'assignment',
            'discussions.user:id,name,avatar',
            'discussions.replies.user:id,name,avatar',
        ]);

        $courseId = $lesson->chapter->course_id;

        if (! $lesson->is_preview) {
            $enrolled = Enrollment::where('user_id', $request->user()->id)
                ->where('course_id', $courseId)
                ->exists();

            if (! $enrolled) {
                return $this->error('Bạn cần đăng ký khóa học để xem bài giảng này', 403);
            }
        }

        $progress = LessonProgress::firstOrCreate(
            ['user_id' => $request->user()->id, 'lesson_id' => $lesson->id]
        );

        $notes = $lesson->videoNotes()
            ->where('user_id', $request->user()->id)
            ->orderBy('timestamp_seconds')
            ->get();

        return $this->success([
            'lesson' => $lesson,
            'progress' => $progress,
            'notes' => $notes,
        ]);
    }

    public function updateProgress(Request $request, Lesson $lesson): JsonResponse
    {
        $validated = $request->validate([
            'watched_seconds' => 'required|integer|min:0',
            'is_completed' => 'sometimes|boolean',
        ]);

        $progress = LessonProgress::updateOrCreate(
            ['user_id' => $request->user()->id, 'lesson_id' => $lesson->id],
            [
                'watched_seconds' => $validated['watched_seconds'],
                'is_completed' => $validated['is_completed'] ?? false,
                'completed_at' => ($validated['is_completed'] ?? false) ? now() : null,
            ]
        );

        if ($progress->is_completed) {
            UserPoint::create([
                'user_id' => $request->user()->id,
                'points' => 10,
                'reason' => 'Hoàn thành bài học',
            ]);
        }

        return $this->success($progress, 'Cập nhật tiến độ thành công');
    }

    public function downloadAttachment(Request $request, int $attachmentId): JsonResponse
    {
        $attachment = \App\Models\LessonAttachment::with('lesson.chapter.course')->findOrFail($attachmentId);
        $courseId = $attachment->lesson->chapter->course_id;

        $enrolled = Enrollment::where('user_id', $request->user()->id)
            ->where('course_id', $courseId)
            ->exists();

        if (! $enrolled && ! $attachment->lesson->is_preview) {
            return $this->error('Unauthorized', 403);
        }

        return $this->success([
            'download_url' => url('storage/'.$attachment->file_path),
            'title' => $attachment->title,
        ]);
    }
}
