<?php

namespace App\Models;

use App\Traits\BelongsToUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wallet extends Model
{
    use BelongsToUser;

    protected $fillable = [
        'user_id',
        'name',
        'wallet_type',
        'balance',
        'color',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
    ];

    public  function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
