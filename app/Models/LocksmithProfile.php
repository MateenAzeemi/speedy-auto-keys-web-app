<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LocksmithProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'service_area',
        'pricing_config',
        'availability_schedule',
        'rating',
        'service_radius',
        'is_local',
        'contact_name',
        'business_name',
        'business_address',
        'business_phone',
        'years_in_business',
        'drivers_license',
        'owner_drivers_license',
        'retail_sales_certificate',
        'website_url',
        'notification_email'
    ];

    protected $casts = [
        'service_area' => 'array',
        'pricing_config' => 'array',
        'availability_schedule' => 'array',
        'is_local' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'locksmith_id');
    }
}
