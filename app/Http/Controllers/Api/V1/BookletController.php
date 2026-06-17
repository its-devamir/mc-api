<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\Grade;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\BookletDetailResource;
use App\Http\Resources\Api\V1\BookletResource;
use App\Models\Booklet;
use App\Models\BookletPurchase;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BookletController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Booklet::query()->with('previewImages')->orderBy('title');

        if ($grade = $request->query('grade')) {
            $query->where('grade', Grade::from($grade));
        }

        return BookletResource::collection($query->get());
    }

    public function show(Request $request, string $slug): BookletDetailResource
    {
        $booklet = Booklet::query()->where('slug', $slug)->with('previewImages')->firstOrFail();

        $purchased = false;
        if ($user = $request->user()) {
            $purchased = BookletPurchase::query()
                ->where('user_id', $user->id)
                ->where('booklet_id', $booklet->id)
                ->exists();
        }

        return (new BookletDetailResource($booklet))->withPurchaseStatus($purchased);
    }

    public function download(Request $request, string $slug): StreamedResponse
    {
        if (! $request->hasValidSignature()) {
            abort(403);
        }

        $booklet = Booklet::query()->where('slug', $slug)->firstOrFail();

        if (! $booklet->pdf_path) {
            abort(404);
        }

        return response()->streamDownload(
            fn () => print (Storage::disk('local')->get($booklet->pdf_path)),
            basename($booklet->pdf_path),
            ['Content-Type' => 'application/pdf'],
        );
    }
}
