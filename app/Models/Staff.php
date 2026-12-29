<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $table = 'staff';
    protected $fillable = ['school_id','user_id','employee_id','name','father_name','gender','dob','phone','email','address','qualification','designation','joining_date','salary','photo','is_active'];
    protected function casts(): array { return ['dob' => 'date', 'joining_date' => 'date', 'salary' => 'decimal:2', 'is_active' => 'boolean']; }
    public function user() { return $this->belongsTo(User::class); }
    public function salaryPayments() { return $this->hasMany(SalaryPayment::class); }
}
