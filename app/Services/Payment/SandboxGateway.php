<?php

namespace App\Services\Payment;

use App\Models\Order;
use Illuminate\Support\Str;

class SandboxGateway implements PaymentGateway
{
    public function initiate(Order $order): string
    {
        $authority = 'SANDBOX-'.Str::upper(Str::random(12));
        $order->update(['payment_authority' => $authority]);

        $frontend = rtrim((string) config('milad_chem.frontend_url'), '/');

        return "{$frontend}/checkout/sandbox?orderId={$order->public_id}&authority={$authority}";
    }

    public function verify(Order $order, string $authority, ?string $status = null): bool
    {
        return $status !== 'NOK' && $order->payment_authority === $authority;
    }
}
