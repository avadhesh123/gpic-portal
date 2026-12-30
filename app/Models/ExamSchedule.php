<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ExamSchedule extends Model
{
    protected $fillable = ['exam_id','class_id','section_id','subject','exam_date','start_time','end_time','total_marks','passing_marks','room'];
    protected function casts(): array { return ['exam_date' => 'date']; }

    public function exam() { return $this->belongsTo(Exam::class); }
    public function class_() { return $this->belongsTo(ClassModel::class, 'class_id'); }
    public function marks() { return $this->hasMany(ExamMark::class); }
}
