<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ---- Variants: colour / design, each with its own stock ----
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('name', 100);                    // e.g. «صورتی» or «طرح خرگوش»
            $table->string('color', 7)->nullable();         // swatch hex, e.g. #ff7eb3
            $table->string('sku', 50)->nullable();
            $table->unsignedBigInteger('extra_price')->default(0); // added to the product price (Toman)
            $table->unsignedInteger('stock')->default(0);
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });
        Schema::table('products', function (Blueprint $table) {
            // cached flag so product cards don't need an extra query
            $table->boolean('has_variants')->default(false)->after('stock');
        });
        Schema::table('order_items', function (Blueprint $table) {
            // SQL Server rejects cascading actions that create multiple cascade paths
            // from products through product_variants into order_items. Keep the FK
            // nullable and use NO ACTION when a variant is referenced by an order.
            $table->foreignId('variant_id')->nullable()->after('product_id')->constrained('product_variants')->noActionOnDelete();
            $table->string('variant_name', 100)->nullable()->after('product_name');
        });

        // ---- Tiered wholesale pricing ----
        Schema::create('product_price_tiers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('min_qty');            // from this many units…
            $table->unsignedBigInteger('unit_price');      // …each unit costs this (Toman)
            $table->timestamps();
            $table->unique(['product_id', 'min_qty']);
        });

        // ---- Customer club (loyalty points) ----
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedInteger('points')->default(0)->after('wholesale_status');
        });
        Schema::create('point_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->integer('points');                     // + earned / − spent
            $table->string('type', 20);                    // earn | redeem | refund | revoke | adjust
            $table->string('description')->nullable();
            $table->timestamps();
        });
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedInteger('points_used')->default(0)->after('discount');
            $table->unsignedBigInteger('points_discount')->default(0)->after('points_used');
            $table->unsignedInteger('points_earned')->default(0)->after('points_discount');
        });
    }

    public function down(): void
    {
        Schema::table('orders', fn (Blueprint $t) => $t->dropColumn(['points_used', 'points_discount', 'points_earned']));
        Schema::dropIfExists('point_transactions');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('points'));
        Schema::dropIfExists('product_price_tiers');
        Schema::table('order_items', function (Blueprint $t) {
            $t->dropConstrainedForeignId('variant_id');
            $t->dropColumn('variant_name');
        });
        Schema::table('products', fn (Blueprint $t) => $t->dropColumn('has_variants'));
        Schema::dropIfExists('product_variants');
    }
};
