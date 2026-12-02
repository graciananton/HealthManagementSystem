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
            $currentDate = now()->format('Y-m-d H:i:s');

            return DB::select(
                'SELECT 
                "MemberClasses"."ProfileId", 
                "Classes"."ClassId",
                "Classes"."TypeOfSession", 
                "Classes"."TrainerId",
                "Classes"."RoomId", 
                "Classes"."StartTime", 
                "Classes"."EndTime", 
                "Profile"."FirstName", 
                "Profile"."LastName", 
                "Rooms"."Capacity"
                FROM "Classes" 
                LEFT JOIN "MemberClasses" ON "Classes"."ClassId" = "MemberClasses"."ClassId" 
                LEFT JOIN "Profile" ON "MemberClasses"."ProfileId" = "Profile"."ProfileId"
                LEFT JOIN "Rooms" ON "Classes"."RoomId" = "Rooms"."RoomId"
                WHERE "StartTime" > CAST(? AS DATE)
                ORDER BY "Classes"."ClassId", "Classes"."StartTime"',
                [$currentDate]
            );
        }
        catch (Throwable $e) {
            //print_r($e->getMessage());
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
                'SELECT * FROM "Classes" WHERE "ClassId" = ? LIMIT 1',
                [$classId]
            );


            if(count($result) < 1){
                return redirect()->back()
                    ->with('error', 'Class not found.')
                    ->with('classId', $classId);
            }
            // at this point, I have the class

            $result = $result[0];
            
            $canInsert = false;
            if($result->TypeOfSession == "Personal"){
                $result = DB::select(
                    'SELECT CASE
                        WHEN(COUNT(*)) < 1 THEN \'good\'
                        ELSE \'bad\'
                     END AS "result"
                     FROM "MemberClasses" 
                     WHERE "MemberClasses"."ClassId" = ?', [$classId]
                );

                $result = $result[0];
                
                if($result->result == 'good'){
                    $canInsert = true;
                }
            }
            else if($result->TypeOfSession == "Group"){
                // use < comparison since we haven't inserted it, yet, if it one lower than the capacity, then it will be = when we insert
                $result = DB::select(
                    '
                    SELECT CASE
                        WHEN (
                            SELECT COUNT(*)
                            FROM "MemberClasses" AS mc
                            WHERE mc."ClassId" = c."ClassId"
                        ) < r."Capacity" THEN \'good\'
                        ELSE \'bad\'
                    END AS "result"
                    FROM "Classes" AS c
                    INNER JOIN "Rooms" AS r
                        ON r."RoomId" = c."RoomId"
                    WHERE c."ClassId" = ?
                    ',
                    [$classId]
                );
                //echo "Hello";
                //dd($result);

                //throw new \Exception(print_r($result));

                $result = $result[0];
                
                if($result->result == 'good'){
                    $canInsert = true;
                }
                else{
                    $canInsert = false;
                }
            }
            
            if(!$canInsert){
                return redirect()->back()
                    ->with('error', 'Cannot access session, filled session')
                    ->with('classId', $classId);
            }

            $inserted = DB::insert(
                'INSERT INTO "MemberClasses" ("ProfileId", "ClassId") VALUES (?, ?)',
                [$profileId, $classId]
            );

            if ($inserted) {
                return redirect()->back()
                    ->with('message', 'Registered successfully')
                    ->with('classId', $classId);
            }
        }
        catch(QueryException $e){
            // violates primary key constraint
            return redirect()->back()->with('error', $e->getMessage())->with('classId', $classId);
        }
        catch (Throwable $e) {

            return redirect()->back()->with('error', $e->getMessage())->with('classId', $classId);
        }
    }

    public function deleteClass(Request $request): RedirectResponse
    {
        // profileId
        // classId
        try{
            $profileId = session()->get('profileId');
            $classId = $request->input('classId');
            
            $result = DB::select(
                'SELECT * FROM "Classes" WHERE "ClassId" = ? LIMIT 1',
                [$classId]
            );

            //throw new \Exception(print_r($result));

            if($result < 1){
                return redirect()->back()
                    ->with('error', 'Class not found.')
                    ->with('classId', $classId);
            }
            // at this point, I have the class
            
            $deleted = DB::delete('DELETE FROM "MemberClasses" WHERE "MemberClasses"."ProfileId"=? AND "MemberClasses"."ClassId"=?', [$profileId, $classId]);

            if ($deleted) {
                return redirect()->back()
                    ->with('message', 'Deleted Successfully')
                    ->with('classId', $classId);
            }
        }
        catch(QueryException $e){
            // violates primary key constraint
            return redirect()->back()->with('error', $e->getMessage())->with('classId', $classId);
        }
        catch (Throwable $e) {

            return redirect()->back()->with('error', $e->getMessage())->with('classId', $classId);
        }
    }

}
