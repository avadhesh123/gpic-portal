<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    protected $fillable = ['school_id', 'name', 'academic_session_id', 'start_date', 'end_date'];
    protected function casts(): array { return ['start_date' => 'date', 'end_date' => 'date']; }
    public function schedules() { return $this->hasMany(ExamSchedule::class); }
    public function marks() { return $this->hasMany(Mark::class); }
}
