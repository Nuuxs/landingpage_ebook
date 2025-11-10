<?php

namespace App\Filament\Widgets;

use App\Models\gambarcontoh;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\komentar;
use App\Models\Paket;

class StatsDashboard extends BaseWidget
{
    protected function getStats(): array
    {

        $countkomentar = komentar::count();
        $countgambar = gambarcontoh::count();
        $countpaket = Paket::count();
        return [
            Stat::make('jumlah komentar', $countkomentar . ' komentar'),
            Stat::make('jumlah contoh isi buku', $countgambar . ' gambar'),
            Stat::make('jumlah paket harga', $countpaket . ' paket'),

        ];
    }

            protected static ?string $title = 'Dashboard';

}
