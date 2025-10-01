<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartsVerification extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'make',
        'model',
        'year',
        'vin',
        'user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}