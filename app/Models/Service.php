<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['name_fr','name_ar','name_en','description_fr','description_ar','description_en','duration_minutes','price','icon','active','order'];
    protected $casts = ['active'=>'boolean','price'=>'decimal:2'];

    public function appointments() { return $this->hasMany(Appointment::class); }

    public function getName(string $locale = 'fr'): string
    {
        return $this->{"name_{$locale}"} ?? $this->name_fr;
    }
}
