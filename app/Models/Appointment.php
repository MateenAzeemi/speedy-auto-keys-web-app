<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'customer_id',
        'locksmith_id',
        'appointment_date',
        'appointment_time',
        'status',
        'location',
        'notes',
    ];

    // Relationships
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function locksmith()
    {
        return $this->belongsTo(User::class, 'locksmith_id');
    }
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}
