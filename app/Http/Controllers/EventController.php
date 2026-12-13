<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Support\Pengingat;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function index()
    {
        return view('pages.event', [
            'mendatang' => Event::query()->published()->mendatang()->orderBy('starts_at')->get(),
            'galeri' => Event::query()->published()->lewat()->orderByDesc('starts_at')->paginate(12)->fragment('galeri'),
        ]);
    }

    public function show(Event $event)
    {
        abort_unless($event->is_published, 404);

        return view('pages.event-detail', ['event' => $event]);
    }

    /** File kalender (.ics) untuk pengingat di HP jamaah. */
    public function kalender(Event $event)
    {
        abort_unless($event->is_published, 404);

        return response(Pengingat::ics($event), 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'inline; filename="'.(Str::slug($event->title) ?: 'event').'.ics"',
        ]);
    }
}
