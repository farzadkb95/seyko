<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_methods', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->unsignedBigInteger('base_price')->default(0);
            $table->json('province_prices')->nullable();
            $table->unsignedBigInteger('free_over')->nullable();
            $table->string('estimated_days', 60)->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('delivery_method_id')->nullable()->after('shipping')->constrained()->nullOnDelete();
            $table->string('delivery_method_name', 100)->nullable()->after('delivery_method_id'); // historical display name
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('delivery_method_id');
            $table->dropColumn('delivery_method_name');
        });
        Schema::dropIfExists('delivery_methods');
    }
};
