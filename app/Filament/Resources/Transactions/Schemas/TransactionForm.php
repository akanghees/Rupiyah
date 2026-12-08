<?php

namespace App\Filament\Resources\Transactions\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class TransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('type')
                    ->label('Jenis Transaksi')
                    ->options([
                        'expense' => 'Pengeluaran',
                        'income' => 'Pemasukan',
                        'transfer' => 'Transfer Antar Dompet',
                    ])
                    ->default('expense')
                    ->native(false)
                    ->live()
                    ->required(),

                Select::make('wallet_id')
                    ->label(fn (Get $get) => $get('type') === 'transfer' ? 'Dari Dompet Asal' : 'Dompet / Rekening')
                    ->placeholder('Pilih dompet')
                    ->relationship('wallet', 'name')
                    ->required()
                    ->searchable()
                    ->preload(),

                Select::make('target_wallet_id')
                    ->label('Ke Dompet Tujuan')
                    ->placeholder('Pilih dompet tujuan')
                    ->relationship('targetWallet', 'name')
                    ->visible(fn (Get $get) => $get('type') === 'transfer')
                    ->required(fn (Get $get) => $get('type') === 'transfer')
                    ->different('wallet_id')
                    ->searchable()
                    ->preload(),

                Select::make('category_id')
                    ->label('Kategori')
                    ->placeholder('Pilih kategori')
                    ->relationship(
                        name: 'category',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn (Builder $query, Get $get) => $query->where('type', $get('type'))
                    )
                    ->visible(fn (Get $get) => $get('type') !== 'transfer')
                    ->required(fn (Get $get) => $get('type') !== 'transfer')
                    ->searchable()
                    ->preload(),

                TextInput::make('amount')
                    ->label('Nominal Transaksi')
                    ->placeholder('Contoh: 50000')
                    ->numeric()
                    ->prefix('Rp')
                    ->minValue(1)
                    ->required(),

                DatePicker::make('transaction_date')
                    ->label('Tanggal Transaksi')
                    ->default(now())
                    ->native(false)
                    ->displayFormat('d M Y')
                    ->required(),

                Textarea::make('description')
                    ->label('Catatan / Keterangan (Opsional)')
                    ->placeholder('Contoh: Beli makan siang, Gaji bulanan, atau Tarik tunai ATM')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}