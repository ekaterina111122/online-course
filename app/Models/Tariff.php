<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tariff extends Model
{
     protected $fillable = [
        'name',
        'slug',
        'description',
        'duration_type',
        'duration_months',
        'price',
        'discount_price',
        'is_active',
        'features'
    ];
    
    protected $casts = [
    'features' => 'array',
    'is_active' => 'boolean',
];
    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
    
    public function activeSubscriptions()
    {
        return $this->hasMany(Subscription::class)
                    ->where('status', 'active')
                    ->where('expires_at', '>', now());
    }
    
    public function getCurrentPriceAttribute()
    {
        return $this->discount_price ?? $this->price;
    }
    public function getIsAvailableAttribute()
    {
        return $this->is_active;
    }
}
