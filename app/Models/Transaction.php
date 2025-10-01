<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'user_id',
        'recipient_id',
        'amount',
        'commission_fee',
        'payment_status',
        'payment_method',
        'transaction_id',
    ];

    /**
     * Get the order associated with the transaction.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the customer who made the payment.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the locksmith who is receiving the payment.
     */
    public function locksmith(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    /**
     * Calculate the net earnings for the locksmith after commission deduction.
     */
    public function getNetEarningsAttribute()
    {
        return $this->amount - $this->commission_fee;
    }
}
