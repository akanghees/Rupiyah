<?php

namespace App\Filament\Widgets;

use App\Models\Transaction;
use App\Models\Wallet;
use App\Services\BudgetAnalyzerService;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class FinancialStatsOverview extends BaseWidget
{
    // Mengatur urutan tampil paling atas di Dashboard
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $now = Carbon::now();

        // Total saldo seluruh dompet milik user yang login
        $totalBalance = (float) Wallet::sum('balance');

        // Total Pemasukan & Pengeluaran bulan ini
        $monthlyIncome = (float) Transaction::where('type', 'income')
            ->whereMonth('transaction_date', $now->month)
            ->whereYear('transaction_date', $now->year)
            ->sum('amount');

        $monthlyExpense = (float) Transaction::where('type', 'expense')
            ->whereMonth('transaction_date', $now->month)
            ->whereYear('transaction_date', $now->year)
            ->sum('amount');

        // Analisis Smart Burn Rate dari BudgetAnalyzerService
        $analyzer = app(BudgetAnalyzerService::class)->getMonthlySummary();
        $safeDaily = 'Rp ' . number_format($analyzer['safe_daily_spend'], 0, ',', '.');
        $todaySpent = 'Rp ' . number_format($analyzer['today_expense'], 0, ',', '.');

        return [
            Stat::make('Total Saldo Aktif', 'Rp ' . number_format($totalBalance, 0, ',', '.'))
                ->description('Gabungan ' . Wallet::count() . ' dompet & rekening')
                ->descriptionIcon('heroicon-m-wallet')
                ->color('primary'),

            Stat::make('Pengeluaran Bulan Ini', 'Rp ' . number_format($monthlyExpense, 0, ',', '.'))
                ->description('Pemasukan: Rp ' . number_format($monthlyIncome, 0, ',', '.'))
                ->descriptionIcon('heroicon-m-arrows-right-left')
                ->color($monthlyExpense > $monthlyIncome ? 'danger' : 'success'),

            Stat::make('Batas Aman Harian', $analyzer['total_budget'] > 0 ? $safeDaily . ' / hari' : 'Belum Diatur')
                ->description(
                    $analyzer['total_budget'] > 0
                        ? "Terpakai hari ini: {$todaySpent} (Sisa {$analyzer['remaining_days']} hari)"
                        : 'Atur anggaran di menu Budgets'
                )
                ->descriptionIcon($analyzer['is_over_daily_limit'] ? 'heroicon-m-exclamation-triangle' : 'heroicon-m-shield-check')
                ->color($analyzer['is_over_daily_limit'] ? 'danger' : 'info'),
        ];
    }
}