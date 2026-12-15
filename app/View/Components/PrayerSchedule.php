<?php

namespace App\View\Components;

use App\Models\Location;
use App\Models\PrayerTime;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class PrayerSchedule extends Component
{
    // Sengaja kosong: tidak ada lokasi default. Jadwal diisi JS dari
    // koordinat browser pengunjung (GET /adzan-sekarang).
    public ?Location $location = null;
    public ?PrayerTime $prayerTime = null;
    public ?array $nextPrayer = null;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.prayer-schedule');
    }
}
