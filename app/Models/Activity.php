<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Activity extends Model
{
    protected $fillable = [
        'event_id',
        'title',
        'description',
        'attachment_path',
        'start_time',
        'end_time',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
