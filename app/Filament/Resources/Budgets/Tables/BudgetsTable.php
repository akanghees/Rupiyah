<?php

namespace App\Filament\Resources\Budgets\Tables;

use App\Models\Budget;
use App\Models\Transaction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BudgetsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('amount') 
                    ->label('Batas Anggaran')
                    ->money('IDR', locale: 'id')
                    ->sortable(),
                TextColumn::make('spent')
                    ->label('Terpakai')
                    ->money('IDR', locale: 'id')
                    ->state(function (Budget $record): float {
                        return (float) Transaction::where('type', 'expense')
                            ->where('category_id', $record->category_id)
                            ->whereMonth('transaction_date', $record->month)
                            ->whereYear('transaction_date', $record->year)
                            ->sum('amount');
                    }),
                TextColumn::make('remaining')
                    ->label('Sisa Anggaran')
                    ->money('IDR', locale: 'id')
                    ->weight('bold')
                    ->state(function (Budget $record): float {
                        $spent = (float) Transaction::where('type', 'expense')
                            ->where('category_id', $record->category_id)
                            ->whereMonth('transaction_date', $record->month)
                            ->whereYear('transaction_date', $record->year)
                            ->sum('amount');

                        return $record->amount - $spent; 
                    })
                    ->color(fn (float $state): string => $state < 0 ? 'danger' : 'success'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->state(function (Budget $record): string {
                        $spent = (float) Transaction::where('type', 'expense')
                            ->where('category_id', $record->category_id)
                            ->whereMonth('transaction_date', $record->month)
                            ->whereYear('transaction_date', $record->year)
                            ->sum('amount');

                        if ($record->amount <= 0) return 'Aman';
                        $percentage = ($spent / $record->amount) * 100;

                        if ($percentage > 100) return 'Overbudget!';
                        if ($percentage >= 80) return 'Waspada (' . round($percentage) . '%)';
                        return 'Aman (' . round($percentage) . '%)';
                    })
                    ->color(fn (string $state): string => match (true) {
                        str_starts_with($state, 'Overbudget') => 'danger',
                        str_starts_with($state, 'Waspada') => 'warning',
                        default => 'success',
                    }),
                TextColumn::make('month')
                    ->label('Periode')
                    ->formatStateUsing(fn (Budget $record): string => $record->month . '/' . $record->year),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}