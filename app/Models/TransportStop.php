<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TransportStop extends Model
{
    protected $fillable = ['transport_route_id','stop_name','stop_order','monthly_fee','pickup_time','drop_time'];
    protected function casts(): array { return ['monthly_fee'=>'decimal:2']; }

    public function route() { return $this->belongsTo(TransportRoute::class, 'transport_route_id'); }
}
