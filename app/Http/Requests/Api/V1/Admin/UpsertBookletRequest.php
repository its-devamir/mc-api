<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Enums\Grade;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpsertBookletRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'slug' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'string'],
            'grade' => ['nullable', Rule::enum(Grade::class)],
            'price_toman' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'preview_images' => ['nullable', 'array'],
            'preview_images.*' => ['string'],
        ];
    }
}
