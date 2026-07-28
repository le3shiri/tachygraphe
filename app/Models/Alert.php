<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    protected $fillable = ['vehicle_id','type','trigger_date','days_before','channel','sent','sent_at'];
    protected $casts = ['trigger_date'=>'date','sent'=>'boolean','sent_at'=>'datetime'];

    public function vehicle() { return $this->belongsTo(Vehicle::class); }
}
