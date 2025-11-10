<?php

namespace App\Filament\Resources\Judulcustom4Resource\Pages;

use App\Filament\Resources\Judulcustom4Resource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditJudulcustom4 extends EditRecord
{
    protected static string $resource = Judulcustom4Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
