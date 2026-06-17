<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Enums\CourseType;
use App\Enums\Grade;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpsertCourseRequest extends FormRequest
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
            'short_title' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'string'],
            'grade' => ['required', Rule::enum(Grade::class)],
            'course_type' => ['required', Rule::enum(CourseType::class)],
            'rating' => ['nullable', 'numeric'],
            'duration' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'intro_video_url' => ['nullable', 'string'],
            'extended_description' => ['nullable', 'string'],
            'learn_items' => ['nullable', 'array'],
            'learn_items.*' => ['string'],
            'faqs' => ['nullable', 'array'],
            'faqs.*.question' => ['required_with:faqs', 'string'],
            'faqs.*.answer' => ['required_with:faqs', 'string'],
            'instructor.name' => ['nullable', 'string'],
            'instructor.role' => ['nullable', 'string'],
            'instructor.avatar' => ['nullable', 'string'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['string'],
            'topics' => ['nullable', 'array'],
            'topics.*.id' => ['nullable', 'uuid'],
            'topics.*.title' => ['required_with:topics', 'string'],
            'topics.*.is_free' => ['nullable', 'boolean'],
            'topics.*.sort_order' => ['nullable', 'integer'],
            'topics.*.episodes' => ['nullable', 'array'],
            'topics.*.episodes.*.id' => ['nullable', 'uuid'],
            'topics.*.episodes.*.title' => ['required_with:topics.*.episodes', 'string'],
            'topics.*.episodes.*.duration' => ['nullable', 'string'],
            'topics.*.episodes.*.price_toman' => ['nullable', 'integer', 'min:0'],
            'topics.*.episodes.*.sort_order' => ['nullable', 'integer'],
        ];
    }
}
