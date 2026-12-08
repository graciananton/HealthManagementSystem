<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Issue extends Model
{
    protected $table = 'Issues';

    protected $primaryKey = 'IssueId';

    public $timestamps = false;

    protected $fillable = [
        'ProfileId',
        'EquipmentId',
        'Issue',
        'Status',
    ];

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class, 'EquipmentId', 'EquipmentId');
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class, 'ProfileId', 'ProfileId');
    }
}
