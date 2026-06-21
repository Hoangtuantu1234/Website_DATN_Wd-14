<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;

class CourseRecommendationService
{
    public function getRecommendations(User $user, int $limit = 6): \Illuminate\Database\Eloquent\Collection
    {
        $enrolledCategoryIds = Enrollment::where('user_id', $user->id)
            ->join('courses', 'enrollments.course_id', '=', 'courses.id')
            ->pluck('courses.category_id')
            ->unique();

        $query = Course::where('status', 'published')
            ->whereNotIn('id', function ($q) use ($user) {
                $q->select('course_id')->from('enrollments')->where('user_id', $user->id);
            });

        if ($enrolledCategoryIds->isNotEmpty()) {
            $query->whereIn('category_id', $enrolledCategoryIds);
        }

        return $query->orderByDesc('rating_avg')->limit($limit)->get();
    }

    public function getRelatedCourses(Course $course, int $limit = 6): \Illuminate\Database\Eloquent\Collection
    {
        return Course::where('status', 'published')
            ->where('id', '!=', $course->id)
            ->where(function ($q) use ($course) {
                $q->where('category_id', $course->category_id)
                    ->orWhere('instructor_id', $course->instructor_id);
            })
            ->orderByDesc('rating_avg')
            ->limit($limit)
            ->get();
    }
}
