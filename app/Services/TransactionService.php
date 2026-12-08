<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\Wallet;
use App\Models\SavingGoal;
use Exception;
use Illuminate\Support\Facades\DB;

class TransactionService
{
    //mencegah race condition saat update saldo dompet
    public function applyBalance(Transaction $transaction): void
    {
        DB::transaction(function () use ($transaction) {
            // Kunci baris data dompet selama proses hitung berlangsung
            $wallet = Wallet::where('id', $transaction->wallet_id)->lockForUpdate()->firstOrFail();

            if ($transaction->type === 'income') {
                $wallet->increment('balance', $transaction->amount);
            } elseif ($transaction->type === 'expense') {
                if ($wallet->balance < $transaction->amount) {
                    throw new Exception('Saldo dompet tidak mencukupi untuk pengeluaran ini.');
                }
                $wallet->decrement('balance', $transaction->amount);
            } elseif ($transaction->type === 'transfer' && $transaction->target_wallet_id) {
                if ($wallet->balance < $transaction->amount) {
                    throw new Exception('Saldo dompet asal tidak mencukupi untuk transfer.');
                }
                $targetWallet = Wallet::where('id', $transaction->target_wallet_id)->lockForUpdate()->firstOrFail();

                $wallet->decrement('balance', $transaction->amount);
                $targetWallet->increment('balance', $transaction->amount);
            }
        });
    }


    //  rollback efek transaksi ke saldo dompet, saat transaksi dihapus atau sebelum diedit
    public function revertBalance(Transaction $transaction): void
    {
        DB::transaction(function () use ($transaction) {
            $wallet = Wallet::where('id', $transaction->wallet_id)->lockForUpdate()->first();
            if (! $wallet) return;

            if ($transaction->type === 'income') {
                $wallet->decrement('balance', $transaction->amount);
            } elseif ($transaction->type === 'expense') {
                $wallet->increment('balance', $transaction->amount);
            } elseif ($transaction->type === 'transfer' && $transaction->target_wallet_id) {
                $targetWallet = Wallet::where('id', $transaction->target_wallet_id)->lockForUpdate()->first();

                $wallet->increment('balance', $transaction->amount);
                if ($targetWallet) {
                    $targetWallet->decrement('balance', $transaction->amount);
                }
            }
        });
    }


    public function syncUpdatedTransaction(Transaction $transaction): void
    {
        DB::transaction(function () use ($transaction) {
            // Buat objek bayangan berisi data SEBELUM diedit
            $original = new Transaction($transaction->getOriginal());

            // 1. Batalkan mutasi saldo dari nominal/dompet lama
            $this->revertBalance($original);

            // 2. Terapkan mutasi saldo dari nominal/dompet baru
            $this->applyBalance($transaction);
        });
    }

    public function allocateToSavingGoal(SavingGoal $goal, int $walletId, float $amount): void
    {
        DB::transaction(function () use ($goal, $walletId, $amount) {
            $wallet = Wallet::where('id', $walletId)->lockForUpdate()->firstOrFail();

            if ($wallet->balance < $amount) {
                throw new Exception('Saldo dompet tidak mencukupi untuk menabung sebesar ini.');
            }

            // 1. Catat sebagai transaksi pengeluaran (Observer otomatis memotong saldo dompet)
            Transaction::create([
                'user_id' => $goal->user_id,
                'wallet_id' => $wallet->id,
                'type' => 'expense',
                'amount' => $amount,
                'transaction_date' => now(),
                'description' => 'Alokasi Tabungan: ' . $goal->title,
            ]);

            // 2. Tambahkan nominal terkumpul pada target tabungan
            $goal->increment('current_amount', $amount);

            // 3. Otomatis tandai selesai jika target sudah terpenuhi
            if ($goal->fresh()->current_amount >= $goal->target_amount) {
                $goal->update(['is_completed' => true]);
            }
        });
    }
}
