<?php

namespace App\Filament\Resources\Judulcustom6Resource\Pages;

use App\Filament\Resources\Judulcustom6Resource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditJudulcustom6 extends EditRecord
{
    protected static string $resource = Judulcustom6Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
