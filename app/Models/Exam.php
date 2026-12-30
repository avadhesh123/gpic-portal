<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    protected $fillable = ['school_id','academic_session_id','name','exam_type','start_date','end_date','status','description'];
    protected function casts(): array { return ['start_date' => 'date', 'end_date' => 'date']; }

    public function schedules() { return $this->hasMany(ExamSchedule::class); }
    public function results() { return $this->hasMany(ExamResult::class); }
}
