<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->public_id,
            'kind' => $this->kind?->value,
            'status' => $this->status?->value,
            'amount_toman' => $this->amount_toman,
            'course_slug' => $this->course_slug,
            'booklet_slug' => $this->booklet_slug,
            'topic_ids' => $this->whenLoaded('items', fn () => $this->items->pluck('topic_id')->filter()->values()),
            'created_at' => $this->created_at?->toIso8601String(),
            'paid_at' => $this->paid_at?->toIso8601String(),
        ];
    }
}
