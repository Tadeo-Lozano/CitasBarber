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

    public function calendarUrl(): string
    {
        $serviceName = $this->service?->name ?? 'Servicio';
        $startsAt = $this->starts_at instanceof \Carbon\Carbon
            ? $this->starts_at
            : \Carbon\Carbon::parse($this->starts_at, config('app.timezone'));
        $endsAt = $this->ends_at instanceof \Carbon\Carbon
            ? $this->ends_at
            : \Carbon\Carbon::parse($this->ends_at, config('app.timezone'));

        return 'https://calendar.google.com/calendar/render?'.http_build_query([
            'action' => 'TEMPLATE',
            'text' => 'Cita - '.$serviceName,
            'details' => 'Cita reservada en '.config('app.name')."\n"
                .'Cliente: '.$this->client_name."\n"
                .'Telefono: '.$this->client_phone."\n"
                .'Correo: '.$this->client_email,
            'dates' => $startsAt->format('Ymd\THis').'/'.$endsAt->format('Ymd\THis'),
            'ctz' => config('app.timezone'),
        ], '', '&', PHP_QUERY_RFC3986);
    }
}
