<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Episode;
use App\Models\Order;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function stats(): JsonResponse
    {
        $revenue = Order::query()
            ->where('status', OrderStatus::Paid)
            ->sum('amount_toman');

        return response()->json([
            'courses_count' => Course::query()->count(),
            'topics_count' => Topic::query()->count(),
            'episodes_count' => Episode::query()->count(),
            'users_count' => User::query()->count(),
            'revenue_toman' => (int) $revenue,
        ]);
    }
}
