<?php

namespace App\Observers;

use App\Models\Subscription;
use Carbon\Carbon;

class SubscriptionObserver
{
    public function retrieved(Subscription $subscription)
    {
        if ($subscription->status === 'active' && $subscription->expires_at < Carbon::now()) {
            $subscription->status = 'expired';
            $subscription->saveQuietly();
        }
    }
}