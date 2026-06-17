<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_profiles', function (Blueprint $table) {
            $table->foreignUuid('user_id')->primary()->constrained('users')->cascadeOnDelete();
            $table->string('grade')->nullable();
            $table->string('school_name')->nullable();
            $table->timestamps();
        });

        Schema::create('otp_codes', function (Blueprint $table) {
            $table->id();
            $table->string('phone', 11)->index();
            $table->string('code_hash');
            $table->timestamp('expires_at');
            $table->timestamp('used_at')->nullable();
            $table->timestamps();
        });

        Schema::create('courses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('short_title')->nullable();
            $table->string('image')->nullable();
            $table->string('grade');
            $table->string('course_type');
            $table->decimal('rating', 3, 2)->default(0);
            $table->string('duration')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('course_details', function (Blueprint $table) {
            $table->foreignUuid('course_id')->primary()->constrained('courses')->cascadeOnDelete();
            $table->string('intro_video_url')->nullable();
            $table->text('extended_description')->nullable();
            $table->string('instructor_name')->nullable();
            $table->string('instructor_role')->nullable();
            $table->string('instructor_avatar')->nullable();
        });

        Schema::create('course_learn_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('course_id')->constrained('courses')->cascadeOnDelete();
            $table->string('content');
            $table->unsignedInteger('sort_order')->default(0);
        });

        Schema::create('course_faqs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('course_id')->constrained('courses')->cascadeOnDelete();
            $table->string('question');
            $table->text('answer');
            $table->unsignedInteger('sort_order')->default(0);
        });

        Schema::create('course_tags', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('course_id')->constrained('courses')->cascadeOnDelete();
            $table->string('tag');
            $table->unsignedInteger('sort_order')->default(0);
        });

        Schema::create('topics', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('course_id')->constrained('courses')->cascadeOnDelete();
            $table->string('title');
            $table->boolean('is_free')->default(false);
            $table->unsignedInteger('price_toman')->default(0);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('episodes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('topic_id')->constrained('topics')->cascadeOnDelete();
            $table->string('title');
            $table->string('duration')->nullable();
            $table->unsignedInteger('price_toman')->default(0);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('booklets', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('image')->nullable();
            $table->string('grade')->nullable();
            $table->unsignedInteger('price_toman')->default(0);
            $table->text('description')->nullable();
            $table->string('pdf_path')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('booklet_preview_images', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('booklet_id')->constrained('booklets')->cascadeOnDelete();
            $table->string('image_path');
            $table->unsignedInteger('sort_order')->default(0);
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('public_id')->unique();
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('kind');
            $table->string('status')->default('pending');
            $table->unsignedInteger('amount_toman')->default(0);
            $table->string('course_slug')->nullable();
            $table->string('booklet_slug')->nullable();
            $table->string('payment_authority')->nullable();
            $table->string('payment_ref_id')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignUuid('topic_id')->nullable()->constrained('topics')->nullOnDelete();
            $table->foreignUuid('booklet_id')->nullable()->constrained('booklets')->nullOnDelete();
            $table->string('title');
            $table->unsignedInteger('price_toman')->default(0);
        });

        Schema::create('topic_purchases', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('course_slug');
            $table->foreignUuid('topic_id')->constrained('topics')->cascadeOnDelete();
            $table->string('license_key');
            $table->foreignUuid('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->timestamp('purchased_at');
            $table->unique(['user_id', 'topic_id']);
        });

        Schema::create('booklet_purchases', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignUuid('booklet_id')->constrained('booklets')->cascadeOnDelete();
            $table->foreignUuid('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->timestamp('purchased_at');
            $table->unique(['user_id', 'booklet_id']);
        });

        Schema::create('quizzes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title');
            $table->string('url');
            $table->timestamp('start_at');
            $table->timestamp('end_at');
            $table->timestamps();
        });

        Schema::create('quiz_user', function (Blueprint $table) {
            $table->foreignUuid('quiz_id')->constrained('quizzes')->cascadeOnDelete();
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->primary(['quiz_id', 'user_id']);
        });

        Schema::create('chat_messages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('sender_role');
            $table->text('text')->nullable();
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
        Schema::dropIfExists('quiz_user');
        Schema::dropIfExists('quizzes');
        Schema::dropIfExists('booklet_purchases');
        Schema::dropIfExists('topic_purchases');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('booklet_preview_images');
        Schema::dropIfExists('booklets');
        Schema::dropIfExists('episodes');
        Schema::dropIfExists('topics');
        Schema::dropIfExists('course_tags');
        Schema::dropIfExists('course_faqs');
        Schema::dropIfExists('course_learn_items');
        Schema::dropIfExists('course_details');
        Schema::dropIfExists('courses');
        Schema::dropIfExists('otp_codes');
        Schema::dropIfExists('student_profiles');
    }
};
