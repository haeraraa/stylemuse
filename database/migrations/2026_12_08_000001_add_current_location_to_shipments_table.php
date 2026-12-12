<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            if (!Schema::hasColumn('shipments', 'current_location')) {
                $table->string('current_location', 255)->nullable()->after('status');
            }
            if (!Schema::hasColumn('shipments', 'tracking_history')) {
                $table->json('tracking_history')->nullable()->after('current_location');
            }
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $columns = array_filter(['current_location', 'tracking_history'], fn ($col) => Schema::hasColumn('shipments', $col));
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
