<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ClassModel extends Model
{
    protected $table = 'classes';
    protected $fillable = ['school_id', 'name', 'numeric_name', 'sort_order'];
    public function sections() { return $this->hasMany(Section::class, 'class_id'); }
    public function subjects() { return $this->belongsToMany(Subject::class, 'class_subject', 'class_id', 'subject_id'); }
    public function students() { return $this->hasMany(Student::class, 'class_id'); }
}
