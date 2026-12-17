<?php

namespace App\Support;

use App\Models\Event;
use App\Models\Setting;
use Illuminate\Support\Str;

/** Menyimpan event ke kalender masing-masing jamaah sebagai pengingat. */
class Pengingat
{
    private const WAKTU = 'Ymd\THis\Z';

    /** Link yang langsung membuka Google Kalender dengan isian event. */
    public static function google(Event $event): string
    {
        // Google Kalender pakai UTC untuk dates, ctz untuk zona waktu tampilan
        return 'https://calendar.google.com/calendar/render?'.http_build_query([
            'action' => 'TEMPLATE',
            'text' => $event->title,
            'dates' => $event->starts_at->utc()->format(self::WAKTU).'/'.$event->selesai()->utc()->format(self::WAKTU),
            'ctz' => 'UTC',
            'location' => (string) $event->place,
            'details' => self::keterangan($event),
        ]);
    }

    /** Isi file .ics (iPhone, Outlook, dll.), dengan pengingat sehari dan 2 jam sebelum acara. */
    public static function ics(Event $event): string
    {
        $baris = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//Majelis Tasbih Nusantara//Event//ID',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'BEGIN:VEVENT',
            'UID:event-'.$event->id.'@'.parse_url($event->url(), PHP_URL_HOST),
            'DTSTAMP:'.now()->utc()->format(self::WAKTU),
            'DTSTART:'.$event->starts_at->utc()->format(self::WAKTU),
            'DTEND:'.$event->selesai()->utc()->format(self::WAKTU),
            'SUMMARY:'.self::aman($event->title),
            'LOCATION:'.self::aman((string) $event->place),
            'DESCRIPTION:'.self::aman(self::keterangan($event)),
            'URL:'.$event->url(),
        ];

        foreach (['-P1D', '-PT2H'] as $sebelum) {
            array_push($baris, 'BEGIN:VALARM', 'ACTION:DISPLAY', 'DESCRIPTION:'.self::aman($event->title), 'TRIGGER:'.$sebelum, 'END:VALARM');
        }

        array_push($baris, 'END:VEVENT', 'END:VCALENDAR');

        return implode("\r\n", array_map(self::lipat(...), $baris))."\r\n";
    }

    private static function keterangan(Event $event): string
    {
        return implode("\n\n", array_filter([
            Str::limit(trim((string) $event->description), 600),
            $event->mapsLink() ? 'Peta: '.$event->mapsLink() : null,
            'Info lengkap: '.$event->url(),
            Setting::get('site_name'),
        ]));
    }

    /** Tanda khusus file .ics: \ ; , dan baris baru. */
    private static function aman(string $teks): string
    {
        return preg_replace('/\R/u', '\n', addcslashes($teks, '\;,'));
    }

    /** Aturan file .ics: satu baris paling panjang 75 byte, lanjutannya diawali spasi. */
    private static function lipat(string $baris): string
    {
        $hasil = '';

        while (strlen($baris) > 73) {
            $potong = mb_strcut($baris, 0, 73, 'UTF-8');
            $hasil .= $potong."\r\n ";
            $baris = substr($baris, strlen($potong));
        }

        return $hasil.$baris;
    }
}
