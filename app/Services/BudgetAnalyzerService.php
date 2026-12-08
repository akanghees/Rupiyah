<?php

namespace App\Services;

use App\Models\Budget;
use App\Models\Transaction;
use Carbon\Carbon;

class BudgetAnalyzerService
{
    public function getMonthlySummary(): array
    {
        $now = Carbon::now();
        $daysInMonth = $now->daysInMonth;
        $remainingDays = max(1, ($daysInMonth - $now->day) + 1); // Sisa hari termasuk hari ini

        // Total batas anggaran bulan ini
        $totalBudget = Budget::where('month', $now->month)
            ->where('year', $now->year)
            ->sum('amount');

        // Total pengeluaran bulan ini
        $totalExpense = Transaction::where('type', 'expense')
            ->whereMonth('transaction_date', $now->month)
            ->whereYear('transaction_date', $now->year)
            ->sum('amount');

        // Pengeluaran khusus hari ini
        $todayExpense = Transaction::where('type', 'expense')
            ->whereDate('transaction_date', $now->toDateString())
            ->sum('amount');

        $remainingBudget = max(0, $totalBudget - $totalExpense);
        $safeDailySpend = $totalBudget > 0 ? ($remainingBudget / $remainingDays) : 0;

        return [
            'total_budget' => $totalBudget,
            'total_expense' => $totalExpense,
            'remaining_budget' => $remainingBudget,
            'remaining_days' => $remainingDays,
            'safe_daily_spend' => $safeDailySpend,
            'today_expense' => $todayExpense,
            'is_over_daily_limit' => $totalBudget > 0 && ($todayExpense > $safeDailySpend),
        ];
    }
}