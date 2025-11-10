<?php

namespace App\Filament\Resources\Judulcustom8Resource\Pages;

use App\Filament\Resources\Judulcustom8Resource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListJudulcustom8s extends ListRecords
{
    protected static string $resource = Judulcustom8Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
}
