<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'title',
        'date',
        'time',
        'location',
        'total_cost',
        'is_active',
        'is_finished',
        'pix_key',
        'pix_name',
    ];

    protected $casts = [
        'date' => 'date',
        'is_active' => 'boolean',
        'is_finished' => 'boolean',
        'total_cost' => 'float',
    ];

    public function guests(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Guest::class);
    }

    public function drinks(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Drink::class)->withTimestamps();
    }
}
