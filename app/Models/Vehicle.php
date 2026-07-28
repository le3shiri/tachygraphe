<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Vehicle extends Model
{
    protected $fillable = [
        'client_id', 'plate', 'type', 'brand', 'model', 'year',
        'vin', 'tachograph_type', 'tachograph_serial',
        'last_check_date', 'next_check_date', 'status', 'notes'
    ];

    protected $casts = [
        'last_check_date' => 'date',
        'next_check_date' => 'date',
        'year' => 'integer',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function alerts()
    {
        return $this->hasMany(Alert::class);
    }

    public function getDaysUntilNextCheckAttribute(): ?int
    {
        if (!$this->next_check_date) return null;
        return (int) now()->diffInDays($this->next_check_date, false);
    }

    public function getUrgencyAttribute(): string
    {
        $days = $this->days_until_next_check;
        if ($days === null) return 'unknown';
        if ($days < 0) return 'expired';
        if ($days <= 7) return 'critical';
        if ($days <= 15) return 'urgent';
        if ($days <= 30) return 'warning';
        return 'ok';
    }
}
