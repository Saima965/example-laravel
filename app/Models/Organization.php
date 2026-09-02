<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'description',
        'status',
    ];

    public function users(): HasMany
    {
        return $this->hasMany( User::class );
    }

    public function events(): HasMany
    {
        return $this->hasMany( Event::class );
    }
}
