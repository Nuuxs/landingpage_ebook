<?php

namespace App\Filament\Resources\GambarcontohResource\Pages;

use App\Filament\Resources\GambarcontohResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGambarcontohs extends ListRecords
{
    protected static string $resource = GambarcontohResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
