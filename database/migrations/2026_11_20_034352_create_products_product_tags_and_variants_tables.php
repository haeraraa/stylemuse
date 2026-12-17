<?php

use App\Support\DatabaseChecks;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Query\Expression;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->bigInteger('id', true);

            $table->bigInteger('category_id');

            $table->string('name', 255);
            $table->text('description')->nullable();

            $table->decimal('price', 12, 2);
            $table->decimal('cost_price', 12, 2)->nullable();

            $table->text('image')->nullable();

            $table->string('status', 50)->default('draft');

            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('category_id', 'products_category_id_fkey')->references('id')->on('categories');
        });
        DatabaseChecks::add('products', 'products_price_check', 'price >= 0');
        DatabaseChecks::add('products', 'products_cost_price_check', 'cost_price IS NULL OR cost_price >= 0');
        DatabaseChecks::add('products', 'products_status_check', "status IN ('draft', 'active', 'inactive')");

        Schema::create('product_tags', function (Blueprint $table) {
            $table->bigInteger('id', true);

            $table->bigInteger('product_id');

            $table->string('attribute_type', 255);
            $table->string('attribute_value', 255);

            $table->dateTime('created_at')->useCurrent();

            // Extra (not in the reference SQL): prevents duplicate tags
            $table->unique(['product_id', 'attribute_type', 'attribute_value'], 'uq_product_tag');

            $table->foreign('product_id', 'product_tags_product_id_fkey')->references('id')->on('products');
        });

        Schema::create('product_variants', function (Blueprint $table) {
            $table->bigInteger('id', true);

            $table->bigInteger('product_id');

            $table->string('size', 100)->default('One Size');
            $table->string('color', 100)->default('Default');

            $table->string('sku', 255)->unique();

            $table->integer('stock')->default(0);
            $table->integer('min_stock')->default(0);

            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            // Extra (not in the reference SQL): one variant per size/color
            $table->unique(['product_id', 'size', 'color'], 'uq_product_variant');

            $table->foreign('product_id', 'product_variants_product_id_fkey')->references('id')->on('products');
        });
        DatabaseChecks::add('product_variants', 'product_variants_stock_check', 'stock >= 0');
        DatabaseChecks::add('product_variants', 'product_variants_min_stock_check', 'min_stock >= 0');
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variants');
        Schema::dropIfExists('product_tags');
        Schema::dropIfExists('products');
    }
};
