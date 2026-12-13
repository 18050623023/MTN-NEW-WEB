<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kategori: Wirid, Sholawat, Doa, Tembang Dzikir, dst.
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('type', 10)->default('teks'); // teks | audio
            $table->string('icon', 20)->default('book');
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Amalan: satu wirid / sholawat / doa / tembang.
        Schema::create('amalans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('legacy_slug')->nullable()->index(); // alamat di web WordPress lama
            $table->string('subtitle')->nullable();              // mis. "Pagi & petang"
            $table->text('intro')->nullable();                   // pengantar / keterangan
            $table->unsignedTinyInteger('hijri_month')->nullable(); // 1-12: tampil sebagai "Amalan bulan ini"
            $table->unsignedInteger('counter_target')->nullable();  // target penghitung tasbih
            $table->string('pdf_file')->nullable();   // PDF yang diunggah lewat dashboard
            $table->string('pdf_url')->nullable();    // PDF lama (/wp-content/uploads/...)
            $table->string('audio_file')->nullable(); // MP3 yang diunggah lewat dashboard
            $table->string('audio_url')->nullable();  // MP3 lama
            $table->boolean('is_published')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->unsignedInteger('views')->default(0);
            $table->timestamps();
        });

        // Baris teks amalan: Arab, latin, arti, jumlah bacaan.
        Schema::create('amalan_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('amalan_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('heading')->nullable();
            $table->text('arabic')->nullable();
            $table->text('latin')->nullable();
            $table->text('translation')->nullable();
            $table->unsignedInteger('repeat')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });

        // Lokasi pondok / majelis.
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('address');
            $table->string('maps_url')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Pengaturan situs (teks beranda, tentang, media sosial, dll).
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('locations');
        Schema::dropIfExists('amalan_lines');
        Schema::dropIfExists('amalans');
        Schema::dropIfExists('categories');
    }
};
