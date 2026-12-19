<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('stock_30')->default(0);
            $table->unsignedInteger('stock_50')->default(0);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->boolean('stock_deducted')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('stock_deducted');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['stock_30', 'stock_50']);
        });
    }
};