<?php

namespace App\Filament\Resources\Custom3Resource\Pages;

use App\Filament\Resources\Custom3Resource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCustom3 extends EditRecord
{
    protected static string $resource = Custom3Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
