<?php

namespace Database\Seeders;

use App\Models\Amalan;
use App\Models\Category;
use Illuminate\Database\Seeder;

class YasinTahlilSeeder extends Seeder
{
    public function run(): void
    {
        // Create or get Yasin Tahlil category
        $category = Category::firstOrCreate(
            ['name' => 'Yasin Tahlil'],
            ['slug' => 'yasin-tahlil', 'description' => 'Yasin, Tawassul, dan Tahlil']
        );

        $tawasul = Amalan::firstOrCreate(
            ['slug' => 'tawasul'],
            [
                'category_id' => $category->id,
                'title' => 'Tawassul',
                'is_published' => true,
            ]
        );
        $this->seedTawasul($tawasul);

        $yasin = Amalan::firstOrCreate(
            ['slug' => 'yasin'],
            [
                'category_id' => $category->id,
                'title' => 'Yasin',
                'is_published' => true,
            ]
        );
        $this->seedYasin($yasin);

        $tahlil = Amalan::firstOrCreate(
            ['slug' => 'tahlil'],
            [
                'category_id' => $category->id,
                'title' => 'Tahlil',
                'is_published' => true,
            ]
        );
        $this->seedTahlil($tahlil);

        $this->command->info('Tawassul, Yasin & Tahlil content seeded successfully!');
    }

    private function seedTawasul(Amalan $tawasul): void
    {
        $bacaan = [
            [
                'heading' => 'Tawassul Al-Fatihah',
                'arabic' => 'إِلَى حَضْرَةِ النَّبِيِّ الْمُصْطَفَى سَيِّدِنَا مُحمَّدٍ صَلَّى اللهُ عَلَيْهِ وَسَلَّمَ وَاٰلِهِ وَأَزْوَاجِهِ وَأَوْلَادِهِ وَذُرِّيَّاتِهِ الْفَــاتِحَةُ',
                'latin' => 'Ila ḫadlratin-nabiyyil-musthafâ sayyidinâ Muḫammadin shallallahu \'alaihi wa sallama wa âlihi wa azwâjihi wa awlâdihi wa dzurriyyâtihi al-fâtiḫah',
                'translation' => 'Kepada yang terhormat Nabi Muhammad ﷺ, segenap keluarga, istri-istrinya, anak-anaknya, dan keturunannya. Bacaan Al-Fatihah ini kami tujukan kepada Allah dan pahalanya untuk mereka semua. Al-Fatihah…',
            ],
            [
                'heading' => 'Tawassul Para Nabi dan Wali',
                'arabic' => 'ثُمَّ إِلَى حَضْرَةِ إِخْوَانِهِ مِنَ الْأَنْبِيَاءِ وَالْمُرْسَلِيْنَ وَالْأَوْلِيَاءِ وَالشُّهَدَاءِ وَالصَّالِحِيْنَ وَالصَّحَابَةِ وَالتَّابِعِيْنَ وَالْعُلَمَاءِ الْعَامِلِيْنَ وَالْمُصَنِّفِيْنَ الْمُخْلِصِيْنَ وَجَمِيْعِ الْمَلَائِكَةِ الْمُقَرَّبِيْنَ، خُصُوْصًا إِلَى سَيِّدِنَا الشَّيْخِ عَبْدِ الْقَادِرِ الْجِيْلَانِي وَخُصُوْصًا إِلَى مُؤَسِّسِيْ جَمْعِيَّةِ نَهْضَةِ الْعُلَمَاءِ الْفَــاتِحَةُ',
                'latin' => 'Tsumma ilâ ḫadlrati ikhwânihi minal-anbiya\'i wal-mursalîn wal-auliya\'i wasy-syuhadâ\'i wash-shâlihîn wash-shaḫâbati wat tâbi\'în wal-\'ulamâ\'il-\'âmilîn wal-mushannifînal-mukhlishîn wa jamî\'il-malâikatil-muqarrabîn, khusûshan ilâ sayyidinâsy-syaikh \'abdil qâdir al-jîlânî wa khushûshan ilâ muassisî jam\'iyyah Nahdlatil Ulama, al-fâtiḫah',
                'translation' => 'Lalu kepada segenap saudara beliau dari kalangan pada nabi, rasul, wali, syuhada, orang-orang saleh, sahabat, tabi\'in, ulama al-amilin (yang mengamalkan ilmunya), ulama penulis yang ikhlas, semua malaikat Muqarrabin, terkhusus kepada Syekh Abdul Qadir al-Jilani dan para pendiri organisasi Nahdlatul Ulama. Bacaan Al-Fatihah ini kami tujukan kepada Allah dan pahalanya untuk mereka semua. Al-Fatihah.',
            ],
            [
                'heading' => 'Tawassul Ahli Kubur',
                'arabic' => 'ثُمَّ إِلَى جَمِيْعِ أَهْلِ الْقُبُوْرِ مِنَ الْمُسْلِمِيْنَ وَالْمُسْلِمَاتِ وَالْمُؤْمِنِيْنَ وَالْمُؤْمِنَاتِ مِنْ مَشَارِقِ الْأَرْضِ إِلَى مَغَارِبِهَا بَرِّهَا وَبَحْرِهَا خُصُوْصًا إِلَى اٰبَائِنَا وَأُمَّهَاتِنَا وَأَجْدَادِنَا وَجَدَّاتِنَا وَمَشَايِخِنَا وَمَشَايِخِ مَشَايِخِنَا وَأَسَاتِذَةِ أَسَاتِذَتِنَا وَلِمَنْ أَحْسَنَ إِلَيْنَا وَلِمَنِ اجْتَمَعْنَا هٰهُنَا بِسَبَبِهِ الْفَاتِحَةُ',
                'latin' => 'Tsumma ilâ jamî\'i ahlil-qubûri minal-muslimîna wal-muslimâti wal-mu\'minîna wal-mu\'minâti min masyâriqil-ardli ilâ maghâribihâ barrihâ wa baḫrihâ khushushan ilâ abâ\'inâ wa ummahâtinâ wa ajdâdinâ wa jaddâtina wa masyâkhinâ wa masyâyikhi masyâyikhinâ wa asâtidzati asâtidzatinâ wa liman aḫsana ilainâ wa liman ijtama\'nâ hâhunâ bisababihi, al-fâtiḫah',
                'translation' => 'Kemudian kepada semua ahli kubur Muslimin, Muslimat, Mukminin, Mukminat dari Timur ke Barat, baik di laut dan di darat, khususnya bapak kami, ibu kami, kakek kami, nenek kami, guru kami, pengajar dari guru kami, mereka yang telah berbuat baik kepada kami, dan bagi ahli kubur/arwah yang menjadi sebab kami berkumpul di sini. Bacaan Al-Fatihah ini kami tujukan kepada Allah dan pahalanya untuk mereka semua. Al-Fatihah.',
            ],
        ];

        $tawasul->lines()->delete();

        foreach ($bacaan as $index => $data) {
            $tawasul->lines()->create([
                'sort_order' => $index + 1,
                'arabic' => $data['arabic'],
                'latin' => $data['latin'],
                'translation' => $data['translation'],
            ]);
        }
    }

    private function seedYasin(Amalan $yasin): void
    {
        $yasin->lines()->delete();
        $yasinData = json_decode(file_get_contents(database_path('seeders/data/yasin_lengkap.json')), true);

        foreach ($yasinData as $index => $data) {
            $yasin->lines()->create([
                'sort_order' => $index + 1,
                'arabic' => $data['arabic'],
                'latin' => $data['latin'],
                'translation' => $data['translation'],
            ]);
        }

        $this->command->info('Surat Yasin lengkap 83 ayat berhasil di-seed!');
    }

    private function seedTahlil(Amalan $tahlil): void
    {
        $tahlil->lines()->delete();

        $bacaan = require database_path('seeders/TahlilData.php');

        foreach ($bacaan as $index => $data) {
            $tahlil->lines()->create([
                'sort_order' => $index + 1,
                'heading' => $data['heading'] ?? null,
                'arabic' => $data['arabic'],
                'latin' => $data['latin'],
                'translation' => $data['translation'],
                'repeat' => $data['repeat'] ?? null,
            ]);
        }

        $this->command->info('Tahlil content seeded successfully!');
    }
}
