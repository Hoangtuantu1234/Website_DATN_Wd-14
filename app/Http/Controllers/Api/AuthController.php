<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Models\TwoFactorCode;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

class AuthController extends Controller
{
    use ApiResponse;

    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', PasswordRule::defaults()],
            'role' => 'sometimes|in:student,instructor',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'] ?? 'student',
        ]);

        event(new Registered($user));

        $token = $user->createToken('auth-token')->plainTextToken;

        ActivityLogService::log($user->id, 'register', User::class, $user->id, null, $request);

        return $this->success([
            'user' => $user,
            'token' => $token,
        ], 'Đăng ký thành công', 201);
    }

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return $this->error('Email hoặc mật khẩu không đúng', 401);
        }

        if (! $user->is_active) {
            return $this->error('Tài khoản đã bị khóa', 403);
        }

        if ($user->two_factor_enabled) {
            $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            TwoFactorCode::create([
                'user_id' => $user->id,
                'code' => $code,
                'expires_at' => now()->addMinutes(10),
            ]);

            return $this->success([
                'requires_2fa' => true,
                'user_id' => $user->id,
            ], 'Vui lòng nhập mã OTP đã gửi');
        }

        $token = $user->createToken('auth-token')->plainTextToken;

        ActivityLogService::log($user->id, 'login', User::class, $user->id, null, $request);

        return $this->success([
            'user' => $user,
            'token' => $token,
        ], 'Đăng nhập thành công');
    }

    public function verify2fa(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'code' => 'required|string|size:6',
        ]);

        $code = TwoFactorCode::where('user_id', $validated['user_id'])
            ->where('code', $validated['code'])
            ->where('used', false)
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (! $code) {
            return $this->error('Mã OTP không hợp lệ hoặc đã hết hạn', 401);
        }

        $code->update(['used' => true]);
        $user = User::findOrFail($validated['user_id']);
        $token = $user->createToken('auth-token')->plainTextToken;

        ActivityLogService::log($user->id, 'login_2fa', User::class, $user->id, null, $request);

        return $this->success(['user' => $user, 'token' => $token], 'Xác thực 2FA thành công');
    }

    public function socialLogin(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'provider' => 'required|in:google,facebook',
            'provider_id' => 'required|string',
            'email' => 'required|email',
            'name' => 'required|string',
        ]);

        $field = $validated['provider'].'_id';

        $user = User::where($field, $validated['provider_id'])
            ->orWhere('email', $validated['email'])
            ->first();

        if (! $user) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                $field => $validated['provider_id'],
                'email_verified_at' => now(),
                'role' => 'student',
            ]);
        } else {
            $user->update([$field => $validated['provider_id']]);
        }

        $token = $user->createToken('auth-token')->plainTextToken;

        ActivityLogService::log($user->id, 'social_login', User::class, $user->id, ['provider' => $validated['provider']], $request);

        return $this->success(['user' => $user, 'token' => $token], 'Đăng nhập thành công');
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        ActivityLogService::log($request->user()->id, 'logout', User::class, $request->user()->id, null, $request);

        return $this->success(null, 'Đăng xuất thành công');
    }

    public function forgotPassword(Request $request): JsonResponse
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? $this->success(null, 'Link đặt lại mật khẩu đã được gửi qua email')
            : $this->error('Không thể gửi email đặt lại mật khẩu', 400);
    }

    public function resetPassword(Request $request): JsonResponse
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => ['required', 'confirmed', PasswordRule::defaults()],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) use ($request) {
                $user->forceFill(['password' => Hash::make($password)])->save();
                ActivityLogService::log($user->id, 'reset_password', User::class, $user->id, null, $request);
            }
        );

        return $status === Password::PASSWORD_RESET
            ? $this->success(null, 'Đặt lại mật khẩu thành công')
            : $this->error('Không thể đặt lại mật khẩu', 400);
    }

    public function verifyEmail(Request $request): JsonResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return $this->success(null, 'Email đã được xác thực');
        }

        $request->user()->sendEmailVerificationNotification();

        return $this->success(null, 'Email xác thực đã được gửi');
    }

    public function enable2fa(Request $request): JsonResponse
    {
        $request->user()->update(['two_factor_enabled' => true]);

        return $this->success(null, 'Đã bật xác thực 2 lớp');
    }

    public function disable2fa(Request $request): JsonResponse
    {
        $request->user()->update(['two_factor_enabled' => false]);

        return $this->success(null, 'Đã tắt xác thực 2 lớp');
    }

    public function me(Request $request): JsonResponse
    {
        return $this->success($request->user());
    }
}
