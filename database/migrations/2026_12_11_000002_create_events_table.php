<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Event majelis: jadwal, live YouTube, dan foto dokumentasinya.
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->dateTime('starts_at')->index();
            $table->dateTime('ends_at')->nullable();
            $table->string('place')->nullable();
            $table->string('maps_url', 500)->nullable();
            $table->text('description')->nullable();
            $table->string('poster')->nullable();
            $table->string('youtube_url')->nullable();
            $table->json('photos')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
