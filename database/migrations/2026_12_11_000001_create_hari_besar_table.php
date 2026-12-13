<?php

use Database\Seeders\HariBesarSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Hari besar Islam & NU; tanggal Masehinya dihitung otomatis tiap tahun (App\Support\Kalender).
        Schema::create('hari_besar', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('calendar', 10)->default('hijriah'); // hijriah | masehi
            $table->unsignedTinyInteger('month');
            $table->unsignedTinyInteger('day');                 // 0 = Rabu terakhir bulan itu (Rebo Wekasan)
            $table->unsignedTinyInteger('days')->default(1);    // lamanya (hari)
            $table->string('description')->nullable();
            $table->foreignId('amalan_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        (new HariBesarSeeder)->run();
    }

    public function down(): void
    {
        Schema::dropIfExists('hari_besar');
    }
};
