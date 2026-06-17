<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Course;
use App\Models\Topic;
use App\Models\TopicPurchase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['milad_chem.payment.sandbox' => true]);
    }

    public function test_sandbox_payment_end_to_end(): void
    {
        $user = User::factory()->create();
        $user->profile()->create();

        $course = Course::query()->create([
            'slug' => 'g10-konkur',
            'title' => 'شیمی دهم کنکور',
            'grade' => '10',
            'course_type' => 'konkur',
            'rating' => 4.5,
        ]);

        $topic = Topic::query()->create([
            'course_id' => $course->id,
            'title' => 'فصل ۲',
            'is_free' => false,
            'sort_order' => 0,
        ]);

        $topic->episodes()->createMany([
            ['title' => 'قسمت ۱', 'duration' => '۱۵:۰۰', 'price_toman' => 150000, 'sort_order' => 0],
            ['title' => 'قسمت ۲', 'duration' => '۱۵:۰۰', 'price_toman' => 150000, 'sort_order' => 1],
        ]);
        $topic->load('episodes');
        $topic->save();

        Sanctum::actingAs($user);

        $create = $this->postJson('/api/v1/orders', [
            'kind' => 'course',
            'course_slug' => $course->slug,
            'topic_ids' => [$topic->id],
        ]);

        $create->assertCreated()
            ->assertJsonPath('payment_required', true);

        $publicId = $create->json('order.id');

        $pay = $this->postJson("/api/v1/orders/{$publicId}/pay");
        $pay->assertOk()->assertJsonStructure(['payment_url']);

        $complete = $this->postJson("/api/v1/orders/{$publicId}/sandbox/complete", [
            'status' => 'success',
        ]);

        $complete->assertOk()
            ->assertJsonPath('data.status', OrderStatus::Paid->value);

        $this->assertDatabaseHas('topic_purchases', [
            'user_id' => $user->id,
            'topic_id' => $topic->id,
        ]);

        $purchase = TopicPurchase::query()->where('user_id', $user->id)->first();
        $this->assertMatchesRegularExpression('/^SP-[A-Z0-9]{4}-[A-Z0-9]{6}$/', $purchase->license_key);

        $this->getJson('/api/v1/me/courses')
            ->assertOk()
            ->assertJsonPath('data.0.slug', $course->slug)
            ->assertJsonPath('data.0.owned_topics.0.license_key', $purchase->license_key);
    }

    public function test_free_topic_order_is_fulfilled_immediately(): void
    {
        $user = User::factory()->create();
        $user->profile()->create();

        $course = Course::query()->create([
            'slug' => 'g11-zero',
            'title' => 'شیمی یازدهم',
            'grade' => '11',
            'course_type' => 'zero-to-hundred',
            'rating' => 4,
        ]);

        $topic = Topic::query()->create([
            'course_id' => $course->id,
            'title' => 'فصل رایگان',
            'is_free' => true,
            'price_toman' => 0,
            'sort_order' => 0,
        ]);

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/v1/orders', [
            'kind' => 'course',
            'course_slug' => $course->slug,
            'topic_ids' => [$topic->id],
        ]);

        $response->assertCreated()
            ->assertJsonPath('payment_required', false)
            ->assertJsonPath('order.status', OrderStatus::Paid->value);

        $this->assertDatabaseHas('topic_purchases', [
            'user_id' => $user->id,
            'topic_id' => $topic->id,
            'license_key' => 'FREE',
        ]);
    }
}
