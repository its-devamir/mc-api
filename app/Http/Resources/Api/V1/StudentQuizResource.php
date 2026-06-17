<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentQuizResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $now = now();
        $status = 'upcoming';

        if ($now->gte($this->start_at) && $now->lte($this->end_at)) {
            $status = 'active';
        } elseif ($now->gt($this->end_at)) {
            $status = 'ended';
        }

        return [
            'id' => $this->id,
            'title' => $this->title,
            'url' => $this->url,
            'start_at' => $this->start_at?->toIso8601String(),
            'end_at' => $this->end_at?->toIso8601String(),
            'status' => $status,
        ];
    }
}
