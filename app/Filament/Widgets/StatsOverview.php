<?php

namespace App\Filament\Widgets;

use App\Models\Amalan;
use App\Support\Hijri;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $total = Amalan::query()->count();
        $typed = Amalan::query()->has('lines')->count();
        $audio = Amalan::query()->where(fn ($q) => $q->whereNotNull('audio_file')->orWhereNotNull('audio_url'))->count();
        $views = (int) Amalan::query()->sum('views');
        $hijri = Hijri::date();

        return [
            Stat::make('Total amalan', $total)
                ->description(Amalan::query()->where('is_published', true)->count().' tampil di website')
                ->descriptionIcon('heroicon-m-book-open'),
            Stat::make('Teks sudah diketik', $typed.' / '.$total)
                ->description($total - $typed > 0 ? ($total - $typed).' amalan masih berupa PDF' : 'Semua sudah berupa teks')
                ->color($typed < $total ? 'warning' : 'success')
                ->descriptionIcon('heroicon-m-pencil-square'),
            Stat::make('Tembang & audio', $audio)
                ->description('amalan dengan pemutar audio')
                ->descriptionIcon('heroicon-m-musical-note'),
            Stat::make('Total dibuka', number_format($views, 0, ',', '.'))
                ->description('Hari ini '.Hijri::label())
                ->descriptionIcon('heroicon-m-calendar-days'),
        ];
    }
}
