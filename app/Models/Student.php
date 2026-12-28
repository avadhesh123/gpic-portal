<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['user_id','school_id','admission_no','name','father_name','mother_name','gender','dob','phone','guardian_phone','address','class_id','section_id','academic_session_id','admission_date','photo','aadhar','status','family_id','transport_route_id','transport_stop_id'];
    protected function casts(): array { return ['dob' => 'date', 'admission_date' => 'date']; }

    public function user() { return $this->belongsTo(User::class); }
    public function school() { return $this->belongsTo(School::class); }
    public function class() { return $this->belongsTo(ClassModel::class, 'class_id'); }
    public function section() { return $this->belongsTo(Section::class); }
    public function session() { return $this->belongsTo(AcademicSession::class, 'academic_session_id'); }
    public function family() { return $this->belongsTo(Family::class); }
    public function transportRoute() { return $this->belongsTo(TransportRoute::class); }
    public function transportStop() { return $this->belongsTo(TransportStop::class); }
    public function feeInvoices() { return $this->hasMany(FeeInvoice::class); }
    public function attendances() { return $this->hasMany(Attendance::class); }

    public function siblings()
    {
        if (!$this->family_id) return collect();
        return self::where('family_id', $this->family_id)->where('id', '!=', $this->id)->get();
    }

    public function totalDue()
    {
        return $this->feeInvoices->sum(fn($inv) => $inv->total_amount - $inv->paid_amount);
    }
}
