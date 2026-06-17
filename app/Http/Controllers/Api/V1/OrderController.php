<?php

namespace App\Http\Controllers\Api\V1;

use App\Exceptions\ApiException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Order\CreateOrderRequest;
use App\Http\Requests\Api\V1\Order\SandboxCompleteRequest;
use App\Http\Resources\Api\V1\OrderResource;
use App\Services\OrderFulfillmentService;
use App\Services\OrderService;
use App\Services\Payment\PaymentGateway;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService,
        private readonly OrderFulfillmentService $fulfillmentService,
        private readonly PaymentGateway $paymentGateway,
    ) {}

    public function store(CreateOrderRequest $request): JsonResponse
    {
        $result = $this->orderService->create($request->user(), $request->validated());

        return response()->json([
            'order' => new OrderResource($result['order']),
            'payment_required' => $result['payment_required'],
        ], 201);
    }

    public function show(Request $request, string $id): OrderResource
    {
        $order = $this->orderService->findForUser($request->user(), $id);

        return new OrderResource($order);
    }

    public function pay(Request $request, string $id): JsonResponse
    {
        $order = $this->orderService->findForUser($request->user(), $id);
        $this->fulfillmentService->assertPayable($order);

        $paymentUrl = $this->paymentGateway->initiate($order);

        return response()->json(['payment_url' => $paymentUrl]);
    }

    public function sandboxComplete(SandboxCompleteRequest $request, string $id): OrderResource
    {
        if (! config('milad_chem.payment.sandbox')) {
            throw new ApiException('FORBIDDEN', 'حالت sandbox غیرفعال است.', 403);
        }

        $order = $this->orderService->findForUser($request->user(), $id);
        $this->fulfillmentService->assertPayable($order);

        match ($request->validated('status')) {
            'success' => $this->fulfillmentService->fulfill($order->fresh('items.topic', 'items.booklet')),
            'failed' => $this->fulfillmentService->markFailed($order),
            'cancelled' => $this->fulfillmentService->markCancelled($order),
        };

        return new OrderResource($order->fresh('items'));
    }
}
