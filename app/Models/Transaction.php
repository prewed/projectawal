<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'account_id',
        'transaction_code',
        'type',
        'amount',
        'interest_rate',
        'interest_amount',
        'total_amount',
        'transaction_date',
        'description',
    ];

     protected $casts = [
        'amount' => 'decimal:2',
        'interest_rate' => 'decimal:2',
        'interest_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'transaction_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    // hitung otomatis

    protected static function booted()
    {
        static::saving(function ($transaction) {
            $transaction->interest_amount =
                ($transaction->amount * $transaction->interest_rate) / 100;

            $transaction->total_amount =
                $transaction->amount + $transaction->interest_amount;
        });

        static::creating(function ($transaction) {

        $date = now()->format('Ymd');

        $lastTransaction = self::whereDate('created_at', now())
            ->latest('id')
            ->first();

        $sequence = 1;

        if ($lastTransaction) {
            $lastNumber = (int) substr($lastTransaction->transaction_code, -4);
            $sequence = $lastNumber + 1;
        }

        $transaction->transaction_code =
            'KAS-' . $date . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
        });
    }
}
