<?php

namespace App\Http\Requests\Api\V1\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreChatMessageRequest extends FormRequest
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
            'from' => ['required', 'in:teacher'],
            'text' => ['nullable', 'string', 'required_without:file'],
            'file' => ['nullable', 'file', 'max:10240', 'required_without:text'],
        ];
    }
}
