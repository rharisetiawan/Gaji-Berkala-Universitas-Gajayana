<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SalaryHistoryResource\Pages;
use App\Models\SalaryHistory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SalaryHistoryResource extends Resource
{
    protected static ?string $model = SalaryHistory::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationLabel = 'Riwayat Gaji';

    protected static ?string $modelLabel = 'Riwayat Gaji';

    protected static ?string $pluralModelLabel = 'Riwayat Gaji';

    protected static ?string $navigationGroup = 'Menu Utama';

    protected static ?int $navigationSort = 3;

    public static function canCreate(): bool
    {
        return false; // Audit trail should be read-only created by system
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->label('Pegawai')
                    ->relationship('user', 'name')
                    ->required(),
                Forms\Components\TextInput::make('grade')
                    ->label('Golongan')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('basic_salary')
                    ->label('Gaji Pokok')
                    ->required()
                    ->numeric()
                    ->prefix('Rp'),
                Forms\Components\DatePicker::make('tmt_date')
                    ->label('TMT')
                    ->required(),
                Forms\Components\Textarea::make('notes')
                    ->label('Catatan')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Proses')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Nama Pegawai')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.nip')
                    ->label('NIP')
                    ->searchable(),
                Tables\Columns\TextColumn::make('grade')
                    ->label('Golongan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('basic_salary')
                    ->label('Gaji Pokok')
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('tmt_date')
                    ->label('TMT')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('notes')
                    ->label('Catatan')
                    ->limit(30),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                //
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSalaryHistories::route('/'),
            // 'create' => Pages\CreateSalaryHistory::route('/create'),
            // 'edit' => Pages\EditSalaryHistory::route('/{record}/edit'),
        ];
    }
}
