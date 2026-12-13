<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Siaran langsung YouTube. Yang terbaru tampil paling atas di halaman Live.
        Schema::create('lives', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('youtube_url');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lives');
    }
};
