<?php

namespace App\Filament\Resources\CustommateriResource\Pages;

use App\Filament\Resources\CustommateriResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCustommateri extends EditRecord
{
    protected static string $resource = CustommateriResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
