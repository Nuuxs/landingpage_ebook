<?php

namespace App\Filament\Resources\Judulcustom7Resource\Pages;

use App\Filament\Resources\Judulcustom7Resource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListJudulcustom7s extends ListRecords
{
    protected static string $resource = Judulcustom7Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
}
