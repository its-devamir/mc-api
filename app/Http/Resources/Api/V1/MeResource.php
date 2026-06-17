<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MeResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $profile = $this->relationLoaded('profile') ? $this->profile : null;

        return [
            'id' => $this->id,
            'phone' => $this->phone,
            'name' => $this->name,
            'role' => $this->role?->value,
            'profile' => [
                'name' => $this->name,
                'grade' => $profile?->grade?->value,
                'school_name' => $profile?->school_name,
            ],
        ];
    }
}
