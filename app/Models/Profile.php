<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Profile extends Model
{
    protected $table = 'Profile';

    protected $primaryKey = 'ProfileId';

    public $timestamps = false;

    protected $fillable = [
        'EmailAddress',
        'Gender',
        'DateOfBirth',
        'FirstName',
        'LastName',
        'AreaCode',
        'LocalNumber',
        'Role',
        'Password',
    ];

    protected $hidden = ['Password'];

    public function billings(): HasMany
    {
        return $this->hasMany(Billing::class, 'ProfileId', 'ProfileId');
    }

    public function fitnessGoals(): HasMany
    {
        return $this->hasMany(FitnessGoal::class, 'ProfileId', 'ProfileId');
    }

    public function healthMetrics(): HasMany
    {
        return $this->hasMany(HealthMetric::class, 'ProfileId', 'ProfileId');
    }

    public function latestHealthMetric(): HasOne
    {
        return $this->hasOne(HealthMetric::class, 'ProfileId', 'ProfileId')->latestOfMany('Date');
    }

    public function latestFitnessGoal(): HasOne
    {
        return $this->hasOne(FitnessGoal::class, 'ProfileId', 'ProfileId')
            ->orderByDesc('DateGoal')
            ->orderByDesc('FitnessGoalId');
    }

    public function memberClasses(): HasMany
    {
        return $this->hasMany(MemberClass::class, 'ProfileId', 'ProfileId');
    }

    public function classesAsTrainer(): HasMany
    {
        return $this->hasMany(FitnessClass::class, 'TrainerId', 'ProfileId');
    }

    public function issues(): HasMany
    {
        return $this->hasMany(Issue::class, 'ProfileId', 'ProfileId');
    }

    public function bookedClasses(): BelongsToMany
    {
        return $this->belongsToMany(
            FitnessClass::class,
            'MemberClasses',
            'ProfileId',
            'ClassId',
            'ProfileId',
            'ClassId'
        )->using(MemberClass::class);
    }

    public function subscriptions(): BelongsToMany
    {
        return $this->belongsToMany(
            Subscription::class,
            'ProfileSubscription',
            'ProfileId',
            'SubscriptionId',
            'ProfileId',
            'SubscriptionId'
        )->using(ProfileSubscription::class);
    }
}
