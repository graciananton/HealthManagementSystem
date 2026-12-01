<?php

namespace App\Services;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class RegisterService
{
    public function getClasses(){
        try{
            return DB::select(
                'SELECT "Classes"."ClassId",
                        "Classes"."TypeOfSession",
                        "Classes"."StartTime",
                        "Classes"."EndTime",
                        "Profile"."FirstName",
                        "Profile"."LastName",
                        "Rooms"."Capacity"
                 FROM "MemberClasses"
                 INNER JOIN "Profile"
                     ON "MemberClasses"."ProfileId" = "Profile"."ProfileId"
                 INNER JOIN "Classes"
                     ON "MemberClasses"."ClassId" = "Classes"."ClassId"
                 INNER JOIN "Rooms"
                     ON "Rooms"."RoomId" = "Classes"."RoomId"
                 ORDER BY "Classes"."ClassId", "Classes"."StartTime"'
            );
        }
        catch (Throwable $e) {
            abort(500, 'Internal Server Error');
        }
    }

    public function registerClass(Request $request): RedirectResponse
    {
        // profileId
        // classId
        try{
            $profileId = session()->get('profileId');
            $classId = $request->input('classId');
            
            $result = DB::select(
                'SELECT "ClassId" FROM "Classes" WHERE "ClassId" = ? LIMIT 1',
                [$classId]
            );

            if(count($result) < 1){
                return redirect()->back()->with('error', 'Class not found.');
            }

            $inserted = DB::insert(
                'INSERT INTO "MemberClasses" ("ProfileId", "ClassId") VALUES (?, ?)',
                [$profileId, $classId]
            );

            if ($inserted) {
                return redirect()->back()->with('message', 'Registered for this class');
            }

            return redirect()->back()->with('error', 'Unable to register for this class. Please try again.');
        }
        catch (Throwable $e) {
            report($e);

            return redirect()->back()->with('error', 'Unable to register for this class. Please try again.');
        }
    }
}
