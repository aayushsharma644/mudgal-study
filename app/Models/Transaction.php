<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/* START: Transaction Model - Tracks payment gateway orders and subscription upgrades */
class Transaction extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_PAID = 'paid';
    public const STATUS_FAILED = 'failed';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'gateway',
        'order_id',
        'payment_id',
        'amount',
        'currency',
        'status',
    ];

    /* START: casts - Cast numeric amount */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
        ];
    }
    /* END: casts */

    /* START: user - Account that initiated this payment */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    /* END: user */
}
/* END: Transaction Model */
