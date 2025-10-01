<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'locksmith_id',
        'quantity',
        'shipping_details',
        'status',
        'total_price',
        'service_charge',
        'shipper',
        'shipping_date',
        'receiving_date',
        'tracking_number'
    ];

    protected $casts = [
    'shipping_details' => 'array',
];


    /**
     * The customer who placed the order.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * The locksmith assigned to this order.
     */
    public function locksmith(): BelongsTo
    {
        return $this->belongsTo(LocksmithProfile::class, 'locksmith_id');
    }

    /**
     * The product associated with the order.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Appointment related to the order.
     */
    public function appointment(): HasOne
    {
        return $this->hasOne(Appointment::class);
    }

    /**
     * Transactions linked to the order.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
