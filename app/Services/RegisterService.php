<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\DB;

class RegisterService
{
    public function getClasses(): array
    {
        try{
            $oneHourFromNow = now('America/Toronto')->addHour()->toDateTimeString();

            $results = DB::select(
                'SELECT *
                FROM "Classes"
                WHERE "StartTime" >= ?
                ORDER BY "StartTime" ASC',
                [$oneHourFromNow]
            );
            return $results;
        }
        catch (Throwable $e) {
            abort(500, 'Internal Server Error');
        }
    }
}
