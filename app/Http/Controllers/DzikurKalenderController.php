<?php

namespace App\Http\Controllers;

use App\Models\Amalan;

class DzikurKalenderController extends Controller
{
    public function __invoke($slug)
    {
        // Resolve amalan dari slug
        $amalan = Amalan::where('slug', $slug)->firstOrFail();

        // Generate iCalendar format dengan dua event (pagi dan petang)
        // Gunakan timezone Indonesia (WIB = UTC+7)
        $now = now('Asia/Jakarta');
        $today = $now->format('Ymd');

        $ics = "BEGIN:VCALENDAR\r\n";
        $ics .= "VERSION:2.0\r\n";
        $ics .= "PRODID:-//Majelis Tasbih Nusantara//MTN//ID\r\n";
        $ics .= "CALSCALE:GREGORIAN\r\n";
        $ics .= "X-WR-TIMEZONE:Asia/Jakarta\r\n";

        // Event 1: Dzikir Pagi (05:00-06:00 WIB)
        $start_pagi = sprintf('%sT050000', $today);
        $end_pagi = sprintf('%sT060000', $today);
        
        $ics .= "BEGIN:VEVENT\r\n";
        $ics .= "UID:" . md5($amalan->slug . '-pagi@majelistasbihnusantara.com') . "\r\n";
        $ics .= "DTSTAMP:" . $now->format('Ymd\\THis') . "\r\n";
        $ics .= "DTSTART;TZID=Asia/Jakarta:$start_pagi\r\n";
        $ics .= "DTEND;TZID=Asia/Jakarta:$end_pagi\r\n";
        $ics .= "SUMMARY:" . $this->escapeIcs($amalan->title . " (Pagi)") . "\r\n";
        $ics .= "DESCRIPTION:" . $this->escapeIcs("Waktu dzikir pagi. Mari amalkan dengan khusyu' bersama Majelis Tasbih Nusantara.") . "\r\n";
        $ics .= "LOCATION:Majelis Tasbih Nusantara\r\n";
        $ics .= "RRULE:FREQ=DAILY\r\n";
        $ics .= "END:VEVENT\r\n";

        // Event 2: Dzikir Petang (15:30-16:00 WIB)
        $start_petang = sprintf('%sT153000', $today);
        $end_petang = sprintf('%sT160000', $today);
        
        $ics .= "BEGIN:VEVENT\r\n";
        $ics .= "UID:" . md5($amalan->slug . '-petang@majelistasbihnusantara.com') . "\r\n";
        $ics .= "DTSTAMP:" . $now->format('Ymd\\THis') . "\r\n";
        $ics .= "DTSTART;TZID=Asia/Jakarta:$start_petang\r\n";
        $ics .= "DTEND;TZID=Asia/Jakarta:$end_petang\r\n";
        $ics .= "SUMMARY:" . $this->escapeIcs($amalan->title . " (Petang)") . "\r\n";
        $ics .= "DESCRIPTION:" . $this->escapeIcs("Waktu dzikir petang. Mari amalkan dengan khusyu' bersama Majelis Tasbih Nusantara.") . "\r\n";
        $ics .= "LOCATION:Majelis Tasbih Nusantara\r\n";
        $ics .= "RRULE:FREQ=DAILY\r\n";
        $ics .= "END:VEVENT\r\n";

        $ics .= "END:VCALENDAR\r\n";

        return response($ics)
            ->header('Content-Type', 'text/calendar; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="dzikir-' . $amalan->slug . '.ics"');
    }

    /**
     * Escape special characters untuk iCalendar format
     */
    private function escapeIcs(string $text): string
    {
        return str_replace(
            ['\\', ',', ';', '\n'],
            ['\\\\', '\\,', '\\;', '\\n'],
            $text
        );
    }
}
