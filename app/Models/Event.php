<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    protected $fillable = [
        'organization_id',
        'category_id',
        'user_id',
        'title',
        'description',
        'cover_image_path',
        'location',
        'event_date',
        'event_time',
        'event_start_time',
        'event_end_time',
        'capacity',
        'status',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo( Organization::class );
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo( Category::class );
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo( User::class, 'user_id' );
    }

    public function registrants(): BelongsToMany
    {
        return $this->belongsToMany( User::class, 'event_registrations' )->withTimestamps();
    }

    public function activities(): HasMany
    {
        return $this->hasMany( Activity::class )->orderBy( 'start_time' );
    }
}
