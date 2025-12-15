<?php

namespace App\Filament\Resources\KgbSubmissionResource\Pages;

use App\Filament\Resources\KgbSubmissionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKgbSubmission extends EditRecord
{
    protected static string $resource = KgbSubmissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
