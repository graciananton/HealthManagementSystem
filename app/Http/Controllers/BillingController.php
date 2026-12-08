<?php

namespace App\Http\Controllers;

use App\Services\BillingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    private BillingService $billingService;

    public function __construct(BillingService $billingService)
    {
        $this->billingService = $billingService;
    }
    public function viewBillings()
    {
        $billings = $this->billingService->getBillings();

        return view('app', ['req' => 'billings', 'billings' => $billings]);
    }
    public function generateBillings(): RedirectResponse
    {
        return $this->billingService->generateBillings();
    }

    public function viewBilling(int $billingId)
    {
        $billing = $this->billingService->getBilling($billingId);

        if (count($billing) !== 1) {
            return redirect()->route('billings')->with('error', 'Billing not found.');
        }

        return view('app', ['req' => 'billing', 'billing' => $billing[0]]);
    }

    public function updateBilling(Request $request, int $billingId)
    {
        return $this->billingService->updateBilling($request, $billingId);
    }
}
