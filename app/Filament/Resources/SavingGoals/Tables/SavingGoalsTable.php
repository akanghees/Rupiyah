<?php

namespace App\Filament\Resources\SavingGoals\Tables;

use App\Models\SavingGoal;
use App\Models\Wallet;
use App\Services\TransactionService;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SavingGoalsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Target Tabungan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('current_amount')
                    ->label('Terkumpul')
                    ->money('IDR', locale: 'id')
                    ->sortable(),
                TextColumn::make('target_amount')
                    ->label('Target Nominal')
                    ->money('IDR', locale: 'id')
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('progress')
                    ->label('Progres')
                    ->state(function (SavingGoal $record): string {
                        if ($record->target_amount <= 0) return '0%';
                        $percent = min(100, round(($record->current_amount / $record->target_amount) * 100));
                        return $percent . '%';
                    })
                    ->badge()
                    ->color(fn (string $state): string => (int) $state >= 100 ? 'success' : 'info'),
                TextColumn::make('deadline')
                    ->label('Tenggat')
                    ->date('d M Y')
                    ->placeholder('-'),
                IconColumn::make('is_completed')
                    ->label('Tercapai')
                    ->boolean(),
            ])
            ->recordActions([
                // Tombol Aksi Khusus untuk Menambah Tabungan dari Dompet
                Action::make('nabung')
                    ->label('Nabung')
                    ->icon('heroicon-o-plus-circle')
                    ->color('success')
                    ->visible(fn (SavingGoal $record): bool => ! $record->is_completed)
                    ->form([
                        Select::make('wallet_id')
                            ->label('Ambil dari Dompet')
                            ->options(fn () => Wallet::pluck('name', 'id'))
                            ->required(),
                        TextInput::make('amount')
                            ->label('Nominal Tabungan')
                            ->numeric()
                            ->prefix('Rp')
                            ->minValue(1)
                            ->required(),
                    ])
                    ->action(function (SavingGoal $record, array $data, TransactionService $service): void {
                        $service->allocateToSavingGoal(
                            $record,
                            (int) $data['wallet_id'],
                            (float) $data['amount']
                        );

                        Notification::make()
                            ->title('Berhasil Menabung!')
                            ->body('Dana berhasil dipindahkan ke target ' . $record->title)
                            ->success()
                            ->send();
                    }),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}