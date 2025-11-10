<?php

namespace App\Filament\Resources\Judulcustom8Resource\Pages;

use App\Filament\Resources\Judulcustom8Resource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditJudulcustom8 extends EditRecord
{
    protected static string $resource = Judulcustom8Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
