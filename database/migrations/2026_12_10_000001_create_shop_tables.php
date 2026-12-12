<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            // SQL Server rejects cascading actions on self-referencing foreign keys.
            // Keep the relationship nullable and use NO ACTION when a parent is deleted.
            $table->foreignId('parent_id')->nullable()->constrained('categories')->noActionOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('image')->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('sku', 50)->nullable()->unique();
            $table->string('short_description', 500)->nullable();
            $table->longText('description')->nullable();
            // All prices in Toman (integers — never floats for money)
            $table->unsignedBigInteger('price');
            $table->unsignedBigInteger('sale_price')->nullable();
            $table->unsignedBigInteger('wholesale_price')->nullable();
            $table->unsignedInteger('min_wholesale_qty')->default(1);
            $table->unsignedInteger('stock')->default(0);
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->boolean('is_featured')->default(false);
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 300)->nullable();
            $table->timestamps();
        });

        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('type', 10)->default('percent'); // percent | fixed
            $table->unsignedBigInteger('value');
            $table->unsignedBigInteger('min_total')->default(0);
            $table->unsignedInteger('max_uses')->nullable();
            $table->unsignedInteger('used')->default(0);
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('number', 30)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_type', 20)->default('retail');   // retail | wholesale
            $table->string('status', 20)->default('pending')->index(); // see Order::STATUSES
            $table->string('payment_method', 20)->default('online');   // online | transfer
            $table->string('payment_status', 20)->default('unpaid');   // unpaid | paid | failed
            $table->unsignedBigInteger('subtotal');
            $table->unsignedBigInteger('discount')->default(0);
            $table->unsignedBigInteger('shipping')->default(0);
            $table->unsignedBigInteger('total');
            $table->string('coupon_code', 40)->nullable();
            $table->string('receiver_name');
            $table->string('receiver_mobile', 11);
            $table->string('province', 50);
            $table->string('city', 50);
            $table->text('address');
            $table->string('postal_code', 10);
            $table->text('note')->nullable();
            $table->string('authority')->nullable()->index(); // Zarinpal
            $table->string('ref_id')->nullable();
            $table->string('tracking_code')->nullable();      // post tracking
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product_name');                  // snapshot: survives product edits
            $table->unsignedBigInteger('unit_price');
            $table->unsignedInteger('quantity');
            $table->unsignedBigInteger('total');
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['settings', 'order_items', 'orders', 'coupons', 'product_images', 'products', 'categories'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
