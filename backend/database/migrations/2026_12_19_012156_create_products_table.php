<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('category');
            $table->string('name');
            $table->string('brand')->nullable();
            $table->string('image');
            $table->text('description')->nullable();

            $table->decimal('price_30', 10, 2);
            $table->decimal('old_price_30', 10, 2)->nullable();
            $table->decimal('price_50', 10, 2);

            $table->string('badge')->nullable();
            $table->string('gender')->nullable();

            $table->text('top')->nullable();
            $table->text('heart')->nullable();
            $table->text('base')->nullable();

            $table->boolean('illustrative_image')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};