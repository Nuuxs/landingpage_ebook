<?php

namespace App\Filament\Resources\Custom2Resource\Pages;

use App\Filament\Resources\Custom2Resource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCustom2s extends ListRecords
{
    protected static string $resource = Custom2Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
