<?php

namespace App\Http\Requests\Api\V1\Order;

use App\Enums\OrderKind;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateOrderRequest extends FormRequest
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
            'kind' => ['required', Rule::enum(OrderKind::class)],
            'course_slug' => ['required_if:kind,course', 'string'],
            'topic_ids' => ['required_if:kind,course', 'array', 'min:1'],
            'topic_ids.*' => ['uuid'],
            'booklet_slug' => ['required_if:kind,booklet', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kind.required' => 'نوع سفارش الزامی است.',
            'topic_ids.required_if' => 'انتخاب حداقل یک موضوع الزامی است.',
            'booklet_slug.required_if' => 'انتخاب جزوه الزامی است.',
        ];
    }
}
