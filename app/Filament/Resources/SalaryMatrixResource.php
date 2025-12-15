<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SalaryMatrixResource\Pages;
use App\Models\SalaryMatrix;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SalaryMatrixResource extends Resource
{
    protected static ?string $model = SalaryMatrix::class;

    protected static ?string $navigationIcon = 'heroicon-o-table-cells';

    protected static ?string $navigationLabel = 'Matriks Gaji';

    protected static ?string $modelLabel = 'Matriks Gaji';

    protected static ?string $pluralModelLabel = 'Matriks Gaji';

    protected static ?string $navigationGroup = 'Sistem';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('grade')
                    ->label('Golongan (Pangkat)')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Contoh: III/a'),
                Forms\Components\TextInput::make('years')
                    ->label('Masa Kerja (Tahun)')
                    ->required()
                    ->numeric()
                    ->minValue(0),
                Forms\Components\TextInput::make('basic_salary')
                    ->label('Gaji Pokok')
                    ->required()
                    ->numeric()
                    ->prefix('Rp'),
                Forms\Components\Select::make('category')
                    ->label('Kategori')
                    ->options([
                        'dosen' => 'Dosen',
                        'tendik' => 'Tenaga Kependidikan',
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('grade')
                    ->label('Golongan')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('years')
                    ->label('Masa Kerja (Thn)')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('basic_salary')
                    ->label('Gaji Pokok')
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->colors([
                        'info' => 'dosen',
                        'warning' => 'tendik',
                    ]),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->label('Kategori')
                    ->options([
                        'dosen' => 'Dosen',
                        'tendik' => 'Tenaga Kependidikan',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListSalaryMatrices::route('/'),
            'create' => Pages\CreateSalaryMatrix::route('/create'),
            'edit' => Pages\EditSalaryMatrix::route('/{record}/edit'),
        ];
    }
}
