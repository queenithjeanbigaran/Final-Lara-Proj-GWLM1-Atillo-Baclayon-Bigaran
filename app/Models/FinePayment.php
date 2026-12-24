<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class FinePayment extends Model
{
    protected $fillable = [
        'borrowing_id',
        'fine_amount',
        'amount_paid',
        'payment_date',
        'payment_method',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'fine_amount' => 'decimal:2',
            'amount_paid' => 'decimal:2',
            'payment_date' => 'date',
        ];
    }

    public function borrowing(): BelongsTo
    {
        return $this->belongsTo(Borrowing::class);
    }

    public function finePayment(): HasOne
    {
        return $this->hasOne(FinePayment::class);
    }
}