<?php

namespace App\Filament\Resources\Judulcustom2Resource\Pages;

use App\Filament\Resources\Judulcustom2Resource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListJudulcustom2s extends ListRecords
{
    protected static string $resource = Judulcustom2Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
}
