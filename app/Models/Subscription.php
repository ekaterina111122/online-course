<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'tariff_id', 
        'starts_at',
        'expires_at',
        'status',
    ];
    
    protected $casts = [
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
        'auto_renew' => 'boolean',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function tariff()
    {
        return $this->belongsTo(Tariff::class);
    }
    
    public function isActive()
    {
        return $this->status === 'active' && $this->expires_at > now();
    }
    
    public function isExpiringSoon($days = 3)
    {
        return $this->isActive() && $this->expires_at <= now()->addDays($days);
    }
    
    public function getDaysLeftAttribute()
    {
        if (!$this->isActive()) {
            return 0;
        }
        return now()->diffInDays($this->expires_at, false);
    }
    protected $dates = [
        'starts_at',
        'expires_at',
        'created_at',
        'updated_at',
    ];

    public function getIsActiveAttribute()
    {
        return $this->status === 'active' && $this->expires_at > now();
    }

    public function checkAndUpdateStatus()
    {
        if ($this->status === 'active' && $this->expires_at < now()) {
            $this->update(['status' => 'expired']);
            return true;
        }
        return false;
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active')
                    ->where('expires_at', '>', now());
    }
}