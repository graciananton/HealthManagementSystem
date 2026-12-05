<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class BillingService
{
    public function getBillings(): array
    {
        return DB::select(
            'SELECT "BillingId", "ProfileId", "AmountDue", "PaymentMethod", "Status", "Date"
             FROM "Billings"
             ORDER BY "BillingId"'
        );
    }

    public function getBilling(int $billingId): array
    {
        return DB::select(
            'SELECT "BillingId", "ProfileId", "AmountDue", "PaymentMethod", "Status", "Date"
             FROM "Billings"
             WHERE "BillingId" = ?',
            [$billingId]
        );
    }

    public function updateBilling(Request $request, int $billingId)
    {
        try {
            $result = DB::select(
                'SELECT "BillingId" FROM "Billings" WHERE "BillingId" = ?',
                [$billingId]
            );

            if (count($result) != 1) {
                return redirect()->back()->with('error', 'Billing not found.')->withInput();
            }

            $result = DB::update(
                'UPDATE "Billings" SET "Status" = ?, "Date" = ? WHERE "BillingId" = ?',
                [$request->input('status'), $request->input('date'), $billingId]
            );

            if ($result == 1) {
                return redirect()->back()->with('message', 'Billing updated successfully.')->withInput();
            }

            return redirect()->back()->with('error', 'Billing was not updated.')->withInput();
        } catch (Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }
}
