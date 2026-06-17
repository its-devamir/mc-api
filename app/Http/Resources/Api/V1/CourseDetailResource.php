<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseDetailResource extends JsonResource
{
    /**
     * @param  array<string, bool>|null  $ownedMap
     */
    public function __construct($resource, private ?array $ownedMap = null)
    {
        parent::__construct($resource);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $detail = $this->relationLoaded('detail') ? $this->detail : null;

        return [
            ...(new CourseResource($this))->toArray($request),
            'topics' => $this->whenLoaded('topics', fn () => $this->topics->map(
                fn ($topic) => (new TopicResource($topic->loadMissing('episodes'), $this->ownedMap))->toArray($request)
            )),
            'intro_video_url' => $detail?->intro_video_url,
            'extended_description' => $detail?->extended_description,
            'learn_items' => $this->whenLoaded('learnItems', fn () => $this->learnItems->pluck('content')->values()),
            'faqs' => $this->whenLoaded('faqs', fn () => $this->faqs->map(fn ($faq) => [
                'question' => $faq->question,
                'answer' => $faq->answer,
            ])->values()),
            'instructor' => $detail ? [
                'name' => $detail->instructor_name,
                'role' => $detail->instructor_role,
                'avatar' => $detail->instructor_avatar,
            ] : null,
            'tags' => $this->whenLoaded('tags', fn () => $this->tags->pluck('tag')->values()),
        ];
    }
}
