<?php

namespace App\Filament\Resources\Judulcustom2Resource\Pages;

use App\Filament\Resources\Judulcustom2Resource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditJudulcustom2 extends EditRecord
{
    protected static string $resource = Judulcustom2Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
