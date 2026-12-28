<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TransportRoute extends Model
{
    protected $fillable = ['school_id','route_name','vehicle_number','driver_name','driver_phone','is_active'];

    public function school() { return $this->belongsTo(School::class); }
    public function stops() { return $this->hasMany(TransportStop::class)->orderBy('stop_order'); }
    public function students() { return $this->hasMany(Student::class); }
}
