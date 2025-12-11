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
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->decimal('cost_price', 10, 2)->default(0); // Precio de costo para calcular ganancias
            $table->integer('stock')->default(0);
            $table->integer('min_stock')->default(5); // Stock mínimo para alertas
            $table->string('image')->nullable();
            $table->string('brand')->nullable();
            $table->string('sku')->unique()->nullable(); // Código de producto
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false); // Productos destacados
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
