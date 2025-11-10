<?php

namespace App\Filament\Resources\GambarcontohResource\Pages;

use App\Filament\Resources\GambarcontohResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGambarcontoh extends EditRecord
{
    protected static string $resource = GambarcontohResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
