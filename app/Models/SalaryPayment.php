<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class SalaryPayment extends Model
{
    protected $fillable = ['staff_id','month','basic_salary','allowances','deductions','net_salary','payment_mode','payment_date','status','remarks'];
    protected function casts(): array { return ['payment_date' => 'date']; }
    public function staff() { return $this->belongsTo(Staff::class); }
}
