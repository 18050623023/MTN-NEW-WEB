<?php

namespace App\Models;

use App\Support\Huruf;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Throwable;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    protected static ?array $cache = null;

    public static function defaults(): array
    {
        return [
            'site_name' => 'Majelis Tasbih Nusantara',
            'tagline' => 'Himpunan amalan Sang Sakaguru',
            'announcement' => null,
            'hijri_ikhbar' => null,

            ...Huruf::BAWAAN,

            'hero_eyebrow' => 'Himpunan Dzikir & Wirid',
            'hero_title' => 'Upaya merawat ikatan ruhani melalui amalan Sang Sakaguru',
            'hero_text' => 'Amaliyah peninggalan Abuya KH. DR. Muhammad Dhiyauddin Qushwandhi, terhimpun rapi untuk dibaca, didengar, dan diamalkan dengan istikomah dari mana saja.',
            'sakaguru_label' => 'Sang Sakaguru',
            'sakaguru_name' => 'KH. DR. Muhammad Dhiyauddin Qushwandhi',
            'sakaguru_photo' => null,

            'about_title' => 'Agar robithoh ruhani senantiasa tersambung kepada Sang Guru',
            'about_body' => "Website ini diinisiasi dan didedikasikan untuk keluarga besar jamaah Majelis Tasbih Nusantara, agar amaliyah peninggalan Abuya KH. DR. Muhammad Dhiyauddin Qushwandhi mudah diakses kapan saja, melalui laku mudawamah dan istikomah.\n\nMasih banyak amalan warisan Sang Sakaguru yang sedang kami kumpulkan dan kodifikasikan, sehingga sebagian mungkin belum tersedia. Mohon doanya agar himpunan ini segera rampung.",
            'about_closing' => 'Selamat membersamai Sang Guru sepanjang masa melalui laku ajeg istikomah.',

            'telegram_url' => 'https://t.me/MajelisTasbihNusantara',
            'facebook_url' => 'https://facebook.com/kang.kajawi',
            'instagram_url' => null,
            'youtube_url' => null,

            'footer_text' => 'Website resmi Majelis Tasbih Nusantara. Himpunan dzikir dan wirid warisan Sang Sakaguru.',
            'developer_credit' => null,

            'show_prayer_schedule' => true,
        ];
    }

    /** Semua pengaturan (nilai tersimpan menimpa bawaan). Aman dipanggil sebelum install. */
    public static function allAsArray(): array
    {
        if (static::$cache !== null) {
            return static::$cache;
        }

        $values = static::defaults();

        try {
            if (Schema::hasTable('settings')) {
                foreach (static::query()->pluck('value', 'key') as $key => $value) {
                    $values[$key] = $value;
                }
            }
        } catch (Throwable) {
            // Database belum siap: pakai nilai bawaan.
        }

        return static::$cache = $values;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return static::allAsArray()[$key] ?? $default;
    }

    public static function put(string $key, mixed $value): void
    {
        static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value],
        );

        static::$cache = null;
    }

    /** Foto Sang Sakaguru: unggahan pengurus, atau foto bawaan situs. */
    public static function photoUrl(): string
    {
        $path = static::get('sakaguru_photo');

        if (filled($path)) {
            return Storage::disk('uploads')->url($path);
        }

        return static::gambar('images/sakaguru.webp');
    }

    /** ?v= supaya HP jamaah tidak terus memakai gambar lama yang sudah tersimpan. */
    public static function gambar(string $path): string
    {
        return asset($path).'?v='.(is_file(public_path($path)) ? filemtime(public_path($path)) : 0);
    }
}
