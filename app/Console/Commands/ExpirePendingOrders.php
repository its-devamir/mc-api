<?php

namespace App\Console\Commands;

use App\Services\OrderService;
use Illuminate\Console\Command;

class ExpirePendingOrders extends Command
{
    protected $signature = 'orders:expire-pending';

    protected $description = 'Mark expired pending orders as expired';

    public function handle(OrderService $orderService): int
    {
        $count = $orderService->expirePending();
        $this->info("Expired {$count} pending orders.");

        return self::SUCCESS;
    }
}
