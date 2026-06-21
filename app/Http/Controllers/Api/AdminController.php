<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Models\ActivityLog;
use App\Models\Course;
use App\Models\HomepageSetting;
use App\Models\Order;
use App\Models\PushNotification;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    use ApiResponse;

    public function pendingCourses(): JsonResponse
    {
        $courses = Course::where('status', 'pending')
            ->with(['instructor:id,name,email', 'category:id,name'])
            ->orderBy('created_at')
            ->paginate(15);

        return $this->paginated($courses);
    }

    public function approveCourse(Request $request, Course $course): JsonResponse
    {
        $course->update([
            'status' => 'published',
            'published_at' => now(),
            'rejection_reason' => null,
        ]);

        ActivityLogService::log($request->user()->id, 'approve_course', Course::class, $course->id, null, $request);

        return $this->success($course, 'Đã duyệt khóa học');
    }

    public function rejectCourse(Request $request, Course $course): JsonResponse
    {
        $validated = $request->validate(['reason' => 'required|string|max:1000']);

        $course->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['reason'],
        ]);

        ActivityLogService::log($request->user()->id, 'reject_course', Course::class, $course->id, null, $request);

        return $this->success($course, 'Đã từ chối khóa học');
    }

    public function users(Request $request): JsonResponse
    {
        $query = User::query();

        if ($role = $request->get('role')) {
            $query->where('role', $role);
        }

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return $this->paginated($query->orderByDesc('created_at')->paginate(20));
    }

    public function updateUser(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'role' => 'sometimes|in:student,instructor,admin',
            'is_active' => 'sometimes|boolean',
        ]);

        $user->update($validated);

        ActivityLogService::log($request->user()->id, 'update_user', User::class, $user->id, $validated, $request);

        return $this->success($user, 'Cập nhật người dùng thành công');
    }

    public function revenueStats(Request $request): JsonResponse
    {
        $year = $request->get('year', now()->year);

        $monthExpr = DB::connection()->getDriverName() === 'sqlite'
            ? "strftime('%m', created_at)"
            : 'MONTH(created_at)';

        $monthly = Order::where('status', 'paid')
            ->whereYear('created_at', $year)
            ->selectRaw("{$monthExpr} as month, SUM(total_amount) as total, COUNT(*) as count")
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $total = Order::where('status', 'paid')->sum('total_amount');

        return $this->success([
            'total_revenue' => $total,
            'monthly' => $monthly,
            'year' => $year,
        ]);
    }

    public function activityLogs(Request $request): JsonResponse
    {
        $logs = ActivityLog::with('user:id,name,email')
            ->orderByDesc('created_at')
            ->paginate(30);

        return $this->paginated($logs);
    }

    public function updateHomepage(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'banner' => 'nullable|array',
            'featured_course_ids' => 'nullable|array',
            'announcement' => 'nullable|string',
        ]);

        foreach ($validated as $key => $value) {
            HomepageSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return $this->success(null, 'Cập nhật trang chủ thành công');
    }

    public function getHomepage(): JsonResponse
    {
        $settings = HomepageSetting::pluck('value', 'key');

        return $this->success($settings);
    }

    public function sendPushNotification(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string|max:2000',
            'target' => 'required|in:all,students,instructors',
        ]);

        $notification = PushNotification::create([
            ...$validated,
            'created_by' => $request->user()->id,
            'sent_at' => now(),
        ]);

        $query = User::query();
        if ($validated['target'] === 'students') {
            $query->where('role', 'student');
        } elseif ($validated['target'] === 'instructors') {
            $query->where('role', 'instructor');
        }

        $query->chunk(100, function ($users) use ($notification) {
            foreach ($users as $user) {
                $user->notify(new \App\Notifications\PushAnnouncementNotification($notification));
            }
        });

        return $this->success($notification, 'Đã gửi thông báo', 201);
    }
}
