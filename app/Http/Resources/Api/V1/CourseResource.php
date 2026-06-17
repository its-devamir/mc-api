<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'title' => $this->title,
            'short_title' => $this->short_title,
            'image' => $this->image,
            'grade' => $this->grade?->value,
            'course_type' => $this->course_type?->value,
            'rating' => (float) $this->rating,
            'duration' => $this->duration,
            'description' => $this->description,
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
