<?php

namespace App\Services;

use App\Enums\OrderKind;
use App\Enums\OrderStatus;
use App\Exceptions\ApiException;
use App\Models\Booklet;
use App\Models\BookletPurchase;
use App\Models\Course;
use App\Models\Order;
use App\Models\Topic;
use App\Models\TopicPurchase;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    public function __construct(
        private readonly OrderFulfillmentService $fulfillmentService,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     * @return array{order: Order, payment_required: bool}
     */
    public function create(User $user, array $data): array
    {
        return DB::transaction(function () use ($user, $data) {
            $kind = OrderKind::from($data['kind']);

            if ($kind === OrderKind::Course) {
                return $this->createCourseOrder($user, $data);
            }

            return $this->createBookletOrder($user, $data);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array{order: Order, payment_required: bool}
     */
    private function createCourseOrder(User $user, array $data): array
    {
        $course = Course::query()->where('slug', $data['course_slug'])->firstOrFail();
        $topicIds = $data['topic_ids'];

        $topics = Topic::query()
            ->where('course_id', $course->id)
            ->whereIn('id', $topicIds)
            ->get();

        if ($topics->count() !== count($topicIds)) {
            throw new ApiException('VALIDATION_ERROR', 'برخی موضوعات یافت نشدند.', 422);
        }

        $owned = TopicPurchase::query()
            ->where('user_id', $user->id)
            ->whereIn('topic_id', $topicIds)
            ->pluck('topic_id');

        if ($owned->isNotEmpty()) {
            throw new ApiException('ALREADY_OWNED', 'برخی موضوعات قبلاً خریداری شده‌اند.', 409);
        }

        $amount = $topics->sum('price_toman');

        $order = $this->makeOrder($user, OrderKind::Course, $amount, $course->slug, null);

        foreach ($topics as $topic) {
            $order->items()->create([
                'topic_id' => $topic->id,
                'title' => $topic->title,
                'price_toman' => $topic->price_toman,
            ]);
        }

        if ($amount === 0) {
            $this->fulfillmentService->fulfill($order->fresh('items.topic'));

            return ['order' => $order->fresh('items'), 'payment_required' => false];
        }

        return ['order' => $order->fresh('items'), 'payment_required' => true];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array{order: Order, payment_required: bool}
     */
    private function createBookletOrder(User $user, array $data): array
    {
        $booklet = Booklet::query()->where('slug', $data['booklet_slug'])->firstOrFail();

        if (BookletPurchase::query()->where('user_id', $user->id)->where('booklet_id', $booklet->id)->exists()) {
            throw new ApiException('ALREADY_OWNED', 'این جزوه قبلاً خریداری شده است.', 409);
        }

        $order = $this->makeOrder($user, OrderKind::Booklet, $booklet->price_toman, null, $booklet->slug);

        $order->items()->create([
            'booklet_id' => $booklet->id,
            'title' => $booklet->title,
            'price_toman' => $booklet->price_toman,
        ]);

        if ($booklet->price_toman === 0) {
            $this->fulfillmentService->fulfill($order->fresh('items.booklet'));

            return ['order' => $order->fresh('items'), 'payment_required' => false];
        }

        return ['order' => $order->fresh('items'), 'payment_required' => true];
    }

    private function makeOrder(User $user, OrderKind $kind, int $amount, ?string $courseSlug, ?string $bookletSlug): Order
    {
        $ttl = (int) config('milad_chem.orders.pending_ttl_minutes');

        return Order::query()->create([
            'public_id' => $this->generatePublicId(),
            'user_id' => $user->id,
            'kind' => $kind,
            'status' => OrderStatus::Pending,
            'amount_toman' => $amount,
            'course_slug' => $courseSlug,
            'booklet_slug' => $bookletSlug,
            'expires_at' => $amount > 0 ? now()->addMinutes($ttl) : null,
        ]);
    }

    public function generatePublicId(): string
    {
        $prefix = config('milad_chem.orders.public_id_prefix', 'ORD-');

        do {
            $id = $prefix.strtoupper(Str::random(6));
        } while (Order::query()->where('public_id', $id)->exists());

        return $id;
    }

    public function findForUser(User $user, string $id): Order
    {
        return Order::query()
            ->where('user_id', $user->id)
            ->where(function ($query) use ($id) {
                $query->where('public_id', $id)->orWhere('id', $id);
            })
            ->with('items')
            ->firstOrFail();
    }

    public function expirePending(): int
    {
        return Order::query()
            ->where('status', OrderStatus::Pending)
            ->where('expires_at', '<', now())
            ->update(['status' => OrderStatus::Expired]);
    }
}
