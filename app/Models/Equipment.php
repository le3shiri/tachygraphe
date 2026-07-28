<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    protected $table = 'equipments';
    protected $fillable = ['name','brand','model','serial_number','purchase_date','last_calibration_date','next_calibration_date','status','notes'];
    protected $casts = ['purchase_date'=>'date','last_calibration_date'=>'date','next_calibration_date'=>'date'];
}
