<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'title',
        'vehicle_make',
        'vehicle_model',
        'vehicle_year',
        'programming_type',
        'price',
        'description',
        'image',
        'programming_notes',
        'supplier_id'
    ];

    public function programmingType()
    {
        return $this->belongsTo(ProgrammingType::class, 'programming_type');
    }
    public function supplier()
{
    return $this->belongsTo(Supplier::class, 'supplier_id');
}

}
