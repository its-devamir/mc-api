<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Actions\Admin\UpsertBookletAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\UploadBookletPdfRequest;
use App\Http\Requests\Api\V1\Admin\UpsertBookletRequest;
use App\Http\Resources\Api\V1\BookletDetailResource;
use App\Http\Resources\Api\V1\BookletResource;
use App\Models\Booklet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BookletController extends Controller
{
    public function __construct(private readonly UpsertBookletAction $upsertBooklet) {}

    public function index(): AnonymousResourceCollection
    {
        return BookletResource::collection(Booklet::query()->with('previewImages')->orderBy('title')->get());
    }

    public function store(UpsertBookletRequest $request): JsonResponse
    {
        $booklet = $this->upsertBooklet->execute(null, $request->validated());

        return (new BookletDetailResource($booklet))->response()->setStatusCode(201);
    }

    public function update(UpsertBookletRequest $request, string $slug): BookletDetailResource
    {
        $booklet = Booklet::query()->where('slug', $slug)->firstOrFail();
        $booklet = $this->upsertBooklet->execute($booklet, $request->validated());

        return new BookletDetailResource($booklet);
    }

    public function destroy(string $slug): JsonResponse
    {
        Booklet::query()->where('slug', $slug)->firstOrFail()->delete();

        return response()->json(null, 204);
    }

    public function uploadPdf(UploadBookletPdfRequest $request, string $slug): JsonResponse
    {
        $booklet = Booklet::query()->where('slug', $slug)->firstOrFail();
        $path = $request->file('file')->store("booklets/{$booklet->slug}", 'local');
        $booklet->update(['pdf_path' => $path]);

        return response()->json(['message' => 'PDF uploaded.']);
    }
}
