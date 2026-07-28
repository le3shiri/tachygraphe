<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Quote extends Model
{
    protected $fillable = ['prospect_id','client_id','quote_number','services','subtotal','tax','total','status','valid_until','notes'];
    protected $casts = ['services'=>'array','subtotal'=>'decimal:2','tax'=>'decimal:2','total'=>'decimal:2','valid_until'=>'date'];

    public function prospect() { return $this->belongsTo(Prospect::class); }
    public function client()   { return $this->belongsTo(Client::class); }
}
