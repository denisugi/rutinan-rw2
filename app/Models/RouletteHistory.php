<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RouletteHistory extends Model
{
    protected $table = 'roulette_history';

    protected $fillable = ['event_id', 'winner_id', 'spun_by'];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function winner(): BelongsTo
    {
        return $this->belongsTo(Resident::class, 'winner_id');
    }

    public function spunBy(): BelongsTo
    {
        return $this->belongsTo(Resident::class, 'spun_by');
    }
}