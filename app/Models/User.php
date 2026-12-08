<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Category;
use App\Models\Wallet;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (User $user) {
            // 1 Dompet Tunai bawaan
            Wallet::create([
                'user_id' => $user->id,
                'name' => 'Dompet Tunai',
                'wallet_type' => 'cash',
                'balance' => 0,
                'color' => '#10b981',
            ]);

            // Daftar kategori bawaan
            $defaultCategories = [
                // Pemasukan
                ['name' => 'Gaji / Pendapatan', 'type' => 'income'],
                ['name' => 'Uang Saku / Kiriman', 'type' => 'income'],
                ['name' => 'Bonus / Hadiah', 'type' => 'income'],
                // Pengeluaran
                ['name' => 'Makan & Minum', 'type' => 'expense'],
                ['name' => 'Transportasi', 'type' => 'expense'],
                ['name' => 'Belanja & Kebutuhan', 'type' => 'expense'],
                ['name' => 'Tagihan & Pulsa', 'type' => 'expense'],
                ['name' => 'Hiburan', 'type' => 'expense'],
            ];

            foreach ($defaultCategories as $category) {
                Category::create([
                    'user_id' => $user->id,
                    'name' => $category['name'],
                    'type' => $category['type'],
                ]);
            }
        });
    }
}
