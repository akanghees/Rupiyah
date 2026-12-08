<?php

namespace App\Traits;

use App\Models\User;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

/**
 * @mixin Model
 * @method static void creating(Closure|string $callback)
 * @method static void addGlobalScope(string $scope, Closure $implementation)
 */
trait BelongsToUser
{
    /**
     * Boot trait untuk otomatis mengisi user_id saat data dibuat
     * dan memfilter query agar user hanya bisa melihat datanya sendiri.
     */
    protected static function bootBelongsToUser(): void
    {
        // Otomatis isi user_id dengan ID user yang sedang login saat create
        static::creating(function ($model) {
            if (Auth::check() && empty($model->user_id)) {
                $model->user_id = Auth::id();
            }
        });

        // Global Scope: Isolasi data per user (Mencegah celah keamanan IDOR)
        static::addGlobalScope('user_isolation', function (Builder $builder) {
            if (Auth::check()) {
                $builder->where($builder->getModel()->getTable() . '.user_id', Auth::id());
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}