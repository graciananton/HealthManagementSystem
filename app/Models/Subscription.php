<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subscription extends Model
{
    protected $table = 'Subscription';

    protected $primaryKey = 'SubscriptionId';

    public $timestamps = false;

    protected $fillable = [
        'Category',
        'ReleaseFrequency',
    ];

    public function magazines(): HasMany
    {
        return $this->hasMany(Magazine::class, 'SubscriptionId', 'SubscriptionId');
    }

    public function profiles(): BelongsToMany
    {
        return $this->belongsToMany(
            Profile::class,
            'ProfileSubscription',
            'SubscriptionId',
            'ProfileId',
            'SubscriptionId',
            'ProfileId'
        )->using(ProfileSubscription::class);
    }
}
