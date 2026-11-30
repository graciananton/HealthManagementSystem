<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class ProfileService
{
    public function getProfile(int|string $profileId): ?object
    {
        return DB::selectOne(
            'SELECT "ProfileId", "FirstName", "LastName", "EmailAddress", "DateOfBirth", "Gender", "AreaCode", "LocalNumber", "Role"
             FROM "Profile"
             WHERE "ProfileId" = ?',
            [$profileId]
        );
    }

    public function getHealthMetrics(int|string $profileId): array
    {
        return DB::select(
            'SELECT "Date", "Weight", "Height", "HeartRate", "FatPercentage"
             FROM "HealthMetrics"
             WHERE "ProfileId" = ?
             ORDER BY "Date" DESC',
            [$profileId]
        );
    }

    public function getFitnessGoals(int|string $profileId): array
    {
        return DB::select(
            'SELECT "DateSet", "DateGoal", "Weight", "FatPercentage"
             FROM "FitnessGoals"
             WHERE "ProfileId" = ?
             ORDER BY "DateSet" DESC',
            [$profileId]
        );
    }

}
