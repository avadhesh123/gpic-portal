<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Notice extends Model
{
    protected $fillable = ['school_id', 'title', 'content', 'target', 'published_at', 'created_by', 'is_active'];
    protected function casts(): array { return ['published_at' => 'date', 'is_active' => 'boolean']; }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
}
