<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Every SMS attempt, so the admin can see what was sent and why something failed
        Schema::create('sms_logs', function (Blueprint $table) {
            $table->id();
            $table->string('mobile', 15)->index();
            $table->string('event', 40);
            $table->string('pattern', 60)->nullable();
            $table->json('params')->nullable();
            $table->string('status', 20)->default('pending'); // pending | sent | failed
            $table->text('response')->nullable();
            $table->timestamps();
        });

        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'product_id']);
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('body')->nullable();
            $table->boolean('is_approved')->default(false)->index();
            $table->timestamps();
            $table->unique(['product_id', 'user_id']); // one review per customer per product
        });

        // "Tell me when it's back" — SMS when stock goes from 0 to > 0
        Schema::create('stock_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('mobile', 11);
            $table->timestamp('notified_at')->nullable();
            $table->timestamps();
            $table->unique(['product_id', 'mobile']);
        });
    }

    public function down(): void
    {
        foreach (['stock_alerts', 'reviews', 'wishlists', 'sms_logs'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
