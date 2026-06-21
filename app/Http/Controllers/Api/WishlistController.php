<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Models\Wishlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $items = Wishlist::where('user_id', $request->user()->id)
            ->with(['course.instructor:id,name,avatar', 'course.category:id,name'])
            ->orderByDesc('created_at')
            ->get();

        return $this->success($items);
    }

    public function toggle(Request $request): JsonResponse
    {
        $validated = $request->validate(['course_id' => 'required|exists:courses,id']);

        $existing = Wishlist::where('user_id', $request->user()->id)
            ->where('course_id', $validated['course_id'])
            ->first();

        if ($existing) {
            $existing->delete();

            return $this->success(['is_wishlisted' => false], 'Đã xóa khỏi yêu thích');
        }

        Wishlist::create([
            'user_id' => $request->user()->id,
            'course_id' => $validated['course_id'],
        ]);

        return $this->success(['is_wishlisted' => true], 'Đã thêm vào yêu thích', 201);
    }
}
