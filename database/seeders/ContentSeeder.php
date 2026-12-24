<?php

namespace Database\Seeders;

use App\Models\Amalan;
use App\Models\Category;
use App\Models\Location;
use App\Models\Setting;
use Illuminate\Database\Seeder;

/**
 * Data awal diambil dari web lama (majelistasbihnusantara.com):
 * judul amalan, alamat lama, serta file PDF & MP3 di wp-content/uploads.
 * Teks Arab/latin/arti belum ada (di web lama berupa PDF hasil scan),
 * silakan diketik lewat dashboard admin.
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'name' => 'Wirid', 'slug' => 'wirid', 'type' => 'teks', 'icon' => 'book',
                'description' => 'Wirid dan dzikir warisan Sang Sakaguru, disusun agar mudah dibaca dan diamalkan dengan istikomah.',
                'items' => [
                    ['Dzikir Pagi Petang', 'dzikir-pagi-petang', 'dzikir-pagi-petang-mtn-malang-ramadhan-2021', 'Pagi & petang', null, '2024/04/DZIKIR-PAGI-PETANG-Baru.pdf', null],
                    ["Wirid Asma'ul Husna Anti Dajjal", 'wirid-asmaul-husna', null, null, null, '2024/04/WIRID-ASMAUL-HUSNA-_-ANTI-DAJJAL.pdf', null],
                    ['Kasyful Ghummah', 'kasyful-ghummah', 'kasyful-ghummah-final', null, null, '2024/05/KASYFUL-GHUMMAH-final_compressed.pdf', null],
                    ['Awrodus Sajadiyah', 'awrodus-sajadiyah', null, null, null, '2024/05/AWRODUS-SAJADIYAH.pdf', null],
                    ['Yasin Fadlilah', 'yasin-fadlilah', null, null, null, '2024/05/Yasin-Fadlilah.pdf', null],
                    ["Wirid Sya'ban", 'wirid-syaban', null, "Bulan Sya'ban", 8, '2024/05/Wirid-Syaban-ed.pdf', null],
                    ['Takbiran', 'takbiran', null, 'Malam hari raya', 10, '2024/05/Takbiran.pdf', null],
                ],
            ],
            [
                'name' => 'Sholawat', 'slug' => 'sholawat', 'type' => 'teks', 'icon' => 'moon-circle',
                'description' => 'Kumpulan sholawat yang diamalkan keluarga besar jamaah Majelis Tasbih Nusantara.',
                'items' => [
                    ['Sholawat Hamdi', 'sholawat-hamdi', null, null, null, '2024/05/Sholawat-Hamdi.pdf', null],
                    ['Shalawat Quraniyah', 'shalawat-quraniyah', null, null, null, '2024/05/Shalawat-Quraniyah-2015-v3.pdf', null],
                    ['Sholawat Habibain', 'sholawat-habibain', null, null, null, '2024/04/Sholawat-Habibain.pdf', null],
                    ['Shalawat Dasuki-Dzatil Muhammadiyah', 'shalawat-dasuki-dzatil-muhammadiyah', null, null, null, '2024/05/Shalawat-Dasuki-Dzatil-Muhammadiyah.pdf', null],
                    ['Qosidah Muhammadiyah', 'qosidah-muhammadiyah', null, 'Qosidah', null, '2024/05/Qosidah-Muhammadiyah.pdf', null],
                    ['Sholawat Taysir', 'sholawat-taysir', null, null, null, '2024/06/Sholawat-Taysir.pdf', null],
                ],
            ],
            [
                'name' => 'Doa', 'slug' => 'doa', 'type' => 'teks', 'icon' => 'hands',
                'description' => 'Doa-doa amalan, sebagian untuk bulan dan waktu tertentu dalam kalender Hijriah.',
                'items' => [
                    ['Doa Muharrom', 'doa-muharrom', null, 'Bulan Muharram', 1, '2024/04/Doa-Muharrom.pdf', null],
                    ['Doa Rejeki (Imam As Syadzili)', 'doa-rejeki-imam-as-syadzili', null, null, null, '2024/05/DOA-REJEKI-Imam-As-Syadzili.pdf', null],
                    ['Doa Shofar-Rebo Wekasan', 'doa-shofar-rebo-wekasan', null, 'Rabu akhir Safar', 2, '2024/05/Doa-Shofar-Rebo-Wekasan.pdf', null],
                    ['Doa Arofah', 'doa-arofah', null, '9 Dzulhijjah', 12, '2024/05/Doa-Arofah.pdf', null],
                    ['Doa Dzulhijjah', 'doa-dzulhijjah', null, 'Bulan Dzulhijjah', 12, '2024/05/Doa-Dzulhijjah.pdf', null],
                ],
            ],
            [
                'name' => 'Tembang Dzikir', 'slug' => 'tembang-dzikir', 'type' => 'audio', 'icon' => 'headphones',
                'description' => 'Tembang dzikir dan sholawat dalam bentuk audio. Dengarkan sambil mengikuti liriknya.',
                'items' => [
                    ['Kidung Marhaban Ya Ramadhan', 'kidung-marhaban-ya-ramadhan', null, 'Menyambut Ramadhan', 9, '2025/02/KIDUNG-MARHABAN-YA-RAMADHAN.pdf', null],
                    ['Ya Bathinan Hiena Dhohar', 'ya-bathinan-hiena-dhohar', 'ya-batinan', null, null, null, '2025/01/Ya-Batinan.mp3'],
                    ['Ya Amanal Khoifin', 'ya-amanal-khoifin', 'amanna', null, null, null, '2025/01/Amanna-edit.mp3'],
                    ['Allahu Subhanaka', 'allahu-subhanaka', null, null, null, null, '2025/01/Allahu-Subhanaka.mp3'],
                    ['Allahumma Barik Lana fi Rajaba', 'allahumma-barik-lana-fi-rajaba', null, 'Bulan Rajab', 7, null, '2025/01/Allahumma-Barik-Lana-fi-Rajaba.mp3'],
                    ['Allahu Laa Matluban Illah', 'allahu-laa-matluban-illah', 'allahu', null, null, null, '2025/01/Allahu.mp3'],
                    ['Alhamdulillah', 'alhamdulillah', 'alha', null, null, null, '2025/01/Al-Hamdulillah.mp3'],
                    // File 2025/01/Allah-Robbuna-Allah-Hasbuna-06-02-23-17-16-32.mp3 sudah terhapus
                    // di web lama (404); pakai file 2025/02 yang masih tersedia.
                    ['Allah Robbuna Allah Hasbuna', 'allah-robbuna-allah-hasbuna', null, null, null, null, '2025/02/Dzikir-Allah-Robbuna-Allah-Hasbuna.mp3'],
                    ['Astagfirullah mimma Karihallah', 'astagfirullah-mimma-karihallah', 'dzikir-allahu-astagfirullah-mimma-karihallah', null, null, null, '2025/02/Dzikir-Allahu-Astagfirullah-mimma-Karihallah.mp3'],
                    ["Dzikir Tahlil I'tikaf", 'dzikir-tahlil-itikaf', 'dzikir-tahlil_itikaf', null, null, null, '2025/02/Dzikir-Tahlil_Itikaf.mp3'],
                    // Catatan: di web lama, audio "Ya Farijal" sama dengan file "Adrikni Sholawat". Mohon dicek & diganti.
                    ['Ya Farijal Hamm Ya Kasyifal Ghamm', 'ya-farijal-hamm-ya-kasyifal-ghamm', 'dz_n-isa_ya-farijal-hamm-ya-kasyiafal-ghomm', null, null, null, '2025/02/Dz_Adrikni_Sholawat.mp3'],
                    ['Allahu Hadhiri', 'allahu-hadhiri', null, null, null, null, '2025/02/Allahu-Hadhiri.mp3'],
                    ['Adrikni Sholawat', 'adrikni-sholawat', 'dz_adrikni_sholawat', null, null, null, '2025/02/Dz_Adrikni_Sholawat.mp3'],
                    ['Sholawat Qomaril Wujud', 'sholawat-qomaril-wujud', null, null, null, null, '2025/02/Qomaril-Wujud.mp3'],
                    ['Sholawat Nuril Anwar', 'sholawat-nuril-anwar', null, null, null, null, '2025/02/Nuril-Anwar.mp3'],
                    ['Allahul Haq', 'allahul-haq', null, null, null, null, '2025/02/Allahul-Haq-.mp3'],
                    ['Hasbiyallahu Wakafa', 'hasbiyallahu-wakafa', null, null, null, null, '2025/02/Hasbiyallahu-Wakafa.mp3'],
                    ['Hasbi Robbbi Jalallah', 'hasbi-robbbi-jalallah', null, null, null, null, '2025/04/Hasbi-Robbbi-Jalallah.mp3'],
                    ['Sholawat Muhtar', 'sholawat-muhtar', 'hasbi-robbbi-jalallah-2-2-2-2-2-2-2-2', null, null, null, '2025/04/Sholawat-Muhtar.mp3'],
                    ['Ya Robbii Sholli', 'ya-robbii-sholli', 'hasbi-robbbi-jalallah-2-2-2-2-2-2-2', null, null, null, '2025/04/Ya-Robbii-Sholli.mp3'],
                    ['Ya Arhamar Rohimin', 'ya-arhamar-rohimin', 'hasbi-robbbi-jalallah-2-2-2-2-2-2', null, null, null, '2025/04/Ya-Arhamar-Rohimin.mp3'],
                    ['Subhanaka', 'subhanaka', 'hasbi-robbbi-jalallah-2-2-2-2-2', null, null, null, '2025/04/Subhanaka.mp3'],
                    ['Robbi Adhilni Mudkhola Sidqi', 'robbi-adhilni-mudkhola-sidqi', 'hasbi-robbbi-jalallah-2-2-2-2', null, null, null, '2025/04/Robbi-Adhilni-Mudkhola-Sidqi-Pro.mp3'],
                    ['Robbana Dlolamna Anfusana', 'robbana-dlolamna-anfusana', 'hasbi-robbbi-jalallah-2-2-2', null, null, null, '2025/04/Robbana-Dlolamna-Anfusana.mp3'],
                    ['Maula Ya Sholli', 'maula-ya-sholli', 'hasbi-robbbi-jalallah-2-2', null, null, null, '2025/04/Maula-Ya-Sholli.mp3'],
                    ['Hasbiyallahu Wakafa (rekaman 2)', 'hasbiyallahu-wakafa-2', 'hasbi-robbbi-jalallah-2', null, null, null, '2025/04/Hasbiyallahu-Wakafa.mp3'],
                    ['Dzikir Allah Robbuna Allah Hasbuna', 'dzikir-allah-robbuna-allah-hasbuna', null, null, null, null, '2025/02/Dzikir-Allah-Robbuna-Allah-Hasbuna.mp3'],
                    ['Hizib Autad', 'hizib-autad', null, null, null, null, '2025/07/HIZIB-AUTAD.mp3'],
                    ['Allahu', 'allahu-2', null, null, null, null, '2025/07/Allahu.mp3'],
                ],
            ],
        ];

        foreach ($data as $catOrder => $cat) {
            $category = Category::query()->updateOrCreate(['slug' => $cat['slug']], [
                'name' => $cat['name'],
                'type' => $cat['type'],
                'icon' => $cat['icon'],
                'description' => $cat['description'],
                'sort_order' => $catOrder + 1,
            ]);

            foreach ($cat['items'] as $order => [$title, $slug, $legacy, $subtitle, $month, $pdf, $mp3]) {
                Amalan::query()->updateOrCreate(['slug' => $slug], [
                    'category_id' => $category->id,
                    'title' => $title,
                    'legacy_slug' => $legacy,
                    'subtitle' => $subtitle,
                    'hijri_month' => $month,
                    'pdf_url' => $pdf ? '/wp-content/uploads/'.$pdf : null,
                    'audio_url' => $mp3 ? '/wp-content/uploads/'.$mp3 : null,
                    'sort_order' => $order + 1,
                    'is_published' => true,
                ]);
            }
        }

        $this->call([JausyanKabirSeeder::class, HariBesarSeeder::class]);

        $locations = [
            ['Pondok Pamulangan Luhur I', 'Perumahan Griyo Taman Asri FA 03, Tawangsari Timur, Tawangsari, Kec. Taman, Kabupaten Sidoarjo, Jawa Timur 61257'],
            ['Pondok Pamulangan Luhur II', 'Perumahan Puncak Permata Sengkaling Blok-i9, Semanding, Sumbersekar, Kec. Dau, Kabupaten Malang, Jawa Timur 65151'],
        ];

        foreach ($locations as $i => [$name, $address]) {
            Location::query()->updateOrCreate(['name' => $name], ['address' => $address, 'sort_order' => $i + 1]);
        }

        foreach (Setting::defaults() as $key => $value) {
            if (! Setting::query()->where('key', $key)->exists()) {
                Setting::put($key, $value);
            }
        }
    }
}
