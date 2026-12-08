<?php

namespace App\Filament\Widgets;

use App\Models\Transaction;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class CashFlowChart extends ChartWidget
{
    protected ?string $heading = 'Arus Kas 7 Hari Terakhir';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $labels = [];
        $incomeData = [];
        $expenseData = [];

        // Loop 6 hari ke belakang sampai hari ini
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $labels[] = $date->format('d M');

            $incomeData[] = (float) Transaction::where('type', 'income')
                ->whereDate('transaction_date', $date)
                ->sum('amount');

            $expenseData[] = (float) Transaction::where('type', 'expense')
                ->whereDate('transaction_date', $date)
                ->sum('amount');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Pemasukan',
                    'data' => $incomeData,
                    'borderColor' => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.2)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
                [
                    'label' => 'Pengeluaran',
                    'data' => $expenseData,
                    'borderColor' => '#ef4444',
                    'backgroundColor' => 'rgba(239, 68, 68, 0.2)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}