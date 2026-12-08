<?php

namespace App\Observers;

use App\Models\Transaction;
use App\Services\TransactionService;

class TransactionObserver
{
    public function __construct(
        protected TransactionService $transactionService
    ) {}


    /**
     * Handle the Transaction "created" event.
     */
    public function created(Transaction $transaction): void
    {
        $this->transactionService->applyBalance($transaction);
    }

    /**
     * Handle the Transaction "updated" event.
     */
    public function updated(Transaction $transaction): void
    {
        if ($transaction->wasChanged(['amount', 'type', 'wallet_id', 'target_wallet_id'])) {
            $this->transactionService->syncUpdatedTransaction($transaction);
        }
    }

    /**
     * Handle the Transaction "deleted" event.
     */
    public function deleted(Transaction $transaction): void
    {
        $this->transactionService->revertBalance($transaction);
    }

    /**
     * Handle the Transaction "restored" event.
     */
    public function restored(Transaction $transaction): void
    {
        //
    }

    /**
     * Handle the Transaction "force deleted" event.
     */
    public function forceDeleted(Transaction $transaction): void
    {
        //
    }
}
