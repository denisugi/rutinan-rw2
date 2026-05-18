<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Event extends Model
{
    protected $fillable = ['title', 'description', 'event_date', 'location', 'organizer_id', 'status'];

    protected $casts = ['event_date' => 'date'];

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(Resident::class, 'organizer_id');
    }
}