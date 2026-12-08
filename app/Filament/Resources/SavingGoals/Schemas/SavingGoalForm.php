<?php

namespace App\Filament\Resources\SavingGoals\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class SavingGoalForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Nama Target')
                    ->placeholder('Contoh: Dana Darurat, Beli Laptop')
                    ->required()
                    ->maxLength(255),

                TextInput::make('target_amount')
                    ->label('Target Nominal')
                    ->numeric()
                    ->prefix('Rp')
                    ->minValue(1)
                    ->required(),

                TextInput::make('current_amount')
                    ->label('Terkumpul Saat Ini')
                    ->numeric()
                    ->prefix('Rp')
                    ->default(0)
                    ->required(),

                DatePicker::make('deadline')
                    ->label('Tenggat Waktu'),

                Toggle::make('is_completed')
                    ->label('Sudah Tercapai')
                    ->default(false),
            ]);
    }
}