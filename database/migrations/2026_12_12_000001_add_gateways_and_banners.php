<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Which online gateway an order uses (zarinpal | zibal)
        Schema::table('orders', function (Blueprint $table) {
            $table->string('gateway', 20)->nullable()->after('payment_method');
        });

        // Home page slider, managed from the admin panel
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('subtitle')->nullable();
            $table->string('image');
            $table->string('link')->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('banners');
        Schema::table('orders', fn (Blueprint $table) => $table->dropColumn('gateway'));
    }
};
