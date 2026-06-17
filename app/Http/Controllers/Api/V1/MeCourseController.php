<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\OwnedCourseResource;
use App\Models\Course;
use App\Models\TopicPurchase;
use Illuminate\Http\Request;

class MeCourseController extends Controller
{
    public function index(Request $request)
    {
        $purchases = TopicPurchase::query()
            ->where('user_id', $request->user()->id)
            ->with(['topic.episodes'])
            ->get()
            ->groupBy('course_slug');

        $courses = Course::query()
            ->whereIn('slug', $purchases->keys())
            ->get()
            ->keyBy('slug');

        $data = $purchases->map(function ($group, $slug) use ($courses) {
            $course = $courses->get($slug);

            if (! $course) {
                return null;
            }

            return [
                'slug' => $course->slug,
                'title' => $course->title,
                'image' => $course->image,
                'grade' => $course->grade?->value,
                'owned_topics' => $group->map(fn ($purchase) => [
                    'id' => $purchase->topic_id,
                    'title' => $purchase->topic?->title,
                    'license_key' => $purchase->license_key,
                    'purchased_at' => $purchase->purchased_at?->toIso8601String(),
                    'episodes' => $purchase->topic?->episodes ?? collect(),
                ])->values()->all(),
            ];
        })->filter()->values();

        return OwnedCourseResource::collection($data);
    }
}
