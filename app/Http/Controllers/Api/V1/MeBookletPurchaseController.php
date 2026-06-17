<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\BookletPurchaseResource;
use App\Models\BookletPurchase;
use Illuminate\Http\Request;

class MeBookletPurchaseController extends Controller
{
    public function index(Request $request)
    {
        $purchases = BookletPurchase::query()
            ->where('user_id', $request->user()->id)
            ->with('booklet')
            ->get();

        return BookletPurchaseResource::collection($purchases);
    }
}
