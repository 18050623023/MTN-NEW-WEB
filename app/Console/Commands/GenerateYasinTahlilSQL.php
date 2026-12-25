<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Category;
use App\Models\Amalan;

class GenerateYasinTahlilSQL extends Command
{
    protected $signature = 'app:generate-yasin-tahlil-sql';
    protected $description = 'Generate SQL with Yasin Tahlil Tawassul data';

    public function handle()
    {
        $output = "-- Yasin Tahlil Tawassul Data\n";
        $output .= "-- Generated: " . date('Y-m-d H:i:s') . "\n\n";

        // Category
        $category = Category::firstOrCreate(
            ['name' => 'Yasin Tahlil'],
            ['slug' => 'yasin-tahlil', 'description' => 'Yasin, Tawassul, dan Tahlil']
        );

        $output .= "-- Category: Yasin Tahlil\n";
        $output .= "INSERT INTO categories (name, slug, description, created_at, updated_at)\n";
        $output .= "VALUES ('Yasin Tahlil', 'yasin-tahlil', 'Yasin, Tawassul, dan Tahlil', NOW(), NOW())\n";
        $output .= "ON DUPLICATE KEY UPDATE name=name;\n\n";

        // Tawassul
        $tawasul = Amalan::firstOrCreate(
            ['slug' => 'tawasul'],
            [
                'category_id' => $category->id,
                'title' => 'Tawassul',
                'is_published' => true,
            ]
        );

        $output .= "-- Amalan: Tawassul (ID: {$tawasul->id})\n";
        $output .= "INSERT INTO amalans (id, category_id, title, slug, is_published, created_at, updated_at)\n";
        $output .= "VALUES ({$tawasul->id}, {$category->id}, 'Tawassul', 'tawasul', 1, NOW(), NOW())\n";
        $output .= "ON DUPLICATE KEY UPDATE title=title;\n\n";

        $bacaan = [
            [
                'heading' => 'Tawassul Al-Fatihah',
                'arabic' => 'إِلَى حَضْرَةِ النَّبِيِّ الْمُصْطَفَى سَيِّدِنَا مُحمَّدٍ صَلَّى اللهُ عَلَيْهِ وَسَلَّمَ وَاٰلِهِ وَأَزْوَاجِهِ وَأَوْلَادِهِ وَذُرِّيَّاتِهِ الْفــاتِحَةُ',
                'latin' => 'Ila ḫadlratin-nabiyyil-musthafâ sayyidinâ Muḫammadin shallallahu \'alaihi wa sallama wa âlihi wa azwâjihi wa awlâdihi wa dzurriyyâtihi al-fâtiḫah',
                'translation' => 'Kepada yang terhormat Nabi Muhammad ﷺ, segenap keluarga, istri-istrinya, anak-anaknya, dan keturunannya. Bacaan Al-Fatihah ini kami tujukan kepada Allah dan pahalanya untuk mereka semua. Al-Fatihah…',
            ],
            [
                'heading' => 'Tawassul Para Nabi dan Wali',
                'arabic' => 'ثُمَّ إِلَى حَضْرَةِ إِخْوَانِهِ مِنَ الْأَنْبِيَاءِ وَالْمُرْسَلِيْنَ وَالْأَوْلِيَاءِ وَالشُّهَدَاءِ وَالصَّالِحِيْنَ وَالصَّحَابَةِ وَالتَّابِعِيْنَ وَالْعُلَمَاءِ الْعَامِلِيْنَ وَالْمُصَنِّفِيْنَ الْمُخْلِصِيْنَ وَجَمِيْعِ الْمَلَائِكَةِ الْمُقَرَّبِيْنَ، خُصُوْصًا إِلَى سَيِّدِنَا الشَّيْخِ عَبْدِ الْقَادِرِ الْجِيْلَانِي وَخُصُوْصًا إِلَى مُؤَسِّسِيْ جَمْعِيَّةِ نَهْضَةِ الْعُلَمَاءِ الْفـاتِحَةُ',
                'latin' => 'Tsumma ilâ ḫadlrati ikhwânihi minal-anbiya\'i wal-mursalîn wal-auliya\'i wasy-syuhadâ\'i wash-shâlihîn wash-shaḫâbati wat tâbi\'în wal-\'ulamâ\'il-\'âmilîn wal-mushannifînal-mukhlishîn wa jamî\'il-malâikatil-muqarrabîn, khusûshan ilâ sayyidinâsy-syaikh \'abdil qâdir al-jîlânî wa khushûshan ilâ muassisî jam\'iyyah Nahdlatil Ulama, al-fâtiḫah',
                'translation' => 'Lalu kepada segenap saudara beliau dari kalangan pada nabi, rasul, wali, syuhada, orang-orang saleh, sahabat, tabi\'in, ulama al-amilin, ulama penulis yang ikhlas, semua malaikat Muqarrabin, terkhusus kepada Syekh Abdul Qadir al-Jilani dan para pendiri organisasi Nahdlatul Ulama. Al-Fatihah.',
            ],
            [
                'heading' => 'Tawassul Ahli Kubur',
                'arabic' => 'ثُمَّ إِلَى جَمِيْعِ أَهْلِ الْقُبُوْرِ مِنَ الْمُسْلِمِيْنَ وَالْمُسْلِمَاتِ وَالْمُؤْمِنِيْنَ وَالْمُؤْمِنَاتِ مِنْ مَشَارِقِ الْأَرْضِ إِلَى مَغَارِبِهَا بَرِّهَا وَبَحْرِهَا خُصُوْصًا إِلَى اٰبَائِنَا وَأُمَّهَاتِنَا وَأَجْدَادِنَا وَجَدَّاتِنَا وَمَشَايِخِنَا وَمَشَايِخِ مَشَايِخِنَا وَأَسَاتِذَةِ أَسَاتِذَتِنَا وَلِمَنْ أَحْسَنَ إِلَيْنَا وَلِمَنِ اجْتَمَعْنَا هٰهُنَا بِسَبَبِهِ الْفـاتِحَةُ',
                'latin' => 'Tsumma ilâ jamî\'i ahlil-qubûri minal-muslimîna wal-muslimâti wal-mu\'minîna wal-mu\'minâti min masyâriqil-ardli ilâ maghâribihâ barrihâ wa baḫrihâ khushushan ilâ abâ\'inâ wa ummahâtinâ wa ajdâdinâ wa jaddâtina wa masyâkhinâ wa masyâyikhi masyâyikhinâ wa asâtidzati asâtidzatinâ wa liman aḫsana ilainâ wa liman ijtama\'nâ hâhunâ bisababihi, al-fâtiḫah',
                'translation' => 'Kemudian kepada semua ahli kubur Muslimin, Muslimat, Mukminin, Mukminat dari Timur ke Barat, baik di laut dan di darat, khususnya bapak ibu kakek nenek, guru, pengajar guru, yang berbuat baik, dan ahli kubur yang jadi sebab berkumpul. Al-Fatihah.',
            ],
        ];

        $this->seedLines($tawasul->id, $bacaan, $output, 'Tawassul');

        // Yasin
        $yasin = Amalan::firstOrCreate(
            ['slug' => 'yasin'],
            [
                'category_id' => $category->id,
                'title' => 'Yasin',
                'is_published' => true,
            ]
        );

        $output .= "-- Amalan: Yasin (ID: {$yasin->id})\n";
        $output .= "INSERT INTO amalans (id, category_id, title, slug, is_published, created_at, updated_at)\n";
        $output .= "VALUES ({$yasin->id}, {$category->id}, 'Yasin', 'yasin', 1, NOW(), NOW())\n";
        $output .= "ON DUPLICATE KEY UPDATE title=title;\n\n";

        $yasinData = json_decode(file_get_contents(database_path('seeders/data/yasin_lengkap.json')), true);
        $this->seedLines($yasin->id, $yasinData, $output, 'Yasin');

        // Tahlil
        $tahlil = Amalan::firstOrCreate(
            ['slug' => 'tahlil'],
            [
                'category_id' => $category->id,
                'title' => 'Tahlil',
                'is_published' => true,
            ]
        );

        $output .= "-- Amalan: Tahlil (ID: {$tahlil->id})\n";
        $output .= "INSERT INTO amalans (id, category_id, title, slug, is_published, created_at, updated_at)\n";
        $output .= "VALUES ({$tahlil->id}, {$category->id}, 'Tahlil', 'tahlil', 1, NOW(), NOW())\n";
        $output .= "ON DUPLICATE KEY UPDATE title=title;\n\n";

        $tahlilData = require database_path('seeders/TahlilData.php');
        $this->seedLines($tahlil->id, $tahlilData, $output, 'Tahlil');

        // Output SQL
        $filepath = storage_path('app/public/yasin_tahlil_sql.sql');
        file_put_contents($filepath, $output);

        $this->info("SQL generated: {$filepath}");
        return 0;
    }

    private function seedLines(int $amalanId, array $bacaan, string &$output, string $name): void
    {
        $output .= "-- AmalanLines for {$name}\n";
        foreach ($bacaan as $index => $data) {
            $heading = DB::connection()->getPdo()->quote($data['heading'] ?? '');
            $arabic = DB::connection()->getPdo()->quote($data['arabic']);
            $latin = DB::connection()->getPdo()->quote($data['latin']);
            $translation = DB::connection()->getPdo()->quote($data['translation']);
            $repeat = isset($data['repeat']) ? (int)$data['repeat'] : 'NULL';

            $output .= "INSERT INTO amalan_lines (amalan_id, sort_order, heading, arabic, latin, translation, repeat, created_at, updated_at)\n";
            $output .= "VALUES ({$amalanId}, " . ($index + 1) . ", {$heading}, {$arabic}, {$latin}, {$translation}, {$repeat}, NOW(), NOW())\n";
            $output .= "ON DUPLICATE KEY UPDATE heading=VALUES(heading);\n\n";
        }
    }
}
