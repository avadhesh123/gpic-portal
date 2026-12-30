<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $table = 'question_bank';
    protected $fillable = ['school_id','class_id','subject','chapter','question_text','question_type','option_a','option_b','option_c','option_d','correct_answer','marks','difficulty','taxonomy','created_by'];

    public function class_() { return $this->belongsTo(ClassModel::class, 'class_id'); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
}
