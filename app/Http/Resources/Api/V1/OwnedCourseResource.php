<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OwnedCourseResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'slug' => $this['slug'],
            'title' => $this['title'],
            'image' => $this['image'],
            'grade' => $this['grade'],
            'owned_topics' => collect($this['owned_topics'])->map(fn ($topic) => [
                'id' => $topic['id'],
                'title' => $topic['title'],
                'license_key' => $topic['license_key'],
                'purchased_at' => $topic['purchased_at'],
                'episodes' => EpisodeResource::collection(collect($topic['episodes'])),
            ]),
        ];
    }
}
