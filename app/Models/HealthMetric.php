<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HealthMetric extends Model
{
    protected $table = 'HealthMetrics';

    protected $primaryKey = 'HealthMetricId';

    public $timestamps = false;

    protected $fillable = [
        'ProfileId',
        'Date',
        'Weight',
        'Height',
        'HeartRate',
        'FatPercentage',
    ];

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class, 'ProfileId', 'ProfileId');
    }
}
