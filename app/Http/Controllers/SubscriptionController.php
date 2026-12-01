<?php

namespace App\Http\Controllers;

use App\Services\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class SubscriptionController extends Controller
{
    private SubscriptionService $SubscriptionService;

    public function __construct(SubscriptionService $SubscriptionService)
    {
        $this->SubscriptionService = $SubscriptionService;
    }

    public function viewSubscriptions()
    {
        $subscriptions = $this->SubscriptionService->getSubscriptions();

        //dd(session('profileId'));

        return view("app", ['req' => 'subscriptions', 'subscriptions' => $subscriptions]);
    }
    public function storeSubscription(Request $request): RedirectResponse
    {
        return $this->SubscriptionService->storeSubscription($request);
    }
    public function deleteSubscription(Request $request): RedirectResponse
    {
        return $this->SubscriptionService->deleteSubscription($request);
    }


}
