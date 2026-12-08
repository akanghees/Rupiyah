<?php

namespace App\Filament\Resources\Transactions\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TransactionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('transaction_date', 'desc')
            ->columns([
                TextColumn::make('transaction_date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('type')
                    ->label('Jenis')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'income' => 'success',
                        'expense' => 'danger',
                        'transfer' => 'info',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'income' => 'Masuk',
                        'expense' => 'Keluar',
                        'transfer' => 'Transfer',
                    }),
                TextColumn::make('wallet.name')
                    ->label('Dompet')
                    ->description(fn ($record) => $record->type === 'transfer' ? 'Ke: ' . $record->targetWallet?->name : null),
                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->default('-'),
                TextColumn::make('amount')
                    ->label('Nominal')
                    ->money('IDR', locale: 'id')
                    ->sortable()
                    ->weight('bold'),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Filter Jenis')
                    ->options([
                        'income' => 'Pemasukan',
                        'expense' => 'Pengeluaran',
                        'transfer' => 'Transfer',
                    ]),
            ])
            ->recordActions([
                ViewAction::make()
                    ->label('Detail'),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}