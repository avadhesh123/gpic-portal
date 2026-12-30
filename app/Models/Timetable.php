<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Timetable extends Model
{
    protected $fillable = ['school_id','class_id','section_id','academic_session_id','day','period_no','start_time','end_time','subject','teacher_id','room'];

    public function class_() { return $this->belongsTo(ClassModel::class, 'class_id'); }
    public function section() { return $this->belongsTo(Section::class); }
    public function teacher() { return $this->belongsTo(Staff::class, 'teacher_id'); }
}
