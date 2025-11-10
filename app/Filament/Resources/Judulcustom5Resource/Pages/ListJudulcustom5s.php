<?php

namespace App\Filament\Resources\Judulcustom5Resource\Pages;

use App\Filament\Resources\Judulcustom5Resource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListJudulcustom5s extends ListRecords
{
    protected static string $resource = Judulcustom5Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
}
