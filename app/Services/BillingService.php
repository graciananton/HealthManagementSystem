<?php

namespace App\Services;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class BillingService
{
    public function generateBillings(): RedirectResponse
    {
        $cutoffDate = now()->toDateString();

        $generatedCount = DB::transaction(function () use ($cutoffDate) {
            $members = DB::select(
                'SELECT `MemberClasses`.`ProfileId`, COUNT(*) AS `ClassCount`
                 FROM `MemberClasses`
                 INNER JOIN `Classes`
                    ON `MemberClasses`.`ClassId` = `Classes`.`ClassId`
                 LEFT JOIN (
                    SELECT `ProfileId`, MAX(`Date`) AS `LastBilledDate`
                    FROM `Billings`
                    GROUP BY `ProfileId`
                 ) AS `LastBilling`
                    ON `LastBilling`.`ProfileId` = `MemberClasses`.`ProfileId`
                 WHERE CAST(`Classes`.`EndTime` AS DATE) <= CAST(? AS DATE)
                   AND (
                        `LastBilling`.`LastBilledDate` IS NULL
                        OR CAST(`Classes`.`EndTime` AS DATE) > `LastBilling`.`LastBilledDate`
                   )
                 GROUP BY `MemberClasses`.`ProfileId`',
                [$cutoffDate]
            );

            foreach ($members as $member) {
                DB::insert(
                    'INSERT INTO `Billings` (`ProfileId`, `AmountDue`, `PaymentMethod`, `Status`, `Date`)
                     VALUES (?, ?, ?, ?, ?)',
                    [
                        $member->ProfileId,
                        number_format((int) $member->ClassCount * 5, 2, '.', ''),
                        'Credit Card',
                        'Pending',
                        $cutoffDate,
                    ]
                );
            }

            return count($members);
        });

        $message = $generatedCount > 0
            ? "Generated billing records for {$generatedCount} member(s)."
            : 'No unbilled completed classes were found.';

        return redirect()->route('billings')->with('message', $message);
    }
    public function getBillings(): array
    {
        return DB::select(
            'SELECT `BillingId`, `Profile`.`FirstName`, `Profile`.`LastName`, `AmountDue`, `PaymentMethod`, `Status`, `Date`
             FROM `Billings` INNER JOIN `Profile` ON `Billings`.`ProfileId` = `Profile`.`ProfileId` 
             ORDER BY `BillingId`'
        );
    }

    public function getBilling(int $billingId): array
    {
        return DB::select(
            'SELECT `BillingId`, `ProfileId`, `AmountDue`, `PaymentMethod`, `Status`, `Date`
             FROM `Billings`
             WHERE `BillingId` = ?',
            [$billingId]
        );
    }

    public function updateBilling(Request $request, int $billingId)
    {
        try {
            $result = DB::select(
                'SELECT `BillingId` FROM `Billings` WHERE `BillingId` = ?',
                [$billingId]
            );

            if (count($result) != 1) {
                return redirect()->back()->with('error', 'Billing not found.')->withInput();
            }

            $result = DB::update(
                'UPDATE `Billings` SET `Status` = ?, `Date` = ? WHERE `BillingId` = ?',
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
