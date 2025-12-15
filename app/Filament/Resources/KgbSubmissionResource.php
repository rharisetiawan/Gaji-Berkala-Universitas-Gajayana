<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KgbSubmissionResource\Pages;
use App\Models\KgbSubmission;
use App\Models\SalaryHistory;
use App\Models\User;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class KgbSubmissionResource extends Resource
{
    protected static ?string $model = KgbSubmission::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-check';

    protected static ?string $navigationLabel = 'Riwayat KGB';

    protected static ?string $modelLabel = 'Pengajuan KGB';

    protected static ?string $pluralModelLabel = 'Pengajuan KGB';

    protected static ?string $navigationGroup = 'Menu Utama';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Pengajuan')
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->label('Pegawai')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(function ($state, Forms\Set $set) {
                                if ($state) {
                                    $user = User::find($state);
                                    if ($user && $user->currentGrade) {
                                        $set('old_salary', $user->currentGrade->basic_salary);
                                    }
                                }
                            }),
                        Forms\Components\Select::make('status')
                            ->options([
                                'pending' => 'Menunggu',
                                'verified' => 'Terverifikasi',
                                'completed' => 'Selesai',
                            ])
                            ->required()
                            ->default('pending'),
                        Forms\Components\DatePicker::make('tmt_target')
                            ->label('TMT Target')
                            ->required(),
                    ])->columns(3),

                Forms\Components\Section::make('Data Gaji')
                    ->schema([
                        Forms\Components\TextInput::make('old_salary')
                            ->label('Gaji Lama')
                            ->numeric()
                            ->prefix('Rp')
                            ->disabled(),
                        Forms\Components\TextInput::make('new_salary')
                            ->label('Gaji Baru')
                            ->numeric()
                            ->prefix('Rp'),
                    ])->columns(2),

                Forms\Components\Section::make('Dokumen Pendukung')
                    ->schema([
                        Forms\Components\FileUpload::make('file_skp')
                            ->label('File SKP')
                            ->disk('s3')
                            ->directory('kgb-documents')
                            ->acceptedFileTypes(['application/pdf']),
                        Forms\Components\FileUpload::make('file_cover_letter_signed')
                            ->label('Surat Pengantar Ditandatangani')
                            ->disk('s3')
                            ->directory('kgb-documents')
                            ->acceptedFileTypes(['application/pdf']),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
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
                    })
                    ->sortable(query: function ($query, $direction) {
                        return $query->orderBy('tmt_target', $direction);
                    }),
                Tables\Columns\TextColumn::make('tmt_target')
                    ->label('Next TMT')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Nama Pegawai')
                    ->description(fn(KgbSubmission $record): string => 'NIP. ' . ($record->user->nip ?? '-'))
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.unit_kerja')
                    ->label('Unit Kerja')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'pending' => 'gray',
                        'verified' => 'warning',
                        'completed' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'pending' => 'Menunggu',
                        'verified' => 'Terverifikasi',
                        'completed' => 'Selesai',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('old_salary')
                    ->label('Gaji Lama')
                    ->money('IDR')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('new_salary')
                    ->label('Gaji Baru')
                    ->money('IDR')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('tmt_target', 'asc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'verified' => 'Verified',
                        'completed' => 'Completed',
                    ]),
                Tables\Filters\SelectFilter::make('priority')
                    ->label('Prioritas')
                    ->options([
                        'CRITICAL' => 'CRITICAL (>4 tahun)',
                        'TELAT' => 'TELAT',
                        'SEGERA' => 'SEGERA',
                        'AMAN' => 'AMAN',
                    ])
                    ->query(function ($query, array $data) {
                        $now = Carbon::now();
                        return match ($data['value'] ?? null) {
                            'CRITICAL' => $query->where('tmt_target', '<', $now->copy()->subYears(4)),
                            'TELAT' => $query->where('tmt_target', '<', $now)->where('tmt_target', '>=', $now->copy()->subYears(4)),
                            'SEGERA' => $query->where('tmt_target', '>=', $now)->where('tmt_target', '<=', $now->copy()->addMonths(3)),
                            'AMAN' => $query->where('tmt_target', '>', $now->copy()->addMonths(3)),
                            default => $query,
                        };
                    }),
            ])
            ->actions([
                Tables\Actions\Action::make('print')
                    ->label('Cetak Surat')
                    ->icon('heroicon-o-printer')
                    ->url(fn(KgbSubmission $record) => route('print.surat-pengantar', $record))
                    ->openUrlInNewTab(),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                // THE CATCH-UP MECHANISM - Finalize Action
                Tables\Actions\Action::make('finalize')
                    ->label('Finalize')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn(KgbSubmission $record): bool => $record->status !== 'completed')
                    ->requiresConfirmation()
                    ->modalHeading('Finalisasi KGB')
                    ->modalDescription('Apakah Anda yakin ingin menyelesaikan pengajuan KGB ini? Sistem akan otomatis membuat pengajuan berikutnya jika masih ada keterlambatan.')
                    ->action(function (KgbSubmission $record) {
                        // 1. Mark submission as completed
                        $record->update(['status' => 'completed']);

                        // 2. Update user's last_tmt_date and next_tmt_date
                        $user = $record->user;
                        $newLastTmt = Carbon::parse($record->tmt_target);
                        $newNextTmt = $newLastTmt->copy()->addYears(2);

                        $user->update([
                            'last_tmt_date' => $newLastTmt,
                            'next_tmt_date' => $newNextTmt,
                        ]);

                        // 3. Create salary history record
                        SalaryHistory::create([
                            'user_id' => $user->id,
                            'grade' => $user->currentGrade?->grade ?? 'N/A',
                            'basic_salary' => $record->new_salary ?? $record->old_salary,
                            'tmt_date' => $record->tmt_target,
                            'notes' => 'KGB processed via SI-KGB system',
                        ]);

                        // 4. CATCH-UP CHECK: If next TMT is still overdue, create new submission
                        // TARGET TMT RULE: Always calculate next_tmt_date = last_tmt_date + 2 Years
                        if ($newNextTmt->lte(Carbon::now())) {
                            KgbSubmission::create([
                                'user_id' => $user->id,
                                'status' => 'pending',
                                'tmt_target' => $newNextTmt,
                                'old_salary' => $record->new_salary,
                            ]);

                            Notification::make()
                                ->title('Peringatan Susulan KGB')
                                ->body("Pengajuan KGB baru telah dibuat untuk periode " . $newNextTmt->format('d M Y') . " karena pegawai masih memiliki keterlambatan.")
                                ->warning()
                                ->send();
                        } else {
                            Notification::make()
                                ->title('KGB Berhasil')
                                ->body("Pengajuan KGB berhasil difinalisasi. Pegawai up-to-date hingga " . $newNextTmt->format('d M Y'))
                                ->success()
                                ->send();
                        }
                    }),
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
            'index' => Pages\ListKgbSubmissions::route('/'),
            'create' => Pages\CreateKgbSubmission::route('/create'),
            'edit' => Pages\EditKgbSubmission::route('/{record}/edit'),
        ];
    }
}
