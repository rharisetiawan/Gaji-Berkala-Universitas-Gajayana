<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use App\Models\SalaryMatrix;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Data Pegawai';

    protected static ?string $modelLabel = 'Pegawai';

    protected static ?string $pluralModelLabel = 'Pegawai';

    protected static ?string $navigationGroup = 'Menu Utama';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Pegawai')
                    ->schema([
                        Forms\Components\TextInput::make('nip')
                            ->label('NIP')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(30),
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true),
                        Forms\Components\TextInput::make('password')
                            ->password()
                            ->dehydrateStateUsing(fn($state) => Hash::make($state))
                            ->dehydrated(fn($state) => filled($state))
                            ->required(fn(string $context): bool => $context === 'create'),
                    ])->columns(2),

                Forms\Components\Section::make('Status Kepegawaian')
                    ->schema([
                        Forms\Components\TextInput::make('unit_kerja')
                            ->label('Unit Kerja')
                            ->maxLength(255),
                        Forms\Components\Select::make('role')
                            ->label('Role')
                            ->options([
                                'admin_hr' => 'Admin HR',
                                'yayasan' => 'Yayasan',
                                'dosen' => 'Dosen',
                                'tendik' => 'Tenaga Kependidikan',
                            ])
                            ->required()
                            ->default('tendik'),
                        Forms\Components\Select::make('current_grade_id')
                            ->label('Golongan Saat Ini')
                            ->relationship('currentGrade', 'grade')
                            ->searchable()
                            ->preload(),
                    ])->columns(3),

                Forms\Components\Section::make('Data KGB')
                    ->schema([
                        Forms\Components\DatePicker::make('last_tmt_date')
                            ->label('TMT Terakhir'),
                        Forms\Components\DatePicker::make('next_tmt_date')
                            ->label('TMT Berikutnya'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nip')
                    ->label('NIP')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('unit_kerja')
                    ->label('Unit Kerja')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('role')
                    ->label('Role')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'admin_hr' => 'danger',
                        'yayasan' => 'warning',
                        'dosen' => 'success',
                        'tendik' => 'info',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('last_tmt_date')
                    ->label('TMT Terakhir')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('next_tmt_date')
                    ->label('TMT Berikutnya')
                    ->date('d M Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('role')
                    ->options([
                        'admin_hr' => 'Admin HR',
                        'yayasan' => 'Yayasan',
                        'dosen' => 'Dosen',
                        'tendik' => 'Tenaga Kependidikan',
                    ]),
                Tables\Filters\SelectFilter::make('unit_kerja')
                    ->label('Unit Kerja')
                    ->options(fn() => User::query()->whereNotNull('unit_kerja')->distinct()->pluck('unit_kerja', 'unit_kerja')->toArray()),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
