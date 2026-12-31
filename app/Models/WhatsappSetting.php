<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsappSetting extends Model
{
    protected $fillable = ['school_id', 'enabled', 'phone_number_id', 'access_token', 'business_phone'];

    protected $casts = ['enabled' => 'boolean'];

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Check if Meta API is configured and enabled
     */
    public function hasApi(): bool
    {
        return $this->enabled && $this->phone_number_id && $this->access_token;
    }

    /**
     * Get settings for a school (or create default)
     */
    public static function forSchool(int $schoolId): self
    {
        return static::firstOrCreate(['school_id' => $schoolId]);
    }
}
