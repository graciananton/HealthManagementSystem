<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class ScheduleService
{
    public function getSchedule($profileId): array
    {
        $currentDate = now()->format('Y-m-d H:i:s');

        return DB::select(
            'SELECT `Rooms`.`Capacity`, `TypeOfSession`, `StartTime`, `EndTime`
             FROM `Classes`
             INNER JOIN `Rooms` 
             ON `Classes`.`RoomId` = `Rooms`.`RoomId`
             WHERE `Classes`.`TrainerId` = ? AND `Classes`.`StartTime` > ?
             ORDER BY `StartTime`
             ',
             [$profileId, $currentDate]
        );
    }
    public function getMembers($profileId, $name): array{
        $currentDate = now()->format('Y-m-d H:i:s');

        return DB::select(
            'SELECT DISTINCT
                `Profile`.`ProfileId`, 
                `Profile`.`FirstName`, 
                `Profile`.`LastName`, 
                LAST_VALUE(`HealthMetrics`.`Weight`) OVER (PARTITION BY `HealthMetrics`.`ProfileId`
                        ORDER BY `HealthMetrics`.`Date`
                        ROWS BETWEEN UNBOUNDED PRECEDING
                        AND UNBOUNDED FOLLOWING
                ) AS `Weight`,
                LAST_VALUE(`HealthMetrics`.`Height`) OVER (PARTITION BY `HealthMetrics`.`ProfileId`
                        ORDER BY `HealthMetrics`.`Date`
                        ROWS BETWEEN UNBOUNDED PRECEDING
                        AND UNBOUNDED FOLLOWING
                ) AS `Height`,
                LAST_VALUE(`HealthMetrics`.`HeartRate`) OVER (PARTITION BY `HealthMetrics`.`ProfileId`
                        ORDER BY `HealthMetrics`.`Date`
                        ROWS BETWEEN UNBOUNDED PRECEDING
                        AND UNBOUNDED FOLLOWING
                ) AS `HeartRate`,
                LAST_VALUE(`HealthMetrics`.`FatPercentage`) OVER (PARTITION BY `HealthMetrics`.`ProfileId`
                        ORDER BY `HealthMetrics`.`Date`
                        ROWS BETWEEN UNBOUNDED PRECEDING
                        AND UNBOUNDED FOLLOWING
                ) AS `FatPercentage`,
                LAST_VALUE(`HealthMetrics`.`Date`) OVER (PARTITION BY `HealthMetrics`.`ProfileId`
                        ORDER BY `HealthMetrics`.`Date`
                        ROWS BETWEEN UNBOUNDED PRECEDING
                        AND UNBOUNDED FOLLOWING
                ) AS `HealthMetricDate`,
                LAST_VALUE(`FitnessGoals`.`FatPercentage`) OVER (PARTITION BY `FitnessGoals`.`ProfileId`
                        ORDER BY `FitnessGoals`.`DateGoal`
                        ROWS BETWEEN UNBOUNDED PRECEDING
                        AND UNBOUNDED FOLLOWING
                ) AS `FitnessFatPercentage`,
                LAST_VALUE(`FitnessGoals`.`Weight`) OVER (PARTITION BY `FitnessGoals`.`ProfileId`
                        ORDER BY `FitnessGoals`.`DateGoal`
                        ROWS BETWEEN UNBOUNDED PRECEDING
                        AND UNBOUNDED FOLLOWING
                ) AS `FitnessWeight`,
                LAST_VALUE(`FitnessGoals`.`DateGoal`) OVER (PARTITION BY `FitnessGoals`.`ProfileId`
                        ORDER BY `FitnessGoals`.`DateGoal`
                        ROWS BETWEEN UNBOUNDED PRECEDING
                        AND UNBOUNDED FOLLOWING
                ) AS `FitnessGoalsDate`
                FROM `Profile` INNER JOIN `HealthMetrics` 
                ON `Profile`.`ProfileId` = `HealthMetrics`.`ProfileId`
                INNER JOIN `FitnessGoals`
                ON `Profile`.`ProfileId` = `FitnessGoals`.`ProfileId`
                WHERE LOWER(CONCAT(`Profile`.`FirstName`,\' \', `Profile`.`LastName`)) LIKE LOWER(?)
            ', ['%'.$name.'%']
        );
    }
}