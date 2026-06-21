<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AiController;
use App\Http\Controllers\Api\AssignmentController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CertificateController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\DiscussionController;
use App\Http\Controllers\Api\InstructorController;
use App\Http\Controllers\Api\LearningController;
use App\Http\Controllers\Api\MiscController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\QuizController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\VideoNoteController;
use App\Http\Controllers\Api\WishlistController;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\EnsureUserIsInstructor;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // Auth-specific course routes (must be before courses/{course})
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('courses/recently-viewed', [CourseController::class, 'recentlyViewed']);
        Route::get('courses/recommendations', [CourseController::class, 'recommendations']);
    });

    // Public routes
    Route::get('categories', [MiscController::class, 'categories']);
    Route::get('courses', [CourseController::class, 'index']);
    Route::get('courses/featured', [CourseController::class, 'featured']);
    Route::get('courses/{course}', [CourseController::class, 'show']);
    Route::get('courses/{course}/reviews', [ReviewController::class, 'index']);
    Route::get('learning-paths', [MiscController::class, 'learningPaths']);
    Route::get('learning-paths/{learningPath}', [MiscController::class, 'showLearningPath']);
    Route::get('faqs', [MiscController::class, 'faqs']);
    Route::get('leaderboard', [MiscController::class, 'leaderboard']);
    Route::get('homepage', [AdminController::class, 'getHomepage']);

    // Auth routes
    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);
        Route::post('verify-2fa', [AuthController::class, 'verify2fa']);
        Route::post('social-login', [AuthController::class, 'socialLogin']);
        Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
        Route::post('reset-password', [AuthController::class, 'resetPassword']);
    });

    // Authenticated routes
    Route::middleware('auth:sanctum')->group(function () {

        // Auth & Profile
        Route::prefix('auth')->group(function () {
            Route::post('logout', [AuthController::class, 'logout']);
            Route::get('me', [AuthController::class, 'me']);
            Route::post('verify-email', [AuthController::class, 'verifyEmail']);
            Route::post('enable-2fa', [AuthController::class, 'enable2fa']);
            Route::post('disable-2fa', [AuthController::class, 'disable2fa']);
        });

        Route::prefix('profile')->group(function () {
            Route::get('/', [ProfileController::class, 'show']);
            Route::put('/', [ProfileController::class, 'update']);
            Route::post('change-password', [ProfileController::class, 'changePassword']);
        });

        // Courses (recently-viewed & recommendations registered above)
        Route::prefix('cart')->group(function () {
            Route::get('/', [CartController::class, 'index']);
            Route::post('add', [CartController::class, 'add']);
            Route::delete('remove/{courseId}', [CartController::class, 'remove']);
            Route::delete('clear', [CartController::class, 'clear']);
        });

        Route::prefix('payments')->group(function () {
            Route::post('checkout', [PaymentController::class, 'checkout']);
            Route::post('confirm/{order}', [PaymentController::class, 'confirmPayment']);
            Route::get('history', [PaymentController::class, 'history']);
            Route::post('apply-coupon', [PaymentController::class, 'applyCoupon']);
        });

        // Learning
        Route::prefix('learning')->group(function () {
            Route::get('my-courses', [LearningController::class, 'myCourses']);
            Route::get('courses/{courseId}/progress', [LearningController::class, 'progress']);
            Route::get('lessons/{lesson}', [LearningController::class, 'showLesson']);
            Route::post('lessons/{lesson}/progress', [LearningController::class, 'updateProgress']);
            Route::get('attachments/{attachmentId}/download', [LearningController::class, 'downloadAttachment']);
        });

        // Video Notes
        Route::prefix('notes')->group(function () {
            Route::get('lesson/{lessonId}', [VideoNoteController::class, 'index']);
            Route::post('/', [VideoNoteController::class, 'store']);
            Route::put('{videoNote}', [VideoNoteController::class, 'update']);
            Route::delete('{videoNote}', [VideoNoteController::class, 'destroy']);
        });

        // Quiz
        Route::prefix('quizzes')->group(function () {
            Route::get('{quiz}', [QuizController::class, 'show']);
            Route::post('{quiz}/start', [QuizController::class, 'start']);
            Route::post('{quiz}/submit', [QuizController::class, 'submit']);
        });

        // Reviews & Wishlist
        Route::post('courses/{course}/reviews', [ReviewController::class, 'store']);
        Route::post('reviews/{review}/reply', [ReviewController::class, 'reply']);
        Route::get('wishlist', [WishlistController::class, 'index']);
        Route::post('wishlist/toggle', [WishlistController::class, 'toggle']);

        // Discussions
        Route::get('discussions/lesson/{lessonId}', [DiscussionController::class, 'index']);
        Route::post('discussions', [DiscussionController::class, 'store']);
        Route::post('discussions/{discussion}/reply', [DiscussionController::class, 'reply']);

        // Assignments
        Route::post('assignments/{assignment}/submit', [AssignmentController::class, 'submit']);

        // Certificates
        Route::get('certificates', [CertificateController::class, 'index']);
        Route::get('certificates/{certificate}/download', [CertificateController::class, 'download']);

        // AI
        Route::prefix('ai')->group(function () {
            Route::post('chat', [AiController::class, 'chat']);
            Route::get('chat/history', [AiController::class, 'chatHistory']);
            Route::get('lessons/{lesson}/summarize', [AiController::class, 'summarize']);
        });

        // Notifications & Support
        Route::get('notifications', [MiscController::class, 'notifications']);
        Route::post('notifications/{id}/read', [MiscController::class, 'markNotificationRead']);
        Route::post('support/tickets', [MiscController::class, 'createTicket']);
        Route::get('support/tickets', [MiscController::class, 'myTickets']);
        Route::post('support/tickets/{ticket}/reply', [MiscController::class, 'replyTicket']);

        // Gamification & Community
        Route::get('badges', [MiscController::class, 'myBadges']);
        Route::get('study-groups/{courseId}', [MiscController::class, 'studyGroups']);
        Route::post('study-groups', [MiscController::class, 'createStudyGroup']);
        Route::post('study-groups/{studyGroup}/join', [MiscController::class, 'joinStudyGroup']);
        Route::get('live-sessions/{courseId}', [MiscController::class, 'liveSessions']);

        // Instructor routes
        Route::middleware(EnsureUserIsInstructor::class)->prefix('instructor')->group(function () {
            Route::get('courses', [InstructorController::class, 'myCourses']);
            Route::post('courses', [InstructorController::class, 'storeCourse']);
            Route::put('courses/{course}', [InstructorController::class, 'updateCourse']);
            Route::post('courses/{course}/submit', [InstructorController::class, 'submitForReview']);
            Route::post('courses/{course}/chapters', [InstructorController::class, 'storeChapter']);
            Route::post('chapters/{chapter}/lessons', [InstructorController::class, 'storeLesson']);
            Route::get('courses/{course}/students', [InstructorController::class, 'students']);
            Route::get('revenue', [InstructorController::class, 'revenue']);
            Route::get('assignments/{assignment}/submissions', [AssignmentController::class, 'submissions']);
            Route::post('submissions/{submission}/grade', [AssignmentController::class, 'grade']);
            Route::post('live-sessions', [MiscController::class, 'createLiveSession']);
        });

        // Admin routes
        Route::middleware(EnsureUserIsAdmin::class)->prefix('admin')->group(function () {
            Route::get('courses/pending', [AdminController::class, 'pendingCourses']);
            Route::post('courses/{course}/approve', [AdminController::class, 'approveCourse']);
            Route::post('courses/{course}/reject', [AdminController::class, 'rejectCourse']);
            Route::get('users', [AdminController::class, 'users']);
            Route::put('users/{user}', [AdminController::class, 'updateUser']);
            Route::get('stats/revenue', [AdminController::class, 'revenueStats']);
            Route::get('activity-logs', [AdminController::class, 'activityLogs']);
            Route::put('homepage', [AdminController::class, 'updateHomepage']);
            Route::post('push-notifications', [AdminController::class, 'sendPushNotification']);
        });
    });
});
