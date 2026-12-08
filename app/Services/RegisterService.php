<?php

namespace App\Services;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Throwable;

class RegisterService
{
    public function getClasses(): array
    {
        try {
            $currentDate = now()->format('Y-m-d H:i:s');

            return DB::select(
                'SELECT
                    `Classes`.`ClassId`,
                    `Profile`.`FirstName`,
                    `Profile`.`LastName`,
                    `Classes`.`TypeOfSession`,
                    `Classes`.`StartTime`,
                    `Classes`.`EndTime`,
                    `Rooms`.`RoomId`,
                    `Rooms`.`Capacity`
                 FROM `Classes`
                 INNER JOIN `Rooms` ON `Classes`.`RoomId` = `Rooms`.`RoomId`
                 INNER JOIN `Profile` ON `Classes`.`TrainerId` = `Profile`.`ProfileId`
                 WHERE `Classes`.`StartTime` > CAST(? AS DATE)
                 ORDER BY `Classes`.`StartTime`',
                [$currentDate]
            );
        } catch (Throwable $e) {

            abort(500, 'Internal Server Error');
        }
    }
    public function getRooms(){
        try{
            return DB::select(
                'SELECT * FROM `Rooms`'
            );  
        }
        catch (Throwable $e){
            abort(500, 'Internal Service Error');
        }
    }
    public function getTrainers(): array
    {
        try {
            return DB::select(
                'SELECT * FROM `Profile` WHERE `Role` = ?',
                ['trainer']
            );
        } catch (Throwable $e) {
            abort(500, 'Internal Server Error');
        }
    }

    public function createClass(Request $request){
        try{
            $classId = $request->route('classId');
            
            $result = DB::select('SELECT * FROM `Profile` 
                                WHERE `Role` = ? AND `ProfileId` = ?', ['trainer', $request->input('trainerId')]);
            
            if(count($result) != 1){
                return redirect()->back()->with("error", "Trainer Requested does not exist")->withInput();
            }
            
            $result = DB::select('SELECT * FROM `Rooms` 
                                WHERE `RoomId` = ?', [$request->input('roomId')]);
            
            if(count($result) != 1){
                return redirect()->back()->with("error", "Room Requested does not exist")->withInput();
            }

        // dd($result);
            $result = [];
            if($classId == null){
                $result = DB::select('SELECT * FROM `Classes`
                                WHERE (`Classes`.`RoomId` = ? OR `Classes`.`TrainerId` = ?)
                                AND `Classes`.`StartTime` < CAST(? AS DATETIME)
                                AND `Classes`.`EndTime` > CAST(? AS DATETIME)',
                                [$request->input('roomId'), $request->input('trainerId'), $request->input('endTime'), $request->input('startTime')]);
                
                if(count($result) > 0){
                    return redirect()->back()->with("error", "Class already exist")->withInput();
                }
            }
            else{
                $result = DB::select('SELECT * FROM `Classes` WHERE `ClassId` = ?', [$classId]);

                if (count($result) < 1) {
                    return redirect()->back()->with('error', 'Class does not exist')->withInput();
                }

                $result = DB::select(
                    'SELECT * FROM `Classes`
                     WHERE `Classes`.`ClassId` != ?
                     AND (`Classes`.`RoomId` = ? OR `Classes`.`TrainerId` = ?)
                     AND `Classes`.`StartTime` < CAST(? AS DATETIME)
                     AND `Classes`.`EndTime` > CAST(? AS DATETIME)',
                    [$classId, $request->input('roomId'), $request->input('trainerId'), $request->input('endTime'), $request->input('startTime')]
                );

                if(count($result) > 0){
                    return redirect()->back()->with('error', 'Class is in conflict update and/or time out of bounds for room selected')->withInput();
                }
            }

        // dd($classId, $request->input('trainerId'), $request->input('roomId'), $request->input('startTime'), $request->input('endTime'));
            
            $result = DB::affectingStatement(
                'INSERT INTO `Classes`
                    (`ClassId`, `TrainerId`, `RoomId`, `TypeOfSession`, `StartTime`, `EndTime`)
                 VALUES (?, ?, ?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE
                    `TrainerId` = VALUES(`TrainerId`),
                    `RoomId` = VALUES(`RoomId`),
                    `TypeOfSession` = VALUES(`TypeOfSession`),
                    `StartTime` = VALUES(`StartTime`),
                    `EndTime` = VALUES(`EndTime`)',
                [
                    (int) $classId ?? (int) $result[0]->ClassId,
                    $request->input('trainerId'),
                    $request->input('roomId'),
                    $request->input('typeOfSession'),
                    $request->input('startTime'),
                    $request->input('endTime'),
                ]
            );

            if($result == 0){
                return redirect()->back()->with('error', 'Failed to insert/update')->withInput();
            }

            return redirect()->back()->with("message", "Created Class successfully");
        }
        catch(Throwable $e){
            return redirect()->back()->with("error", $e->getMessage());
        }
    }    
    public function getClass($classId){
        $result =  DB::select('SELECT * FROM `Classes` WHERE `ClassId` = ?', [$classId]);  

        if(count($result) == 1){
            return $result;
        }

        return [];
    }
    public function getBookings(){
        try{
            $currentDate = now()->format('Y-m-d H:i:s');

            return DB::select(
                'SELECT 
                `MemberClasses`.`ProfileId`, 
                `Classes`.`ClassId`,
                `Classes`.`TypeOfSession`, 
                `Classes`.`TrainerId`,
                `Classes`.`RoomId`, 
                `Classes`.`StartTime`, 
                `Classes`.`EndTime`, 
                `Profile`.`FirstName`, 
                `Profile`.`LastName`, 
                `Rooms`.`Capacity`
                FROM `Classes` 
                LEFT JOIN `MemberClasses` ON `Classes`.`ClassId` = `MemberClasses`.`ClassId` 
                LEFT JOIN `Profile` ON `MemberClasses`.`ProfileId` = `Profile`.`ProfileId`
                LEFT JOIN `Rooms` ON `Classes`.`RoomId` = `Rooms`.`RoomId`
                WHERE `StartTime` > CAST(? AS DATE)
                ORDER BY `Classes`.`ClassId`, `Classes`.`StartTime` ASC',
                [$currentDate]
            );
        }
        catch (Throwable $e) {
            //print_r($e->getMessage());
            abort(500, 'Internal Server Error');
        }
    }
    
    public function registerBooking(Request $request)
    {
        // profileId
        // classId
        try{
            $profileId = session()->get('profileId');
            $classId = $request->input('classId');
            
            $result = DB::select(
                'SELECT * FROM `Classes` WHERE `ClassId` = ? LIMIT 1',
                [$classId]
            );

            if(count($result) < 1){
                return redirect()->back()
                    ->with('error', 'Class not found.')
                    ->with('classId', $classId);
            }
            // at this point, I have the class

            $bookingClass = $result[0];

            $conflicts = DB::select(
                'SELECT 1
                 FROM `MemberClasses` AS mc
                 INNER JOIN `Classes` AS booked
                    ON booked.`ClassId` = mc.`ClassId`
                 INNER JOIN `Classes` AS requested
                    ON requested.`ClassId` = ?
                 WHERE mc.`ProfileId` = ?
                   AND booked.`ClassId` != requested.`ClassId`
                   AND booked.`StartTime` < requested.`EndTime`
                   AND booked.`EndTime` > requested.`StartTime`
                 LIMIT 1',
                [$classId, $profileId]
            );

            if (count($conflicts) > 0) {
                return redirect()->back()
                    ->with('error', 'You already have a booking that overlaps this class.')
                    ->with('classId', $classId);
            }
            
            $canInsert = false;
            if($bookingClass->TypeOfSession == "Personal"){
                $result = DB::select(
                    'SELECT CASE
                        WHEN(COUNT(*)) < 1 THEN \'good\'
                        ELSE \'bad\'
                     END AS `result`
                     FROM `MemberClasses` 
                     WHERE `MemberClasses`.`ClassId` = ?', [$classId]
                );

                $result = $result[0];
                
                if($result->result == 'good'){
                    $canInsert = true;
                }
            }
            else if($bookingClass->TypeOfSession == "Group"){
                // use < comparison since we haven't inserted it, yet, if it one lower than the capacity, then it will be = when we insert
                $result = DB::select(
                    '
                    SELECT CASE
                        WHEN (
                            SELECT COUNT(*)
                            FROM `MemberClasses` AS mc
                            WHERE mc.`ClassId` = c.`ClassId`
                        ) < r.`Capacity` THEN \'good\'
                        ELSE \'bad\'
                    END AS `result`
                    FROM `Classes` AS c
                    INNER JOIN `Rooms` AS r
                        ON r.`RoomId` = c.`RoomId`
                    WHERE c.`ClassId` = ?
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
                'INSERT INTO `MemberClasses` (`ProfileId`, `ClassId`) VALUES (?, ?)',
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
    
    public function deleteClass(string $classId): RedirectResponse{
        try{
            $deleted = DB::transaction(function () use ($classId) {
                DB::delete('DELETE FROM `MemberClasses` WHERE `ClassId` = ?', [$classId]);

                return DB::delete('DELETE FROM `Classes` WHERE `ClassId` = ?', [$classId]);
            });

            if ($deleted > 0) {
                return redirect()->route('classes')->with('message', 'Deleted Successfully');
            }

            return redirect()->route('classes')->with('error', 'Class not found.');
        }
        catch(QueryException $e){
            // violates primary key constraint
            return redirect()->route('classes')->with('error', $e->getMessage());
        }
        catch (Throwable $e) {

            return redirect()->route('classes')->with('error', $e->getMessage());
        }
    }

    public function deleteBooking(Request $request): RedirectResponse
    {
        // profileId
        // classId
        try{
            $profileId = session()->get('profileId');
            $classId = $request->input('classId');
            
            $result = DB::select(
                'SELECT * FROM `Classes` WHERE `ClassId` = ? LIMIT 1',
                [$classId]
            );

            //throw new \Exception(print_r($result));

            if($result < 1){
                return redirect()->back()
                    ->with('error', 'Class not found.')
                    ->with('classId', $classId);
            }
            // at this point, I have the class
            
            $deleted = DB::delete('DELETE FROM `MemberClasses` WHERE `MemberClasses`.`ProfileId`=? AND `MemberClasses`.`ClassId`=?', [$profileId, $classId]);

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
