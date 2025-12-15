<?php

namespace App\Filament\Resources\SalaryMatrixResource\Pages;

use App\Filament\Resources\SalaryMatrixResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSalaryMatrix extends EditRecord
{
    protected static string $resource = SalaryMatrixResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
