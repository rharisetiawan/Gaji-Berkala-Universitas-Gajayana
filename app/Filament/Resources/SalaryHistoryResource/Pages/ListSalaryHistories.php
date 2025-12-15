<?php

namespace App\Filament\Resources\SalaryHistoryResource\Pages;

use App\Filament\Resources\SalaryHistoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSalaryHistories extends ListRecords
{
    protected static string $resource = SalaryHistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
