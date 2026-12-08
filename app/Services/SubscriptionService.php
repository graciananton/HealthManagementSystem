<?php

namespace App\Services;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;
use Exception;

class SubscriptionService
{
    public function createSubscriptionsView(){
        DB::statement('CREATE OR REPLACE VIEW `SubscriptionsView` AS 
            SELECT * FROM `ProfileSubscription`
        ');
    }
    public function createSubscriptionsIndex(){
        DB::statement('CREATE INDEX IF NOT EXISTS idx_subscriptions_category ON `Subscription` (`Category`)');
    }
    public function getSubscriptions(){
        $results = DB::select('SELECT 
            `ProfileSubscription`.`ProfileId`, 
            `Subscription`.`SubscriptionId`, 
            `Subscription`.`Category`, 
            `Subscription`.`ReleaseFrequency`
            FROM `Subscription` 
            LEFT JOIN `ProfileSubscription` 
            ON ? = `ProfileSubscription`.`ProfileId`
            AND `Subscription`.`SubscriptionId` = `ProfileSubscription`.`SubscriptionId`', 
            [session('profileId')]
        ); 

        return $results;
        // if the "ProfileSubscriptions"."SubscriptionId" is null, then the person is not registered for that subscription
        // else, the person is registered
    }
    public function storeSubscription(Request $request){
        try{
            $this->createSubscriptionsView();
            $this->createSubscriptionsIndex();

            $profileId = session()->get('profileId');
            $subscriptionId = $request->input('subscriptionId');

            $result = DB::select('SELECT * FROM `ProfileSubscription` WHERE `ProfileId` = ? AND `SubscriptionId` = ?', [$profileId, $subscriptionId]);

            //throw new \Exception($result);

            if(count($result) > 0){
                return redirect()->back()->with('error', "Profile subscription already exists");
            }

            $result = DB::insert('INSERT INTO `ProfileSubscription`(`ProfileId`, `SubscriptionId`) VALUES(?,?)', [$profileId, $subscriptionId]);

            if($result == 1){
                return redirect()->back()->with('message', 'Registered for profile subscription');
            }
            return redirect()->back()->with('error', 'Failed to register for profile subscription');
        }
        catch(QueryException $e){
            return redirect()->back()->with('error', $e->getMessage());
        }
        catch(\Throwable $e){
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
    
    public function deleteSubscription(Request $request){
        try{
            $profileId = session()->get('profileId');
            $subscriptionId = $request->input('subscriptionId');

            $result = DB::select('SELECT * FROM `ProfileSubscription` WHERE `ProfileId` = ? AND `SubscriptionId` = ?', [$profileId, $subscriptionId]);

            //throw new \Exception($result);

            if(count($result) < 1){
                return redirect()->back()->with('error', "Profile subscription does not exist, you cannot unregister");
            }

            $result = DB::delete('DELETE FROM `ProfileSubscription` WHERE `ProfileId` = ? AND `SubscriptionId` = ?', [$profileId, $subscriptionId]);

            if($result == 1){
                return redirect()->back()->with('message', 'Unregistered profile subscription');
            }
            return redirect()->back()->with('error', 'Failed to unregistered for profile subscription');
        }
        catch(QueryException $e){
            return redirect()->back()->with('error', $e->getMessage());
        }
        catch(\Throwable $e){
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

}
