<?php

namespace App\Filament\Resources\Buttoncustom1Resource\Pages;

use App\Filament\Resources\Buttoncustom1Resource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditButtoncustom1 extends EditRecord
{
    protected static string $resource = Buttoncustom1Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
