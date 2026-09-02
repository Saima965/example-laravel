<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Event extends Model
{
    protected $fillable = [
        'organization_id',
        'user_id',
        'title',
        'description',
        'location',
        'event_date',
        'event_time',
        'capacity',
        'status',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo( Organization::class );
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo( User::class, 'user_id' );
    }
}
