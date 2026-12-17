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
        Schema::create('inventory_movements', function (Blueprint $table) {
            $table->bigInteger('id', true);

            $table->bigInteger('variant_id');

            $table->integer('quantity_change');

            $table->string('movement_type', 50);

            $table->text('note')->nullable();

            $table->dateTime('created_at')->useCurrent();

            $table->foreign('variant_id', 'inventory_movements_variant_id_fkey')->references('id')->on('product_variants');
        });
        DatabaseChecks::add('inventory_movements', 'inventory_movements_type_check', "movement_type IN ('initial_stock', 'restock', 'sale', 'adjustment', 'return')");
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_movements');
    }
};
