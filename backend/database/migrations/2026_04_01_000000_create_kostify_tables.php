<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // TABLE: settings
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('label')->nullable();
            $table->json('value')->nullable();
            $table->string('type')->default('text');
            $table->string('group')->default('general');
            $table->timestamps();
        });

        // TABLE: facilities
        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('icon')->nullable();
            $table->enum('category', ['room', 'common', 'security', 'entertainment'])->default('common');
            $table->timestamps();
        });

        // TABLE: kost
        Schema::create('kost', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->onDelete('cascade');
            $table->string('slug')->unique();
            $table->string('name', 100);
            $table->text('address');
            $table->string('city');
            $table->string('district')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->enum('type', ['male', 'female', 'mixed']);
            $table->integer('total_rooms');
            $table->integer('available_rooms');
            $table->integer('price_monthly');
            $table->integer('price_weekly')->nullable();
            $table->integer('price_daily')->nullable();
            $table->text('description');
            $table->text('rules')->nullable();
            $table->enum('status', ['active', 'inactive', 'pending'])->default('pending');
            $table->decimal('average_rating', 2, 1)->default(0);
            $table->integer('total_reviews')->default(0);
            $table->boolean('featured')->default(false);
            $table->integer('views_count')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        // TABLE: kost_facilities
        Schema::create('kost_facilities', function (Blueprint $table) {
            $table->foreignId('kost_id')->constrained('kost')->onDelete('cascade');
            $table->foreignId('facility_id')->constrained('facilities')->onDelete('cascade');
            $table->primary(['kost_id', 'facility_id']);
        });

        // TABLE: bookings
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kost_id')->constrained('kost')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('booking_code')->unique();
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('duration_months');
            $table->integer('total_price');
            $table->integer('discount')->default(0);
            $table->integer('points_discount')->default(0);
            $table->integer('final_price');
            $table->enum('status', ['pending', 'confirmed', 'rejected', 'cancelled', 'completed', 'expired']);
            $table->text('notes')->nullable();
            $table->string('payment_proof')->nullable();
            $table->enum('payment_method', ['transfer', 'cod', 'points'])->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->text('rejected_reason')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        // TABLE: reviews
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kost_id')->constrained('kost')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('booking_id')->unique()->constrained('bookings')->onDelete('cascade');
            $table->integer('rating');
            $table->text('comment');
            $table->text('reply')->nullable();
            $table->foreignId('reply_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('replied_at')->nullable();
            $table->json('photos')->nullable();
            $table->enum('status', ['published', 'hidden'])->default('published');
            $table->timestamps();
        });

        // TABLE: favorites
        Schema::create('favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('kost_id')->constrained('kost')->onDelete('cascade');
            $table->timestamps();
            $table->unique(['user_id', 'kost_id']);
        });

        // TABLE: chat_threads
        Schema::create('chat_threads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('participant_one')->constrained('users')->onDelete('cascade');
            $table->foreignId('participant_two')->constrained('users')->onDelete('cascade');
            $table->foreignId('kost_id')->nullable()->constrained('kost')->onDelete('set null');
            $table->text('last_message')->nullable();
            $table->timestamp('last_message_at')->nullable();
            $table->timestamps();
        });

        // TABLE: chat_messages
        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('thread_id')->constrained('chat_threads')->onDelete('cascade');
            $table->foreignId('sender_id')->constrained('users')->onDelete('cascade');
            $table->text('message');
            $table->enum('type', ['text', 'image', 'file'])->default('text');
            $table->string('attachment')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        // TABLE: app_notifications
        Schema::create('app_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('type', ['booking', 'chat', 'review', 'points', 'system']);
            $table->string('reference_id')->nullable();
            $table->string('title');
            $table->text('message');
            $table->string('link')->nullable();
            $table->string('icon')->nullable();
            $table->boolean('is_read')->default(false);
            $table->boolean('email_sent')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        // TABLE: user_points
        Schema::create('user_points', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->onDelete('cascade');
            $table->integer('balance')->default(0);
            $table->integer('total_earned')->default(0);
            $table->integer('total_spent')->default(0);
            $table->timestamps();
        });

        // TABLE: points_transactions
        Schema::create('points_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('booking_id')->nullable()->constrained('bookings')->onDelete('set null');
            $table->enum('type', ['earned', 'spent', 'expired', 'adjustment']);
            $table->integer('amount');
            $table->integer('balance_before');
            $table->integer('balance_after');
            $table->string('description');
            $table->timestamp('expired_at')->nullable();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('points_transactions');
        Schema::dropIfExists('user_points');
        Schema::dropIfExists('app_notifications');
        Schema::dropIfExists('chat_messages');
        Schema::dropIfExists('chat_threads');
        Schema::dropIfExists('favorites');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('kost_facilities');
        Schema::dropIfExists('kost');
        Schema::dropIfExists('facilities');
        Schema::dropIfExists('settings');
    }
};
