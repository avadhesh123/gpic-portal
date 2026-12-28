<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Family extends Model
{
    protected $fillable = ['school_id','family_code','father_name','mother_name','guardian_phone','guardian_email','address'];

    public function school() { return $this->belongsTo(School::class); }
    public function students() { return $this->hasMany(Student::class); }

    public function totalDues()
    {
        return $this->students->sum(function ($student) {
            return $student->feeInvoices->sum(fn($inv) => $inv->total_amount - $inv->paid_amount);
        });
    }
}
