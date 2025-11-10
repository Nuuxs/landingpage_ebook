<?php

namespace App\Filament\Resources\Judulcustom3Resource\Pages;

use App\Filament\Resources\Judulcustom3Resource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListJudulcustom3s extends ListRecords
{
    protected static string $resource = Judulcustom3Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
}
