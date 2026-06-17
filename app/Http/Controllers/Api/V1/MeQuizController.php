<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\StudentQuizResource;
use App\Models\Quiz;
use Illuminate\Http\Request;

class MeQuizController extends Controller
{
    public function index(Request $request)
    {
        $now = now();

        $quizzes = Quiz::query()
            ->whereHas('users', fn ($q) => $q->where('users.id', $request->user()->id))
            ->where('start_at', '<=', $now)
            ->where('end_at', '>=', $now)
            ->get();

        return StudentQuizResource::collection($quizzes);
    }
}
