<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Models\Badge;
use App\Models\Faq;
use App\Models\LearningPath;
use App\Models\LiveSession;
use App\Models\StudyGroup;
use App\Models\StudyGroupMember;
use App\Models\SupportTicket;
use App\Models\SupportTicketMessage;
use App\Models\User;
use App\Models\UserBadge;
use App\Models\UserPoint;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MiscController extends Controller
{
    use ApiResponse;

    public function faqs(): JsonResponse
    {
        $faqs = Faq::where('is_active', true)->orderBy('sort_order')->get();

        return $this->success($faqs);
    }

    public function createTicket(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'priority' => 'sometimes|in:low,medium,high',
        ]);

        $ticket = SupportTicket::create([
            ...$validated,
            'ticket_code' => 'TKT-'.strtoupper(Str::random(8)),
            'user_id' => $request->user()->id,
        ]);

        return $this->success($ticket, 'Gửi ticket thành công', 201);
    }

    public function myTickets(Request $request): JsonResponse
    {
        $tickets = SupportTicket::where('user_id', $request->user()->id)
            ->with('messages')
            ->orderByDesc('created_at')
            ->paginate(10);

        return $this->paginated($tickets);
    }

    public function replyTicket(Request $request, SupportTicket $ticket): JsonResponse
    {
        if ($ticket->user_id !== $request->user()->id && ! $request->user()->isAdmin()) {
            return $this->error('Unauthorized', 403);
        }

        $validated = $request->validate(['message' => 'required|string|max:5000']);

        SupportTicketMessage::create([
            'support_ticket_id' => $ticket->id,
            'user_id' => $request->user()->id,
            'message' => $validated['message'],
            'is_staff' => $request->user()->isAdmin(),
        ]);

        return $this->success(null, 'Gửi phản hồi thành công');
    }

    public function notifications(Request $request): JsonResponse
    {
        $notifications = $request->user()->notifications()->paginate(20);

        return $this->paginated($notifications);
    }

    public function markNotificationRead(Request $request, string $id): JsonResponse
    {
        $notification = $request->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        return $this->success(null, 'Đã đánh dấu đã đọc');
    }

    public function learningPaths(): JsonResponse
    {
        $paths = LearningPath::with(['pathCourses.course.instructor:id,name'])->get();

        return $this->success($paths);
    }

    public function showLearningPath(LearningPath $learningPath): JsonResponse
    {
        $learningPath->load(['pathCourses.course.instructor:id,name,avatar', 'pathCourses.course.category:id,name']);

        return $this->success($learningPath);
    }

    public function leaderboard(): JsonResponse
    {
        $leaders = UserPoint::selectRaw('user_id, SUM(points) as total_points')
            ->groupBy('user_id')
            ->orderByDesc('total_points')
            ->limit(20)
            ->with('user:id,name,avatar')
            ->get();

        return $this->success($leaders);
    }

    public function myBadges(Request $request): JsonResponse
    {
        $badges = UserBadge::where('user_id', $request->user()->id)
            ->with('badge')
            ->orderByDesc('earned_at')
            ->get();

        return $this->success($badges);
    }

    public function studyGroups(int $courseId): JsonResponse
    {
        $groups = StudyGroup::where('course_id', $courseId)
            ->with(['creator:id,name,avatar', 'members'])
            ->withCount('members')
            ->get();

        return $this->success($groups);
    }

    public function joinStudyGroup(Request $request, StudyGroup $studyGroup): JsonResponse
    {
        if ($studyGroup->members()->count() >= $studyGroup->max_members) {
            return $this->error('Nhóm đã đầy', 422);
        }

        StudyGroupMember::firstOrCreate([
            'study_group_id' => $studyGroup->id,
            'user_id' => $request->user()->id,
        ]);

        return $this->success(null, 'Đã tham gia nhóm học tập');
    }

    public function createStudyGroup(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
        ]);

        $group = StudyGroup::create([
            ...$validated,
            'creator_id' => $request->user()->id,
        ]);

        StudyGroupMember::create([
            'study_group_id' => $group->id,
            'user_id' => $request->user()->id,
            'role' => 'moderator',
        ]);

        return $this->success($group, 'Tạo nhóm học tập thành công', 201);
    }

    public function liveSessions(int $courseId): JsonResponse
    {
        $sessions = LiveSession::where('course_id', $courseId)
            ->with('instructor:id,name,avatar')
            ->orderByDesc('scheduled_at')
            ->get();

        return $this->success($sessions);
    }

    public function createLiveSession(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'stream_url' => 'nullable|string',
            'scheduled_at' => 'required|date|after:now',
        ]);

        $session = LiveSession::create([
            ...$validated,
            'instructor_id' => $request->user()->id,
        ]);

        return $this->success($session, 'Tạo buổi livestream thành công', 201);
    }

    public function categories(): JsonResponse
    {
        return $this->success(\App\Models\Category::withCount('courses')->get());
    }
}
