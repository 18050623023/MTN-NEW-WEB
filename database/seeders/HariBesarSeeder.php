<?php

namespace Database\Seeders;

use App\Models\Amalan;
use App\Models\HariBesar;
use Illuminate\Database\Seeder;

/** Hari besar Islam yang diperingati warga NU. Aman dijalankan berulang. */
class HariBesarSeeder extends Seeder
{
    /** [nama, bulan, tanggal, lama (hari), keterangan, slug amalan terkait] */
    protected const HIJRIAH = [
        ['Tahun Baru Islam', 1, 1, 1, 'Doa akhir tahun dibaca sebelum magrib, doa awal tahun sesudahnya.', 'doa-muharrom'],
        ["Hari Tasu'a", 1, 9, 1, "Disunnahkan puasa Tasu'a.", null],
        ['Hari Asyura', 1, 10, 1, 'Disunnahkan puasa Asyura dan menyantuni anak yatim.', null],
        ['Rebo Wekasan', 2, 0, 1, 'Rabu terakhir bulan Safar.', 'doa-shofar-rebo-wekasan'],
        ['Maulid Nabi Muhammad SAW', 3, 12, 1, 'Hari kelahiran Nabi Muhammad SAW.', null],
        ['Haul Syekh Abdul Qadir al-Jailani', 4, 11, 1, 'Haul Sulthanul Auliya, biasa diisi manaqib.', null],
        ['Harlah NU', 7, 16, 1, 'NU berdiri pada 16 Rajab 1344 H.', null],
        ["Isra Mi'raj", 7, 27, 1, "Peringatan Isra Mi'raj Nabi Muhammad SAW.", null],
        ["Nisfu Sya'ban", 8, 15, 1, "Malam Nisfu Sya'ban dimulai magrib sehari sebelumnya.", 'wirid-syaban'],
        ['Awal Ramadhan', 9, 1, 1, 'Tarawih pertama dimulai malam sebelumnya.', 'kidung-marhaban-ya-ramadhan'],
        ["Nuzulul Qur'an", 9, 17, 1, "Peringatan turunnya Al-Qur'an.", null],
        ['Idul Fitri', 10, 1, 2, 'Takbiran dimulai malam sebelumnya.', 'takbiran'],
        ['Lebaran Ketupat', 10, 8, 1, 'Kupatan, sesudah puasa enam hari Syawal.', null],
        ['Hari Tarwiyah', 12, 8, 1, 'Disunnahkan puasa Tarwiyah.', 'doa-dzulhijjah'],
        ['Hari Arafah', 12, 9, 1, 'Disunnahkan puasa Arafah.', 'doa-arofah'],
        ['Idul Adha', 12, 10, 1, 'Takbiran dimulai malam sebelumnya.', 'takbiran'],
        ['Hari Tasyrik', 12, 11, 3, 'Tidak boleh berpuasa pada hari-hari ini.', null],
    ];

    protected const MASEHI = [
        ['Harlah NU (Masehi)', 1, 31, 1, 'NU berdiri pada 31 Januari 1926.', null],
        ['Hari Santri Nasional', 10, 22, 1, 'Mengenang Resolusi Jihad NU 22 Oktober 1945.', null],
    ];

    public function run(): void
    {
        foreach (['hijriah' => self::HIJRIAH, 'masehi' => self::MASEHI] as $kalender => $daftar) {
            foreach ($daftar as [$nama, $bulan, $tanggal, $lama, $keterangan, $slug]) {
                $hari = HariBesar::query()->firstOrCreate(
                    ['name' => $nama],
                    ['calendar' => $kalender, 'month' => $bulan, 'day' => $tanggal, 'days' => $lama, 'description' => $keterangan],
                );

                if ($slug && ! $hari->amalan_id) {
                    $hari->update(['amalan_id' => Amalan::query()->where('slug', $slug)->value('id')]);
                }
            }
        }
    }
}
