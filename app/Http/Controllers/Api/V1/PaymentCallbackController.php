<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderFulfillmentService;
use App\Services\Payment\PaymentGateway;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PaymentCallbackController extends Controller
{
    public function __construct(
        private readonly PaymentGateway $paymentGateway,
        private readonly OrderFulfillmentService $fulfillmentService,
    ) {}

    public function zarinpal(Request $request): RedirectResponse
    {
        $authority = (string) $request->query('Authority', '');
        $status = (string) $request->query('Status', '');

        $order = Order::query()->where('payment_authority', $authority)->first();
        $frontend = rtrim((string) config('milad_chem.frontend_url'), '/');

        if (! $order) {
            return redirect("{$frontend}/payment/result?status=failed");
        }

        if ($this->paymentGateway->verify($order, $authority, $status)) {
            $this->fulfillmentService->fulfill($order->fresh('items.topic', 'items.booklet'));

            return redirect("{$frontend}/payment/result?status=success&orderId={$order->public_id}");
        }

        $order->update(['status' => OrderStatus::Failed]);

        return redirect("{$frontend}/payment/result?status=failed&orderId={$order->public_id}");
    }
}
