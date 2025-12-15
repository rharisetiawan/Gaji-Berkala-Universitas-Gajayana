<?php

namespace App\Filament\Resources\SalaryMatrixResource\Pages;

use App\Filament\Resources\SalaryMatrixResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSalaryMatrices extends ListRecords
{
    protected static string $resource = SalaryMatrixResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
