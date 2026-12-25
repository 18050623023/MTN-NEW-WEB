<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('categories')->insert([
            'name' => 'Piwulang Guru',
            'slug' => 'piwulang-guru',
            'type' => 'audio',
            'icon' => 'headphones',
            'description' => 'Kumpulan potongan audio piwulang dari Sang Sakaguru.',
            'sort_order' => 99,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('categories')->where('slug', 'piwulang-guru')->delete();
    }
};
