<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    use ApiResponse;

    protected function getOrCreateCart(int $userId): Cart
    {
        return Cart::firstOrCreate(['user_id' => $userId]);
    }

    public function index(Request $request): JsonResponse
    {
        $cart = $this->getOrCreateCart($request->user()->id);
        $cart->load(['items.course.instructor:id,name']);

        $total = $cart->items->sum(fn ($item) => $item->course->effective_price);

        return $this->success([
            'cart' => $cart,
            'total' => $total,
        ]);
    }

    public function add(Request $request): JsonResponse
    {
        $validated = $request->validate(['course_id' => 'required|exists:courses,id']);

        $course = Course::findOrFail($validated['course_id']);

        if ($course->status !== 'published') {
            return $this->error('Khóa học chưa được xuất bản', 422);
        }

        $cart = $this->getOrCreateCart($request->user()->id);

        $exists = CartItem::where('cart_id', $cart->id)
            ->where('course_id', $validated['course_id'])
            ->exists();

        if ($exists) {
            return $this->error('Khóa học đã có trong giỏ hàng', 422);
        }

        CartItem::create([
            'cart_id' => $cart->id,
            'course_id' => $validated['course_id'],
        ]);

        return $this->success(null, 'Đã thêm vào giỏ hàng', 201);
    }

    public function remove(Request $request, int $courseId): JsonResponse
    {
        $cart = $this->getOrCreateCart($request->user()->id);

        CartItem::where('cart_id', $cart->id)->where('course_id', $courseId)->delete();

        return $this->success(null, 'Đã xóa khỏi giỏ hàng');
    }

    public function clear(Request $request): JsonResponse
    {
        $cart = $this->getOrCreateCart($request->user()->id);
        $cart->items()->delete();

        return $this->success(null, 'Đã xóa toàn bộ giỏ hàng');
    }
}
