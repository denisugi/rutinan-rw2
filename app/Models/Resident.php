<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Resident extends Model
{
    protected $fillable = ['name', 'phone', 'address', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function rouletteHistories(): HasMany
    {
        return $this->hasMany(RouletteHistory::class);
    }
}