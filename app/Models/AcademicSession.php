<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AcademicSession extends Model
{
    protected $fillable = ['school_id', 'name', 'start_date', 'end_date', 'is_active'];
    protected function casts(): array { return ['start_date' => 'date', 'end_date' => 'date', 'is_active' => 'boolean']; }

    public static function active() { return static::where('is_active', true)->first(); }
    public function students() { return $this->hasMany(Student::class); }
}
