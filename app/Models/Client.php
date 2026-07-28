<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'company', 'contact_name', 'phone', 'email', 'address', 'city', 'notes', 'active'
    ];

    protected $casts = ['active' => 'boolean'];

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function quotes()
    {
        return $this->hasMany(Quote::class);
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->company ?: $this->contact_name;
    }
}
