<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'service_id',
        'client_name',
        'client_email',
        'client_phone',
        'starts_at',
        'ends_at',
        'status',
        'cancelled_at',
        'rescheduled_from_id',
        'notes',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('starts_at', '>', now())->orderBy('starts_at');
    }

    public function scopeCurrent($query)
    {
        return $query
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now())
            ->orderBy('starts_at');
    }

    public function scopePast($query)
    {
        return $query->where('ends_at', '<', now())->orderByDesc('starts_at');
    }
}
