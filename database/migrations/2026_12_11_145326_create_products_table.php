<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('sku', 100)->unique();
            $table->enum('category', ['Video Game', 'Console', 'Accessory', 'Collectible']);
            $table->string('platform', 100)->nullable();
            $table->enum('condition', ['New', 'Like New', 'Good', 'Acceptable'])->default('New');
            $table->decimal('price', 10, 2);
            $table->unsignedInteger('quantity')->default(0);
            $table->unsignedInteger('minimum_stock')->default(5);
            $table->boolean('is_preowned')->default(false);
            $table->timestamps();

            $table->index(['category', 'platform']);
            $table->index(['quantity', 'minimum_stock']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};