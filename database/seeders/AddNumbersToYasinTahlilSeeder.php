<?php

namespace Database\Seeders;

use App\Models\Amalan;
use Illuminate\Database\Seeder;

class AddNumbersToYasinTahlilSeeder extends Seeder
{
    public function run(): void
    {
        $tahlil = Amalan::where('slug', 'tahlil')->first();
        $yasin = Amalan::where('slug', 'yasin')->first();

        if ($tahlil) {
            $this->addNumbersToTahlil($tahlil);
        }

        if ($yasin) {
            $this->addNumbersToYasin($yasin);
        }

        $this->command->info('Added verse numbers to Tahlil and Yasin lines.');
    }

    private function addNumbersToTahlil(Amalan $amalan): void
    {
        $lines = $amalan->lines()->orderBy('sort_order')->get();

        $number = 1;
        foreach ($lines as $line) {
            $line->update(['number' => $number++]);
        }
    }

    private function addNumbersToYasin(Amalan $amalan): void
    {
        $lines = $amalan->lines()->orderBy('sort_order')->get();

        foreach ($lines as $line) {
            $line->update(['number' => $line->sort_order]);
        }
    }
}
