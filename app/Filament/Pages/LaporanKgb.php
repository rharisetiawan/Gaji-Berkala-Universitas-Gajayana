<?php

namespace App\Filament\Pages;

use App\Models\User;
use Carbon\Carbon;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;

class LaporanKgb extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationIcon = 'heroicon-o-document-chart-bar';
    protected static ?string $navigationLabel = 'Laporan KGB';
    protected static ?string $title = 'Laporan Kenaikan Gaji Berkala';
    protected static ?string $navigationGroup = 'Menu Utama';
    protected static ?int $navigationSort = 3;

    protected static string $view = 'filament.pages.laporan-kgb';

    public function table(Table $table): Table
    {
        return $table
            ->query(User::query())
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Pegawai')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nip')
                    ->label('NIP/NIS')
                    ->searchable(),
                TextColumn::make('unit_kerja')
                    ->label('Unit Kerja')
                    ->sortable(),
                TextColumn::make('currentGrade.grade')
                    ->label('Golongan')
                    ->default('-'),
                TextColumn::make('last_tmt_date')
                    ->label('TMT Terakhir')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('next_tmt_date')
                    ->label('TMT Berikutnya')
                    ->date('d M Y')
                    ->sortable()
                    ->color(fn($state) => $state <= now() ? 'danger' : 'success'),
            ])
            ->filters([
                SelectFilter::make('unit_kerja')
                    ->label('Unit Kerja')
                    ->options(fn() => User::distinct()->pluck('unit_kerja', 'unit_kerja')->toArray()),
                Filter::make('due_this_month')
                    ->label('Jatuh Tempo Bulan Ini')
                    ->query(fn(Builder $query) => $query->whereMonth('next_tmt_date', Carbon::now()->month)
                        ->whereYear('next_tmt_date', Carbon::now()->year)),
                Filter::make('overdue')
                    ->label('Terlambat (Lewat Jatuh Tempo)')
                    ->query(fn(Builder $query) => $query->where('next_tmt_date', '<=', Carbon::now())),
            ])
            ->headerActions([
                // Simple CSV Export Action for Report
                \Filament\Tables\Actions\Action::make('export_csv')
                    ->label('Export CSV')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(function () {
                        $users = User::all();
                        $csv = "Nama,NIP,Unit Kerja,Golongan,TMT Terakhir,TMT Berikutnya\n";
                        foreach ($users as $user) {
                            $grade = $user->currentGrade?->grade ?? '-';
                            $csv .= "\"{$user->name}\",\"{$user->nip}\",\"{$user->unit_kerja}\",\"{$grade}\",\"{$user->last_tmt_date}\",\"{$user->next_tmt_date}\"\n";
                        }

                        return response()->streamDownload(function () use ($csv) {
                            echo $csv;
                        }, 'laporan-kgb-' . date('Y-m-d') . '.csv');
                    }),
            ]);
    }
}
