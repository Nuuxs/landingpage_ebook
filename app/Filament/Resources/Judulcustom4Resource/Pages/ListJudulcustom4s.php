<?php

namespace App\Filament\Resources\Judulcustom4Resource\Pages;

use App\Filament\Resources\Judulcustom4Resource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListJudulcustom4s extends ListRecords
{
    protected static string $resource = Judulcustom4Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
}
