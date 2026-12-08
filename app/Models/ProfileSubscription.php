<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ProfileSubscription extends Pivot
{
    protected $table = 'ProfileSubscription';

    protected $primaryKey = 'ProfileId';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'ProfileId',
        'SubscriptionId',
    ];

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class, 'ProfileId', 'ProfileId');
    }

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class, 'SubscriptionId', 'SubscriptionId');
    }
}
