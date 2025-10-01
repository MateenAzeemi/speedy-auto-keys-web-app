<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payout extends Model
{
    use HasFactory;

    protected $fillable = [
        'locksmith_id',
        'amount',
        'payment_method',
        'transaction_id',
        'status',
    ];

    public function locksmith()
    {
        return $this->belongsTo(User::class, 'locksmith_id');
    }
}
