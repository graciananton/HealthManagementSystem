<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class ScheduleService
{
    public function getSchedule($profileId): array
    {
        $currentDate = now()->format('Y-m-d H:i:s');

        return DB::select(
            'SELECT "Rooms"."Capacity", "TypeOfSession", "StartTime", "EndTime"
             FROM "Classes"
             INNER JOIN "Rooms" 
             ON "Classes"."RoomId" = "Rooms"."RoomId"
             WHERE "Classes"."TrainerId" = ? AND "Classes"."StartTime" > ?
             ORDER BY "StartTime"
             ',
             [$profileId, $currentDate]
        );
    }
}