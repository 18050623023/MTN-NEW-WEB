<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Setting;

class AboutController extends Controller
{
    public function __invoke()
    {
        return view('pages.about', [
            'locations' => Location::query()->ordered()->get(),
            'photo' => Setting::photoUrl(),
        ]);
    }
}
