<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TopicResource extends JsonResource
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
        $data = [
            'id' => $this->id,
            'title' => $this->title,
            'is_free' => $this->is_free,
            'price_toman' => $this->price_toman,
            'episodes' => EpisodeResource::collection($this->whenLoaded('episodes')),
        ];

        if ($this->ownedMap !== null) {
            $data['owned'] = $this->ownedMap[$this->id] ?? false;
        }

        return $data;
    }
}
