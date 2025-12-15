<?php

namespace App\Filament\Widgets;

use App\Models\KgbSubmission;
use App\Models\User;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class KgbStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $now = Carbon::now();

        // Critical: More than 4 years overdue
        $critical = KgbSubmission::where('status', '!=', 'completed')
            ->where('tmt_target', '<', $now->copy()->subYears(4))
            ->count();

        // Total employees
        $totalPegawai = User::count();

        // Pending KGB
        $pendingKgb = KgbSubmission::where('status', 'pending')->count();

        // Due this month
        $dueThisMonth = KgbSubmission::where('status', '!=', 'completed')
            ->whereMonth('tmt_target', $now->month)
            ->whereYear('tmt_target', $now->year)
            ->count();

        return [
            Stat::make('CRITICAL (>4 thn)', $critical)
                ->description('Action Required Immediately')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('danger')
                ->chart([7, 2, 10, 3, 15, 4, $critical]), // Dummy chart for visual punch

            Stat::make('Total Pegawai', $totalPegawai)
                ->description('Active')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),

            Stat::make('Pending KGB', $pendingKgb)
                ->description('Need Approval')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Due This Month', $dueThisMonth)
                ->description($now->format('F Y') . ' Period')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('info'),
        ];
    }
}
