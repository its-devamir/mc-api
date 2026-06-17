<?php

namespace App\Services;

use App\Enums\OrderKind;
use App\Enums\OrderStatus;
use App\Exceptions\ApiException;
use App\Models\BookletPurchase;
use App\Models\Order;
use App\Models\TopicPurchase;
use Illuminate\Support\Facades\DB;

class OrderFulfillmentService
{
    public function __construct(
        private readonly LicenseKeyGenerator $licenseKeyGenerator,
    ) {}

    public function fulfill(Order $order): void
    {
        if ($order->isPaid()) {
            return;
        }

        DB::transaction(function () use ($order) {
            $order->refresh();

            if ($order->status !== OrderStatus::Pending) {
                return;
            }

            if ($order->kind === OrderKind::Course) {
                $this->fulfillCourse($order);
            } else {
                $this->fulfillBooklet($order);
            }

            $order->update([
                'status' => OrderStatus::Paid,
                'paid_at' => now(),
            ]);
        });
    }

    public function markFailed(Order $order): void
    {
        if ($order->isPending()) {
            $order->update(['status' => OrderStatus::Failed]);
        }
    }

    public function markCancelled(Order $order): void
    {
        if ($order->isPending()) {
            $order->update(['status' => OrderStatus::Cancelled]);
        }
    }

    private function fulfillCourse(Order $order): void
    {
        foreach ($order->items as $item) {
            if (! $item->topic_id) {
                continue;
            }

            $topic = $item->topic ?? $item->topic()->first();

            if (! $topic) {
                continue;
            }

            if (TopicPurchase::query()->where('user_id', $order->user_id)->where('topic_id', $topic->id)->exists()) {
                continue;
            }

            TopicPurchase::query()->create([
                'user_id' => $order->user_id,
                'course_slug' => $order->course_slug,
                'topic_id' => $topic->id,
                'license_key' => $this->licenseKeyGenerator->generate($topic->is_free),
                'order_id' => $order->id,
                'purchased_at' => now(),
            ]);
        }
    }

    private function fulfillBooklet(Order $order): void
    {
        foreach ($order->items as $item) {
            if (! $item->booklet_id) {
                continue;
            }

            if (BookletPurchase::query()->where('user_id', $order->user_id)->where('booklet_id', $item->booklet_id)->exists()) {
                continue;
            }

            BookletPurchase::query()->create([
                'user_id' => $order->user_id,
                'booklet_id' => $item->booklet_id,
                'order_id' => $order->id,
                'purchased_at' => now(),
            ]);
        }
    }

    public function assertPayable(Order $order): void
    {
        if ($order->status === OrderStatus::Expired) {
            throw new ApiException('ORDER_EXPIRED', 'سفارش منقضی شده است.', 422);
        }

        if (! $order->isPending()) {
            throw new ApiException('ORDER_NOT_PAYABLE', 'سفارش قابل پرداخت نیست.', 422);
        }

        if ($order->amount_toman <= 0) {
            throw new ApiException('ORDER_NOT_PAYABLE', 'این سفارش نیازی به پرداخت ندارد.', 422);
        }
    }
}
