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
        Schema::create('profiles', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('name', 255)->default('');
            $table->string('role', 50)->default('customer');

            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->string('email', 255)->unique();
            $table->string('password', 255);

            $table->dateTime('email_verified_at')->nullable();
            $table->string('remember_token', 255)->nullable();
        });
        DatabaseChecks::add('profiles', 'profiles_role_check', "role IN ('customer', 'admin')");

        Schema::create('categories', function (Blueprint $table) {
            $table->bigInteger('id', true);

            $table->string('name', 255);
            $table->string('slug', 255)->unique();

            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
        Schema::dropIfExists('profiles');
    }
};
