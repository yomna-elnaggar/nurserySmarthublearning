<?php

namespace App\Observers;

use App\Models\PermanentSubscription;
use Carbon\Carbon;

class SubscriptionObserver
{
    public function creating(PermanentSubscription $subscription)
    {
        $now = Carbon::now();
        $endDate = Carbon::parse($subscription->end_date);

        if ($now->greaterThanOrEqualTo($endDate)) {
            $subscription->status = 'expired';
        } elseif ($subscription->paid_amount == 0) {
            $subscription->status = 'canceled';
        } else {
            $subscription->status = 'active';
        }
    }
}
