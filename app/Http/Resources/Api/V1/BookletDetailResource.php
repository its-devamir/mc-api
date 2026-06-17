<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class BookletDetailResource extends BookletResource
{
    private bool $purchased = false;

    public function withPurchaseStatus(bool $purchased): self
    {
        $this->purchased = $purchased;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = parent::toArray($request);

        if ($this->purchased && $this->pdf_path) {
            $data['download_url'] = URL::temporarySignedRoute(
                'booklets.download',
                now()->addHour(),
                ['slug' => $this->slug],
            );
        }

        return $data;
    }
}
