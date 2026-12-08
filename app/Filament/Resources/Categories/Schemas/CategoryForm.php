<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Kategori')
                    ->placeholder('Contoh: Makan, Gaji, Transportasi')
                    ->required()
                    ->maxLength(255),

                Select::make('type')
                    ->label('Tipe Arus Kas')
                    ->options([
                        'income' => 'Pemasukan (Income)',
                        'expense' => 'Pengeluaran (Expense)',
                    ])
                    ->native(false)
                    ->required(),
            ]);
    }
}