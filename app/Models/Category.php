<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
    ];

    protected static function booted(): void
    {
        static::saving( function ( self $category ): void {
            $category->slug = $category->slug ?: Str::slug( $category->name );
        } );
    }

    public function events(): HasMany
    {
        return $this->hasMany( Event::class );
    }
}
