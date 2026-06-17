<?php

namespace App\Mcp\Tools;

use App\Models\Booklet;
use Illuminate\Json\Schema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[IsReadOnly]
class ListBookletsTool extends Tool
{
    protected string $description = 'List published chemistry booklets.';

    public function schema(JsonSchema $schema): array
    {
        return [
            'grade' => $schema->string()->description('Optional grade filter: 10, 11, or 12'),
        ];
    }

    public function handle(Request $request): Response
    {
        $query = Booklet::query()->orderBy('title');

        if ($grade = $request->get('grade')) {
            $query->where('grade', $grade);
        }

        $booklets = $query->get(['slug', 'title', 'grade', 'price_toman', 'description']);

        return Response::json($booklets->toArray());
    }
}
