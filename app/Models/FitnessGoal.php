<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FitnessGoal extends Model
{
    protected $table = 'FitnessGoals';

    protected $primaryKey = 'FitnessGoalId';

    public $timestamps = false;

    protected $fillable = [
        'ProfileId',
        'FatPercentage',
        'Weight',
        'DateSet',
        'DateGoal',
    ];

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class, 'ProfileId', 'ProfileId');
    }
}
