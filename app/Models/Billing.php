<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Billing extends Model
{
    protected $table = 'Billings';

    protected $primaryKey = 'BillingId';

    public $timestamps = false;

    protected $fillable = [
        'ProfileId',
        'AmountDue',
        'PaymentMethod',
        'Status',
        'Date',
    ];

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class, 'ProfileId', 'ProfileId');
    }
}
