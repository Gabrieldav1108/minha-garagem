<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Identificação na FIPE. O preço não é salvo: vem sempre da API.
            $table->string('brand_code', 20);
            $table->string('model_code', 20);
            $table->string('year_code', 20);
            $table->string('brand');
            $table->string('model');
            $table->unsignedSmallInteger('model_year');
            $table->string('fuel');

            $table->string('nickname', 60)->nullable();
            $table->string('plate', 7)->nullable();
            $table->string('color', 40)->nullable();
            $table->unsignedInteger('mileage')->nullable();
            $table->string('photo_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
