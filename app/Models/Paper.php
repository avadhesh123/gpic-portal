<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Paper extends Model
{
    protected $fillable = ['school_id','exam_id','class_id','subject','title','total_marks','duration_minutes','instructions','created_by'];

    public function questions() { return $this->belongsToMany(Question::class, 'paper_questions')->withPivot('question_no', 'marks')->orderBy('paper_questions.question_no'); }
    public function exam() { return $this->belongsTo(Exam::class); }
    public function class_() { return $this->belongsTo(ClassModel::class, 'class_id'); }
}
