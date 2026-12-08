<?php

namespace App\Filament\Widgets;

use App\Models\Wallet;
use Filament\Widgets\ChartWidget;

class WalletDistributionChart extends ChartWidget
{
    protected ?string $heading = 'Komposisi Saldo Dompet';

    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $wallets = Wallet::all();

        return [
            'datasets' => [
                [
                    'label' => 'Saldo (Rp)',
                    'data' => $wallets->pluck('balance')->map(fn ($val) => (float) $val)->toArray(),
                    'backgroundColor' => $wallets->pluck('color')->toArray(),
                    'borderWidth' => 0,
                ],
            ],
            'labels' => $wallets->pluck('name')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}