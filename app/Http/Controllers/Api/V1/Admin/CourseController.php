<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Actions\Admin\UpsertCourseAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\UpsertCourseRequest;
use App\Http\Resources\Api\V1\CourseDetailResource;
use App\Http\Resources\Api\V1\CourseResource;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CourseController extends Controller
{
    public function __construct(private readonly UpsertCourseAction $upsertCourse) {}

    public function index(): AnonymousResourceCollection
    {
        $courses = Course::query()->orderBy('title')->paginate(50);

        return CourseResource::collection($courses);
    }

    public function store(UpsertCourseRequest $request): JsonResponse
    {
        $course = $this->upsertCourse->execute(null, $request->validated());

        return (new CourseDetailResource($course))->response()->setStatusCode(201);
    }

    public function update(UpsertCourseRequest $request, string $slug): CourseDetailResource
    {
        $course = Course::query()->where('slug', $slug)->firstOrFail();
        $course = $this->upsertCourse->execute($course, $request->validated());

        return new CourseDetailResource($course);
    }

    public function destroy(string $slug): JsonResponse
    {
        Course::query()->where('slug', $slug)->firstOrFail()->delete();

        return response()->json(null, 204);
    }
}
