<?php

namespace App\Http\Controllers;

use App\Services\SubscriptionService;

class SubscriptionController extends Controller
{
    private SubscriptionService $subscriptionService;

    public function __construct(SubscriptionService $subscriptionService)
    {
        $this->subscriptionService = $subscriptionService;
    }

    public function viewSubscriptions()
    {
        $subscriptions = $this->subscriptionService->getSubscriptions();

        return view("app", ['req' => 'subscriptions', 'subscriptions' => $subscriptions]);
    }
}
