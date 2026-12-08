<?php

namespace App\Filament\Resources\Transactions;

use App\Filament\Resources\Transactions\Pages\CreateTransaction;
use App\Filament\Resources\Transactions\Pages\EditTransaction;
use App\Filament\Resources\Transactions\Pages\ListTransactions;
use App\Filament\Resources\Transactions\Schemas\TransactionForm;
use App\Filament\Resources\Transactions\Tables\TransactionsTable;
use App\Models\Transaction;
use BackedEnum;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TransactionResource extends Resource
{
    protected static ?string $model = Transaction::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowsRightLeft;

    protected static ?int $navigationSort = 3;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['wallet', 'targetWallet', 'category']);
    }

    public static function form(Schema $schema): Schema
    {
        return TransactionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Rincian Transaksi')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('transaction_date')
                            ->label('Tanggal Transaksi')
                            ->date('d F Y'),

                        TextEntry::make('type')
                            ->label('Jenis Transaksi')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'income' => 'success',
                                'expense' => 'danger',
                                'transfer' => 'info',
                            })
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                'income' => 'Pemasukan',
                                'expense' => 'Pengeluaran',
                                'transfer' => 'Transfer Antar Dompet',
                            }),

                        TextEntry::make('wallet.name')
                            ->label('Dompet Asal'),

                        TextEntry::make('targetWallet.name')
                            ->label('Dompet Tujuan')
                            ->visible(fn ($record) => $record->type === 'transfer'),

                        TextEntry::make('category.name')
                            ->label('Kategori')
                            ->visible(fn ($record) => $record->type !== 'transfer'),

                        TextEntry::make('amount')
                            ->label('Nominal')
                            ->money('IDR', locale: 'id')
                            ->weight('bold'),

                        TextEntry::make('created_at')
                            ->label('Dicatat Pada')
                            ->dateTime('d M Y, H:i'),

                        TextEntry::make('description')
                            ->label('Catatan Lengkap')
                            ->placeholder('Tidak ada catatan')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return TransactionsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTransactions::route('/'),
            'create' => CreateTransaction::route('/create'),
            'edit' => EditTransaction::route('/{record}/edit'),
        ];
    }
}