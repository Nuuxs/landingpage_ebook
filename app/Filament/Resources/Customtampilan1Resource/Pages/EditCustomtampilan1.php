<?php

namespace App\Filament\Resources\Customtampilan1Resource\Pages;

use App\Filament\Resources\Customtampilan1Resource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCustomtampilan1 extends EditRecord
{
    protected static string $resource = Customtampilan1Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
