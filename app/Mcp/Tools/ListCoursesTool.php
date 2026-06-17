<?php

namespace App\Mcp\Tools;

use App\Models\Course;
use Illuminate\Json\Schema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[IsReadOnly]
class ListCoursesTool extends Tool
{
    protected string $description = 'List published chemistry courses with optional grade and course_type filters.';

    public function schema(JsonSchema $schema): array
    {
        return [
            'grade' => $schema->string()->description('Filter by grade: 10, 11, or 12'),
            'course_type' => $schema->string()->description('Filter by type: konkur, zero-to-hundred, jam-bandi, final-exam'),
        ];
    }

    public function handle(Request $request): Response
    {
        $query = Course::query()->orderBy('title');

        if ($grade = $request->get('grade')) {
            $query->where('grade', $grade);
        }

        if ($type = $request->get('course_type')) {
            $query->where('course_type', $type);
        }

        $courses = $query->get(['slug', 'title', 'grade', 'course_type', 'rating', 'duration']);

        return Response::json($courses->toArray());
    }
}
