<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = ['school_id','student_id','class_id','section_id','academic_session_id','date','status','remarks','marked_by'];
    protected function casts(): array { return ['date' => 'date']; }
    public function student() { return $this->belongsTo(Student::class); }
}
