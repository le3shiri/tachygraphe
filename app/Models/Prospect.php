<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Prospect extends Model
{
    protected $fillable = ['name','company','phone','email','source','status','notes','next_followup','user_id'];
    protected $casts = ['next_followup'=>'date'];

    const SOURCES = ['google'=>'Google','facebook'=>'Facebook','whatsapp'=>'WhatsApp','telephone'=>'Téléphone','email'=>'Email'];
    const STATUSES = ['nouveau'=>'Nouveau','contacte'=>'Contacté','devis_envoye'=>'Devis envoyé','gagne'=>'Gagné','perdu'=>'Perdu'];

    public function commercial() { return $this->belongsTo(User::class, 'user_id'); }
    public function quotes()     { return $this->hasMany(Quote::class); }
}
