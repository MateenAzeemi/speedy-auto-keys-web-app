<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgrammingType extends Model
{
    use HasFactory;

    // Include all new fields in fillable
    protected $fillable = [
        'name',
        'procedure',
        'message_if_locksmith',
        'message_if_no_locksmith',
        'image',
    ];

    // Automatically convert name to uppercase when setting
    public function setNameAttribute($value)
    {
        $this->attributes['name'] = strtoupper($value);
    }
}
