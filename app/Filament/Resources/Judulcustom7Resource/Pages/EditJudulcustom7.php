<?php

namespace App\Filament\Resources\Judulcustom7Resource\Pages;

use App\Filament\Resources\Judulcustom7Resource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditJudulcustom7 extends EditRecord
{
    protected static string $resource = Judulcustom7Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
