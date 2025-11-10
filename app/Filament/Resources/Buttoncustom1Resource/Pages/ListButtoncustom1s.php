<?php

namespace App\Filament\Resources\Buttoncustom1Resource\Pages;

use App\Filament\Resources\Buttoncustom1Resource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListButtoncustom1s extends ListRecords
{
    protected static string $resource = Buttoncustom1Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
