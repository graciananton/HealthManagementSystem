<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class MemberClass extends Pivot
{
    protected $table = 'MemberClasses';

    protected $primaryKey = 'ProfileId';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'ProfileId',
        'ClassId',
    ];

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class, 'ProfileId', 'ProfileId');
    }

    public function fitnessClass(): BelongsTo
    {
        return $this->belongsTo(FitnessClass::class, 'ClassId', 'ClassId');
    }
}
