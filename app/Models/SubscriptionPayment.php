<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPayment extends Model
{
    protected $fillable = ['school_id','amount','payment_date','payment_method','reference_no','period_start','period_end','status','notes'];
    protected function casts(): array { return ['payment_date'=>'date','period_start'=>'date','period_end'=>'date','amount'=>'decimal:2']; }

    public function school() { return $this->belongsTo(School::class); }
}
