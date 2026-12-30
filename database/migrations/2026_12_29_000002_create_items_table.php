<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_id')->constrained()->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('category', 20);
            $table->unsignedTinyInteger('priority');
            $table->unsignedSmallInteger('quantity')->default(1);
            $table->unsignedBigInteger('estimated_price_cents')->nullable()->comment('Por unidade');
            $table->unsignedBigInteger('paid_price_cents')->nullable()->comment('Total da compra');
            $table->text('url')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('purchased_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
