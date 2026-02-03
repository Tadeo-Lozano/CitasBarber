<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AvailabilityBlock extends Model
{
    protected $fillable = [
        'date',
        'start_time',
        'end_time',
        'note',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function getStartLabelAttribute(): string
    {
        return substr($this->start_time, 0, 5);
    }

    public function getEndLabelAttribute(): string
    {
        return substr($this->end_time, 0, 5);
    }
}
