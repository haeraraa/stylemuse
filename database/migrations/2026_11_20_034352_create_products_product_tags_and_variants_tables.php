<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Products
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('category_id');

            $table->string('name', 150);
            $table->text('description')->nullable();

            $table->decimal('price', 12, 2);
            $table->decimal('cost_price', 12, 2)->nullable();

            $table->text('image')->nullable();

            $table->string('status', 30)->default('draft');

            $table->timestamps();

            $table->foreign('category_id')
                ->references('id')
                ->on('categories')
                ->restrictOnDelete();
        });

        // 2. Product Tags
        Schema::create('product_tags', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('product_id');

            $table->string('attribute_type', 50);
            $table->string('attribute_value', 100);

            $table->timestamp('created_at')->useCurrent();

            $table->unique(
                ['product_id', 'attribute_type', 'attribute_value'],
                'uq_product_tag'
            );

            $table->foreign('product_id')
                ->references('id')
                ->on('products')
                ->cascadeOnDelete();
        });

        // 3. Product Variants
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('product_id');

            $table->string('size', 30)->default('One Size');
            $table->string('color', 50)->default('Default');

            $table->string('sku', 100)->unique();

            $table->integer('stock')->default(0);
            $table->integer('min_stock')->default(0);

            $table->timestamps();

            $table->unique(
                ['product_id', 'size', 'color'],
                'uq_product_variant'
            );

            $table->foreign('product_id')
                ->references('id')
                ->on('products')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variants');
        Schema::dropIfExists('product_tags');
        Schema::dropIfExists('products');
    }
};
