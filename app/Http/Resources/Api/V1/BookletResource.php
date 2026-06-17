<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class BookletResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'title' => $this->title,
            'image' => $this->image,
            'grade' => $this->grade?->value,
            'price_toman' => $this->price_toman,
            'description' => $this->description,
            'preview_images' => $this->whenLoaded('previewImages', fn () => $this->previewImages->map(
                fn ($img) => Storage::disk('public')->url($img->image_path)
            )->values()),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
