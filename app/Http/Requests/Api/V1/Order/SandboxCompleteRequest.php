<?php

namespace App\Http\Requests\Api\V1\Order;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SandboxCompleteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) config('milad_chem.payment.sandbox');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(['success', 'failed', 'cancelled'])],
        ];
    }
}
