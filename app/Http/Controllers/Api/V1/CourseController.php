<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\CourseType;
use App\Enums\Grade;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\CourseDetailResource;
use App\Http\Resources\Api\V1\CourseResource;
use App\Models\Course;
use App\Models\TopicPurchase;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CourseController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Course::query()->orderBy('title');

        if ($grade = $request->query('grade')) {
            $query->where('grade', Grade::from($grade));
        }

        if ($type = $request->query('course_type')) {
            $query->where('course_type', CourseType::from($type));
        }

        $courses = $query->paginate(15);

        return CourseResource::collection($courses);
    }

    public function show(Request $request, string $slug): CourseDetailResource
    {
        $course = Course::query()
            ->where('slug', $slug)
            ->with(['detail', 'learnItems', 'faqs', 'tags', 'topics.episodes'])
            ->firstOrFail();

        $ownedMap = null;

        if ($user = $request->user()) {
            $ownedIds = TopicPurchase::query()
                ->where('user_id', $user->id)
                ->where('course_slug', $slug)
                ->pluck('topic_id')
                ->all();

            $ownedMap = $course->topics->mapWithKeys(
                fn ($topic) => [$topic->id => in_array($topic->id, $ownedIds, true)]
            )->all();
        }

        return new CourseDetailResource($course, $ownedMap);
    }
}
