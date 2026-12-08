<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FitnessClass extends Model
{
    protected $table = 'Classes';

    protected $primaryKey = 'ClassId';

    public $timestamps = false;

    protected $fillable = [
        'TrainerId',
        'RoomId',
        'TypeOfSession',
        'StartTime',
        'EndTime',
    ];

    public function trainer(): BelongsTo
    {
        return $this->belongsTo(Profile::class, 'TrainerId', 'ProfileId');
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'RoomId', 'RoomId');
    }

    public function memberClasses(): HasMany
    {
        return $this->hasMany(MemberClass::class, 'ClassId', 'ClassId');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(
            Profile::class,
            'MemberClasses',
            'ClassId',
            'ProfileId',
            'ClassId',
            'ProfileId'
        )->using(MemberClass::class);
    }
}
