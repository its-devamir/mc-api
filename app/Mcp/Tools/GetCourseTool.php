<?php

namespace App\Mcp\Tools;

use App\Models\Course;
use Illuminate\Json\Schema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[IsReadOnly]
class GetCourseTool extends Tool
{
    protected string $description = 'Get a course by slug with topics and episodes.';

    public function schema(JsonSchema $schema): array
    {
        return [
            'slug' => $schema->string()->description('Course slug')->required(),
        ];
    }

    public function handle(Request $request): Response
    {
        $request->validate(['slug' => 'required|string']);

        $course = Course::query()
            ->where('slug', $request->get('slug'))
            ->with(['topics.episodes', 'detail', 'tags'])
            ->first();

        if (! $course) {
            return Response::text('Course not found.');
        }

        return Response::json([
            'slug' => $course->slug,
            'title' => $course->title,
            'grade' => $course->grade?->value,
            'course_type' => $course->course_type?->value,
            'topics' => $course->topics->map(fn ($topic) => [
                'id' => $topic->id,
                'title' => $topic->title,
                'is_free' => $topic->is_free,
                'price_toman' => $topic->price_toman,
                'episodes' => $topic->episodes->map(fn ($ep) => [
                    'id' => $ep->id,
                    'title' => $ep->title,
                    'duration' => $ep->duration,
                    'price_toman' => $ep->price_toman,
                ]),
            ]),
        ]);
    }
}
