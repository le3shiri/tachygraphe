<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'client_id', 'vehicle_id', 'service_id', 'user_id',
        'scheduled_at', 'duration_minutes', 'status', 'notes',
        'confirmation_token', 'reminder_sent'
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'reminder_sent' => 'boolean',
    ];

    const STATUSES = [
        'planifie'  => ['label' => 'Planifié',   'color' => 'blue'],
        'confirme'  => ['label' => 'Confirmé',   'color' => 'green'],
        'en_cours'  => ['label' => 'En cours',   'color' => 'orange'],
        'termine'   => ['label' => 'Terminé',    'color' => 'gray'],
        'annule'    => ['label' => 'Annulé',     'color' => 'red'],
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function technician()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status]['label'] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUSES[$this->status]['color'] ?? 'gray';
    }
}
