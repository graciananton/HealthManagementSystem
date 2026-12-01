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

    public function viewClasses()
    {
        $classes = $this->SubscriptionService->getClasses();

        return view("app", ['req' => 'classes', 'classes' => $classes]);
    }

    public function registerClass(Request $request): RedirectResponse
    {
        return $this->SubscriptionService->registerClass($request);
    }
    public function deleteClass(Request $request): RedirectResponse
    {
        return $this->SubscriptionService->deleteClass($request);
    }

}
