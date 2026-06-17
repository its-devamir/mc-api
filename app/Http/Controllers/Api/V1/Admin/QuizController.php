<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\UpsertQuizRequest;
use App\Http\Resources\Api\V1\AdminQuizResource;
use App\Models\Quiz;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class QuizController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return AdminQuizResource::collection(
            Quiz::query()->with('users')->orderByDesc('created_at')->get(),
        );
    }

    public function store(UpsertQuizRequest $request): JsonResponse
    {
        $data = $request->validated();
        $quiz = Quiz::query()->create([
            'title' => $data['title'],
            'url' => $data['url'],
            'start_at' => $data['start_at'],
            'end_at' => $data['end_at'],
        ]);
        $quiz->users()->sync($data['allowed_user_ids']);

        return (new AdminQuizResource($quiz->load('users')))->response()->setStatusCode(201);
    }

    public function update(UpsertQuizRequest $request, string $id): AdminQuizResource
    {
        $quiz = Quiz::query()->findOrFail($id);
        $data = $request->validated();

        $quiz->update([
            'title' => $data['title'],
            'url' => $data['url'],
            'start_at' => $data['start_at'],
            'end_at' => $data['end_at'],
        ]);
        $quiz->users()->sync($data['allowed_user_ids']);

        return new AdminQuizResource($quiz->fresh('users'));
    }

    public function destroy(string $id): JsonResponse
    {
        Quiz::query()->findOrFail($id)->delete();

        return response()->json(null, 204);
    }
}
