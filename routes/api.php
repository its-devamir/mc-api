<?php

use App\Http\Controllers\Api\V1\Admin\BookletController as AdminBookletController;
use App\Http\Controllers\Api\V1\Admin\ChatController as AdminChatController;
use App\Http\Controllers\Api\V1\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Api\V1\Admin\DashboardController;
use App\Http\Controllers\Api\V1\Admin\QuizController as AdminQuizController;
use App\Http\Controllers\Api\V1\Admin\UserController as AdminUserController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BookletController;
use App\Http\Controllers\Api\V1\CourseController;
use App\Http\Controllers\Api\V1\HealthController;
use App\Http\Controllers\Api\V1\MeBookletPurchaseController;
use App\Http\Controllers\Api\V1\MeCourseController;
use App\Http\Controllers\Api\V1\MeQuizController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\PaymentCallbackController;
use App\Http\Controllers\Api\V1\ProfileController;
use App\Http\Middleware\OptionalSanctumAuth;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('health', HealthController::class);

    Route::prefix('auth')->group(function () {
        Route::post('otp/request', [AuthController::class, 'requestOtp']);
        Route::post('otp/verify', [AuthController::class, 'verifyOtp']);

        Route::middleware('auth:sanctum')->group(function () {
            Route::get('me', [AuthController::class, 'me']);
            Route::post('logout', [AuthController::class, 'logout']);
        });
    });

    Route::get('courses', [CourseController::class, 'index']);
    Route::get('courses/{slug}', [CourseController::class, 'show'])->middleware(OptionalSanctumAuth::class);

    Route::get('booklets', [BookletController::class, 'index']);
    Route::get('booklets/{slug}', [BookletController::class, 'show'])->middleware(OptionalSanctumAuth::class);
    Route::get('booklets/{slug}/download', [BookletController::class, 'download'])
        ->name('booklets.download');

    Route::get('payments/callback/zarinpal', [PaymentCallbackController::class, 'zarinpal']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('me/profile', [ProfileController::class, 'show']);
        Route::patch('me/profile', [ProfileController::class, 'update']);
        Route::get('me/courses', [MeCourseController::class, 'index']);
        Route::get('me/purchases/booklets', [MeBookletPurchaseController::class, 'index']);
        Route::get('me/quizzes', [MeQuizController::class, 'index']);

        Route::post('orders', [OrderController::class, 'store']);
        Route::get('orders/{id}', [OrderController::class, 'show']);
        Route::post('orders/{id}/pay', [OrderController::class, 'pay']);
        Route::post('orders/{id}/sandbox/complete', [OrderController::class, 'sandboxComplete']);
    });

    Route::prefix('admin')->middleware(['auth:sanctum', 'admin'])->group(function () {
        Route::get('dashboard/stats', [DashboardController::class, 'stats']);

        Route::get('courses', [AdminCourseController::class, 'index']);
        Route::post('courses', [AdminCourseController::class, 'store']);
        Route::put('courses/{slug}', [AdminCourseController::class, 'update']);
        Route::delete('courses/{slug}', [AdminCourseController::class, 'destroy']);

        Route::get('booklets', [AdminBookletController::class, 'index']);
        Route::post('booklets', [AdminBookletController::class, 'store']);
        Route::put('booklets/{slug}', [AdminBookletController::class, 'update']);
        Route::delete('booklets/{slug}', [AdminBookletController::class, 'destroy']);
        Route::post('booklets/{slug}/pdf', [AdminBookletController::class, 'uploadPdf']);

        Route::get('users', [AdminUserController::class, 'index']);
        Route::post('users', [AdminUserController::class, 'store']);
        Route::put('users/{id}', [AdminUserController::class, 'update']);
        Route::delete('users/{id}', [AdminUserController::class, 'destroy']);

        Route::get('users/{userId}/messages', [AdminChatController::class, 'index']);
        Route::post('users/{userId}/messages', [AdminChatController::class, 'store']);

        Route::get('quizzes', [AdminQuizController::class, 'index']);
        Route::post('quizzes', [AdminQuizController::class, 'store']);
        Route::put('quizzes/{id}', [AdminQuizController::class, 'update']);
        Route::delete('quizzes/{id}', [AdminQuizController::class, 'destroy']);
    });
});
