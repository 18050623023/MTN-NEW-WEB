<?php

namespace Database\Seeders;

use App\Models\Amalan;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * Jausyan Kabir: 3 tawassul, pembuka, 82 fasal, dan penutup (Arab, latin, arti),
 * beserta PDF-nya untuk tampilan kitab di laptop.
 *
 * Aman dijalankan berulang: bila amalannya sudah ada, tidak ada yang diubah.
 *   php artisan db:seed --class=JausyanKabirSeeder
 */
class JausyanKabirSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::query()->where('slug', 'wirid')->first();
        $data = database_path('data/jausyan-kabir');

        if (! Storage::disk('uploads')->exists('pdf/jausyan-kabir.pdf') && is_file($data.'.pdf')) {
            Storage::disk('uploads')->put('pdf/jausyan-kabir.pdf', File::get($data.'.pdf'));
        }

        if (! $category || Amalan::query()->where('slug', 'jausyan-kabir')->exists()) {
            return;
        }

        $lines = json_decode(File::get($data.'.json'), true, flags: JSON_THROW_ON_ERROR);

        DB::transaction(function () use ($category, $lines) {
            $amalan = Amalan::query()->create([
                'category_id' => $category->id,
                'title' => 'Jausyan Kabir',
                'slug' => 'jausyan-kabir',
                'subtitle' => 'Hirzul Jausyan',
                'intro' => 'Naskah Arab mengikuti Hizbu Hirzil Jausyan nuskhah KH Mahrus Aly, Pondok Pesantren Lirboyo Kediri, sebagaimana dimuat NU Online. Sebaiknya diamalkan dengan bimbingan atau ijazah dari guru.',
                'pdf_file' => 'pdf/jausyan-kabir.pdf',
                'sort_order' => 1 + (int) $category->amalans()->max('sort_order'),
                'is_published' => true,
            ]);

            foreach ($lines as $i => $line) {
                $amalan->lines()->create($line + ['sort_order' => $i + 1]);
            }
        });
    }
}
