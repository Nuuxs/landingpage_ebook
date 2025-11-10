<?php

namespace App\Filament\Resources\Customtampilan1Resource\Pages;

use App\Filament\Resources\Customtampilan1Resource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCustomtampilan1s extends ListRecords
{
    protected static string $resource = Customtampilan1Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
}
