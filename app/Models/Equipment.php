<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipment extends Model
{
    protected $table = 'Equipment';

    protected $primaryKey = 'EquipmentId';

    public $timestamps = false;

    protected $fillable = [
        'RoomId',
        'Name',
        'Category',
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'RoomId', 'RoomId');
    }

    public function issues(): HasMany
    {
        return $this->hasMany(Issue::class, 'EquipmentId', 'EquipmentId');
    }
}
