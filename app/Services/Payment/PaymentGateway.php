<?php

namespace App\Services\Payment;

use App\Models\Order;

interface PaymentGateway
{
    public function initiate(Order $order): string;

    public function verify(Order $order, string $authority, ?string $status = null): bool;
}
