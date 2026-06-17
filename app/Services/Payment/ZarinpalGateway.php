<?php

namespace App\Services\Payment;

use App\Models\Order;
use Illuminate\Support\Facades\Http;

class ZarinpalGateway implements PaymentGateway
{
    public function initiate(Order $order): string
    {
        $merchantId = config('milad_chem.payment.zarinpal.merchant_id');
        $sandbox = (bool) config('milad_chem.payment.zarinpal.sandbox');
        $baseUrl = $sandbox
            ? 'https://sandbox.zarinpal.com/pg/v4/payment'
            : 'https://api.zarinpal.com/pg/v4/payment';

        $callback = url('/api/v1/payments/callback/zarinpal');

        $response = Http::post("{$baseUrl}/request.json", [
            'merchant_id' => $merchantId,
            'amount' => $order->amount_toman * 10,
            'callback_url' => $callback,
            'description' => "Order {$order->public_id}",
        ]);

        $data = $response->json('data');

        if (! $data || ($response->json('errors') ?? null)) {
            throw new \RuntimeException('Zarinpal payment request failed.');
        }

        $authority = $data['authority'];
        $order->update(['payment_authority' => $authority]);

        $payBase = $sandbox
            ? 'https://sandbox.zarinpal.com/pg/StartPay/'
            : 'https://www.zarinpal.com/pg/StartPay/';

        return $payBase.$authority;
    }

    public function verify(Order $order, string $authority, ?string $status = null): bool
    {
        if ($status === 'NOK') {
            return false;
        }

        $merchantId = config('milad_chem.payment.zarinpal.merchant_id');
        $sandbox = (bool) config('milad_chem.payment.zarinpal.sandbox');
        $baseUrl = $sandbox
            ? 'https://sandbox.zarinpal.com/pg/v4/payment'
            : 'https://api.zarinpal.com/pg/v4/payment';

        $response = Http::post("{$baseUrl}/verify.json", [
            'merchant_id' => $merchantId,
            'amount' => $order->amount_toman * 10,
            'authority' => $authority,
        ]);

        $data = $response->json('data');

        if (! $data || ($data['code'] ?? null) !== 100) {
            return false;
        }

        $order->update(['payment_ref_id' => (string) ($data['ref_id'] ?? '')]);

        return true;
    }
}
