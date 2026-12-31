<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    protected $fillable = ['name','code','address','city','state','phone','email','logo','principal_name','board','plan','yearly_fee','subscription_start','subscription_end','is_active','principal_message','principal_photo','about','website','facebook','youtube','instagram','established_year','facilities','landing_active','landing_theme'];
    protected function casts(): array
    {
        return ['subscription_start' => 'date','subscription_end' => 'date','yearly_fee' => 'decimal:2','is_active' => 'boolean','landing_active' => 'boolean'];
    }
    public function users()
    {
        return $this->hasMany(User::class);
    }
    public function students()
    {
        return $this->hasMany(Student::class);
    }
    public function staff()
    {
        return $this->hasMany(Staff::class);
    }
    public function classes()
    {
        return $this->hasMany(ClassModel::class);
    }
    public function transportRoutes()
    {
        return $this->hasMany(TransportRoute::class);
    }
    public function families()
    {
        return $this->hasMany(Family::class);
    }

    public function isSubscriptionActive(): bool
    {
        return $this->is_active && ($this->subscription_end === null || $this->subscription_end->isFuture());
    }
}
