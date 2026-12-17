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
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->bigInteger('id', true);

            $table->uuid('user_id')->unique();

            $table->string('body_shape', 255)->nullable();
            $table->string('skin_tone', 255)->nullable();
            $table->string('undertone', 255)->nullable();
            $table->string('torso', 255)->nullable();

            $table->decimal('height', 8, 2)->nullable();
            $table->decimal('weight', 8, 2)->nullable();

            $table->json('preferred_styles')->default(new Expression('(JSON_ARRAY())'));
            $table->json('favorite_colors')->default(new Expression('(JSON_ARRAY())'));

            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('user_id', 'user_profiles_user_id_fkey')->references('id')->on('profiles');
        });
        DatabaseChecks::add('user_profiles', 'user_profiles_height_check', 'height IS NULL OR height > 0');
        DatabaseChecks::add('user_profiles', 'user_profiles_weight_check', 'weight IS NULL OR weight > 0');
        DatabaseChecks::add('user_profiles', 'user_profiles_preferred_styles_check', "JSON_TYPE(preferred_styles) = 'ARRAY'");
        DatabaseChecks::add('user_profiles', 'user_profiles_favorite_colors_check', "JSON_TYPE(favorite_colors) = 'ARRAY'");

        Schema::create('addresses', function (Blueprint $table) {
            $table->bigInteger('id', true);

            $table->uuid('user_id');

            $table->string('recipient_name', 255);
            $table->string('phone', 50);

            $table->string('province', 255);
            $table->string('city', 255);
            $table->string('district', 255);
            $table->string('postal_code', 20);

            $table->text('full_address');
            $table->text('delivery_notes')->nullable();

            $table->boolean('is_default')->default(false);

            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('user_id', 'addresses_user_id_fkey')->references('id')->on('profiles');
        });

        Schema::create('carts', function (Blueprint $table) {
            $table->bigInteger('id', true);

            $table->uuid('user_id')->unique();

            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('user_id', 'carts_user_id_fkey')->references('id')->on('profiles');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carts');
        Schema::dropIfExists('addresses');
        Schema::dropIfExists('user_profiles');
    }
};
