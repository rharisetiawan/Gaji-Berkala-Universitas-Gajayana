<?php

namespace App\Filament\Resources\KgbSubmissionResource\Pages;

use App\Filament\Resources\KgbSubmissionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKgbSubmissions extends ListRecords
{
    protected static string $resource = KgbSubmissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
