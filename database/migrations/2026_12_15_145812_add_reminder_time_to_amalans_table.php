<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('amalans', function (Blueprint $table) {
            $table->string('reminder_time')->nullable()->after('subtitle'); // HH:MM format, e.g. "18:00"
            $table->unsignedInteger('reminder_duration')->nullable()->after('reminder_time'); // durasi dalam menit, e.g. 30
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('amalans', function (Blueprint $table) {
            $table->dropColumn('reminder_time');
            $table->dropColumn('reminder_duration');
        });
    }
};
