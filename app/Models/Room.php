<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $table = 'Rooms';

    protected $primaryKey = 'RoomId';

    public $timestamps = false;

    protected $fillable = ['Capacity'];

    public function classes(): HasMany
    {
        return $this->hasMany(FitnessClass::class, 'RoomId', 'RoomId');
    }

    public function equipment(): HasMany
    {
        return $this->hasMany(Equipment::class, 'RoomId', 'RoomId');
    }
}
