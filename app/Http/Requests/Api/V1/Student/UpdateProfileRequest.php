<?php

namespace App\Http\Requests\Api\V1\Student;

use App\Enums\Grade;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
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
            'name' => ['sometimes', 'string', 'max:255'],
            'grade' => ['sometimes', 'nullable', Rule::enum(Grade::class)],
            'school_name' => ['sometimes', 'nullable', 'string', 'max:255'],
        ];
    }
}
