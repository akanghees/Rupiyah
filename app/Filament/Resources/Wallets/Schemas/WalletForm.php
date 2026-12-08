<?php

namespace App\Filament\Resources\Wallets\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class WalletForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                Select::make('wallet_type')
                    ->options([
                        'cash' => 'Tunai (Cash)',
                        'bank' => 'Rekening Bank',
                        'e-wallet' => 'E-Wallet',
                    ])
                    ->required(),

                TextInput::make('balance')
                    ->numeric()
                    ->prefix('Rp')
                    ->default(0)
                    ->disabledOn('edit')
                    ->required(),

                ColorPicker::make('color')
                    ->default('#10b981'),
            ]);
    }
}