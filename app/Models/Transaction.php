<?php

namespace App\Models;

use App\Traits\BelongsToUser;
use App\Observers\TransactionObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;


#[ObservedBy([TransactionObserver::class])]
class Transaction extends Model
{
    use BelongsToUser;
    
    protected $fillable = [
        'user_id',
        'wallet_id',
        'category_id',
        'target_wallet_id',
        'type',
        'amount',
        'transaction_date',
        'description'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'transaction_date' => 'date'
    ];

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    public function targetWallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class, 'target_wallet_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
