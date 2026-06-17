<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\URL;

class BookletPurchaseResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'booklet_slug' => $this->booklet->slug,
            'purchased_at' => $this->purchased_at?->toIso8601String(),
            'download_url' => $this->booklet->pdf_path
                ? URL::temporarySignedRoute('booklets.download', now()->addHour(), ['slug' => $this->booklet->slug])
                : null,
        ];
    }
}
