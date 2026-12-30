<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('car_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_id')->constrained()->cascadeOnDelete();
            $table->string('path')->unique();
            $table->timestamps();
        });

        DB::table('car_photos')->insertUsing(
            ['car_id', 'path', 'created_at', 'updated_at'],
            DB::table('cars')->whereNotNull('photo_path')->select('id', 'photo_path', 'updated_at', 'updated_at'),
        );

        Schema::table('cars', fn (Blueprint $table) => $table->dropColumn('photo_path'));
    }

    public function down(): void
    {
        Schema::table('cars', fn (Blueprint $table) => $table->string('photo_path')->nullable());

        DB::table('car_photos')->orderByDesc('id')->get()->each(
            fn (object $photo) => DB::table('cars')->where('id', $photo->car_id)->update(['photo_path' => $photo->path]),
        );

        Schema::dropIfExists('car_photos');
    }
};
