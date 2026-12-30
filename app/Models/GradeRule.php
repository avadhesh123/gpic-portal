<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class GradeRule extends Model
{
    protected $fillable = ['school_id','grade','min_percentage','max_percentage','description','sort_order'];

    public static function getGrade(int $schoolId, float $percentage): ?string
    {
        $rule = self::where('school_id', $schoolId)
            ->where('min_percentage', '<=', $percentage)
            ->where('max_percentage', '>=', $percentage)
            ->first();
        return $rule?->grade;
    }
}
