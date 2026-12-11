<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TradeIn extends Model
{
    protected $fillable = [
        'product_id',
        'quantity',
        'condition',
        'credit_amount',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'credit_amount' => 'decimal:2',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}

