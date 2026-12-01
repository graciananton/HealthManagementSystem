<?php

namespace App\Services;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class SubscriptionService
{
    public function getSubscriptions(){
        $results = DB::select('
            SELECT 
            "ProfileSubscription"."ProfileId", 
            "Subscription"."SubscriptionId", 
            "Subscription"."Category", 
            "Subscription"."ReleaseFrequency"
            FROM "Subscription" 
            LEFT JOIN "ProfileSubscription" 
            ON ? = "ProfileSubscription"."SubscriptionId"', [session('profileId')]
        );

        return $results;
        // if the "ProfileSubscriptions"."SubscriptionId" is null, then the person is not registered for that subscription
        // else, the person is registered
    }
}
