<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Query\Expression;

return new class extends Migration
{
    public function up(): void
    {
        // 1. User Profiles
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();

            $table->uuid('user_id')->unique();

            $table->string('body_shape', 50)->nullable();
            $table->string('skin_tone', 50)->nullable();
            $table->string('undertone', 50)->nullable();
            $table->string('torso', 30)->nullable();

            $table->decimal('height', 5, 2)->nullable();
            $table->decimal('weight', 5, 2)->nullable();

            $table->json('preferred_styles')
            ->default(new Expression('(JSON_ARRAY())'));

            $table->json('favorite_colors')
            ->default(new Expression('(JSON_ARRAY())'));

            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('profiles')
                ->cascadeOnDelete();
        });

        // 2. Addresses
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();

            $table->uuid('user_id');

            $table->string('recipient_name', 100);
            $table->string('phone', 25);

            $table->string('province', 100);
            $table->string('city', 100);
            $table->string('district', 100);
            $table->string('postal_code', 10);

            $table->text('full_address');
            $table->text('delivery_notes')->nullable();

            $table->boolean('is_default')->default(false);

            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('profiles')
                ->cascadeOnDelete();
        });

        // 3. Carts
        Schema::create('carts', function (Blueprint $table) {
            $table->id();

            $table->uuid('user_id')->unique();

            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('profiles')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carts');
        Schema::dropIfExists('addresses');
        Schema::dropIfExists('user_profiles');
    }
};