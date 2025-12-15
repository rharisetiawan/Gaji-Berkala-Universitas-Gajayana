<?php

namespace App\Filament\Widgets;

use App\Models\KgbSubmission;
use Carbon\Carbon;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class PriorityKgbTable extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Daftar Pegawai Perlu Diproses (Urutan Prioritas)';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                KgbSubmission::query()
                    ->where('status', '!=', 'completed')
                    ->orderBy('tmt_target', 'asc')
                    ->limit(10)
            )
            ->columns([
                Tables\Columns\TextColumn::make('priority')
                    ->label('Status Badge')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'CRITICAL' => 'danger',
                        'TELAT' => 'warning',
                        'SEGERA' => 'info',
                        'AMAN' => 'success',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('tmt_target')
                    ->label('Next TMT')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Nama Pegawai')
                    ->description(fn(KgbSubmission $record): string => 'NIP. ' . ($record->user->nip ?? '-'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('user.unit_kerja')
                    ->label('Unit Kerja'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'pending' => 'Belum Diproses',
                        'verified' => 'Menunggu Persetujuan',
                        'completed' => 'Selesai',
                        default => $state,
                    })
                    ->color(fn(string $state): string => match ($state) {
                        'pending' => 'gray',
                        'verified' => 'warning',
                        'completed' => 'success',
                        default => 'gray',
                    }),
            ])
            ->actions([
                Tables\Actions\Action::make('process')
                    ->label('Process Now')
                    ->icon('heroicon-o-arrow-right')
                    ->url(fn(KgbSubmission $record): string => route('filament.admin.resources.kgb-submissions.edit', $record)),
            ])
            ->paginated([5, 10, 25]);
    }
}
