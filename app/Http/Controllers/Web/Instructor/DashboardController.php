<?php

namespace App\Http\Controllers\Web\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\OrderItem;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $courseIds = Course::where('instructor_id', $user->id)->pluck('id');

        $stats = [
            'courses' => $courseIds->count(),
            'published' => Course::where('instructor_id', $user->id)->where('status', 'published')->count(),
            'students' => Enrollment::whereIn('course_id', $courseIds)->distinct('user_id')->count('user_id'),
            'revenue' => OrderItem::whereIn('course_id', $courseIds)
                ->whereHas('order', fn ($q) => $q->where('status', 'paid'))
                ->sum('price'),
        ];

        $recentCourses = Course::where('instructor_id', $user->id)
            ->with('category:id,name')
            ->withCount('enrollments')
            ->orderByDesc('updated_at')
            ->limit(5)
            ->get();

        $recentStudents = Enrollment::whereIn('course_id', $courseIds)
            ->with(['user:id,name,email', 'course:id,title'])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('instructor.dashboard', compact('stats', 'recentCourses', 'recentStudents'));
    }
}
