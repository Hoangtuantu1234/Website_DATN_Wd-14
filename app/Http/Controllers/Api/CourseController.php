<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Models\Course;
use App\Models\RecentlyViewedCourse;
use App\Services\CourseRecommendationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $query = Course::with(['instructor:id,name,avatar', 'category:id,name,slug'])
            ->where('status', 'published');

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('instructor', fn ($iq) => $iq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($level = $request->get('level')) {
            $query->where('level', $level);
        }

        if ($categoryId = $request->get('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($minPrice = $request->get('min_price')) {
            $query->whereRaw('COALESCE(sale_price, price) >= ?', [$minPrice]);
        }

        if ($maxPrice = $request->get('max_price')) {
            $query->whereRaw('COALESCE(sale_price, price) <= ?', [$maxPrice]);
        }

        if ($minRating = $request->get('min_rating')) {
            $query->where('rating_avg', '>=', $minRating);
        }

        $sort = $request->get('sort', 'newest');
        match ($sort) {
            'price_asc' => $query->orderByRaw('COALESCE(sale_price, price) ASC'),
            'price_desc' => $query->orderByRaw('COALESCE(sale_price, price) DESC'),
            'rating' => $query->orderByDesc('rating_avg'),
            'popular' => $query->orderByDesc('enrollment_count'),
            default => $query->orderByDesc('published_at'),
        };

        return $this->paginated($query->paginate($request->get('per_page', 12)));
    }

    public function show(Request $request, Course $course): JsonResponse
    {
        if ($course->status !== 'published' && (! $request->user() || $request->user()->id !== $course->instructor_id)) {
            if (! $request->user()?->isAdmin()) {
                return $this->error('Khóa học không tồn tại hoặc chưa được xuất bản', 404);
            }
        }

        $course->load([
            'instructor:id,name,avatar,bio',
            'category:id,name,slug',
            'chapters.lessons' => fn ($q) => $q->select('id', 'chapter_id', 'title', 'type', 'duration_seconds', 'is_preview', 'sort_order'),
            'reviews.user:id,name,avatar',
        ]);

        if ($request->user()) {
            RecentlyViewedCourse::updateOrCreate(
                ['user_id' => $request->user()->id, 'course_id' => $course->id],
                ['viewed_at' => now()]
            );
        }

        $related = app(CourseRecommendationService::class)->getRelatedCourses($course);

        return $this->success([
            'course' => $course,
            'related_courses' => $related,
        ]);
    }

    public function recentlyViewed(Request $request): JsonResponse
    {
        $courses = RecentlyViewedCourse::where('user_id', $request->user()->id)
            ->with('course.instructor:id,name,avatar')
            ->orderByDesc('viewed_at')
            ->limit(10)
            ->get()
            ->pluck('course');

        return $this->success($courses);
    }

    public function recommendations(Request $request): JsonResponse
    {
        $courses = app(CourseRecommendationService::class)->getRecommendations($request->user());

        return $this->success($courses);
    }

    public function featured(): JsonResponse
    {
        $courses = Course::where('status', 'published')
            ->where('is_featured', true)
            ->with(['instructor:id,name,avatar', 'category:id,name'])
            ->limit(8)
            ->get();

        return $this->success($courses);
    }
}
