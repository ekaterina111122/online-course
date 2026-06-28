<?php

namespace App\Http\Middleware;

use App\Models\Subscription;
use Carbon\Carbon;
use Closure;

class CheckExpiredSubscriptions
{
    public function handle($request, Closure $next)
    {
        $lastCheck = cache()->get('subscriptions_last_check');
        
        if (!$lastCheck || now()->diffInHours($lastCheck) >= 1) {
            Subscription::where('status', 'active')
                ->where('expires_at', '<', Carbon::now())
                ->update(['status' => 'expired']);
            
            cache()->put('subscriptions_last_check', now(), 3600);
        }
        
        return $next($request);
    }
}