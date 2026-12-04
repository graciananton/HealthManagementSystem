<?php

namespace App\Services;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProfileService
{
    public function getProfile(int $profileId): ?object
    {
        return DB::selectOne(
            'SELECT "ProfileId", "FirstName", "LastName", "EmailAddress", "DateOfBirth", "Gender", "AreaCode", "LocalNumber", "Role"
             FROM "Profile"
             WHERE "ProfileId" = ?',
            [$profileId]
        );
    }
    public function getUpcomingBookings(int $profileId){
        try{
            $currentDate = now()->format('Y-m-d H:i:s');

            $result = DB::select('SELECT "MemberClasses"."ProfileId", 
                                "Classes"."ClassId", 
                                "Classes"."RoomId", 
                                "Classes"."TrainerId", 
                                "Classes"."TypeOfSession", 
                                "Classes"."StartTime", 
                                "Classes"."EndTime" 
                                FROM "Classes"
                                INNER JOIN "MemberClasses" 
                                ON "Classes"."ClassId" = "MemberClasses"."ClassId"
                                WHERE "MemberClasses"."ProfileId" = ? AND "Classes"."StartTime" > ?
                                ORDER BY "Classes"."StartTime"
                                 ',
                                 [$profileId, $currentDate]);
            return $result;
        }
        catch(Throwable $e){
            return redirect()->back()->with("error", $e->getMessage());
        }
    }
    public function getHealthMetrics(int $profileId): array
    {
        return DB::select(
            'SELECT "Date", "Weight", "Height", "HeartRate", "FatPercentage"
             FROM "HealthMetrics"
             WHERE "ProfileId" = ?
             ORDER BY "Date" DESC',
            [$profileId]
        );
    }

    public function getFitnessGoals(int $profileId): array
    {
        return DB::select(
            'SELECT "DateSet", "DateGoal", "Weight", "FatPercentage"
             FROM "FitnessGoals"
             WHERE "ProfileId" = ?
             ORDER BY "DateSet" DESC',
            [$profileId]
        );
    }
    public function storeProfileInfo(Request $request){
        try{
            $result = DB::update(
                'UPDATE "Profile" SET "DateOfBirth" = ?, "FirstName" = ?, "LastName" = ?, "EmailAddress" = ?,
                    "Gender" = ?, "AreaCode" = ?, "LocalNumber" = ?
                WHERE "ProfileId" = ?',
                [
                    $request->input('dateOfBirth'),
                    $request->input('firstName'),
                    $request->input('lastName'),
                    $request->input('emailAddress'),
                    $request->input('gender'),
                    $request->input('areaCode'),
                    $request->input('localNumber'),
                    $request->session()->get('profileId'),
                ]
            );
            if ($result == 1) {
                return redirect()->back()->with('message', "Successfully updated")->withInput();
            }
            return redirect()->back()->with('error', "Not updated, try again")->withInput();
        }
        catch (QueryException $e) {
            return redirect()->back()->with('error', 'Unable to update.')->withInput();
        }
    }
    public function storeProfileHealthMetrics(Request $request){
        return DB::insert(
            'INSERT INTO "HealthMetrics"
                ("ProfileId", "Date", "Weight", "Height", "HeartRate", "FatPercentage")
             VALUES (?, ?, ?, ?, ?, ?)',
            [
                $request->session()->get('profileId'),
                now()->setTimezone('America/Toronto')->toDateString(),
                $request->input('weight'),
                $request->input('height'),
                $request->input('heartRate'),
                $request->input('fatPercentage'),
            ]
        );
    }
    public function storeProfileFitnessGoals(Request $request){
        return DB::insert(
            'INSERT INTO "FitnessGoals"
                ("ProfileId", "FatPercentage", "Weight", "DateSet", "DateGoal")
             VALUES (?, ?, ?, ?, ?)',
            [
                $request->session()->get('profileId'),
                $request->input('fatPercentage'),
                $request->input('weight'),
                $request->input('dateSet'),
                $request->input('dateGoal'),
            ]
        );
    }


}
