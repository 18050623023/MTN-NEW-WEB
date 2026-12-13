<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Susunan acara: [{"jam": "19.30", "acara": "Pembacaan wirid"}, ...]
        Schema::table('events', function (Blueprint $table) {
            $table->json('rundown')->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn('rundown');
        });
    }
};
