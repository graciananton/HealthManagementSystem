<?php

namespace App\Http\Controllers;

use App\Services\RegisterService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{   
    private SubscriptionService $SubscriptionService;
    public function __construct(SubscriptionController $SubscriptionService)
    {
        $this->SubscriptionService = $SubscriptionService;
    }   

    public function viewSubscriptions()
    {
        $subscriptions = $this->SubscriptionService->getSubscriptions();

        return view("app", ['req' => 'subscriptions', 'subscriptions' => $subscriptions]);
    }

}
