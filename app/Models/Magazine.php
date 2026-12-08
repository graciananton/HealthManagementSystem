<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Magazine extends Model
{
    protected $table = 'Magazines';

    protected $primaryKey = 'MagazineId';

    public $timestamps = false;

    protected $fillable = [
        'ReleaseDate',
        'Title',
        'Content',
        'SubscriptionId',
    ];

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class, 'SubscriptionId', 'SubscriptionId');
    }
}
