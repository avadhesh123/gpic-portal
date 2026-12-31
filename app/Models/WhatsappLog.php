<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsappLog extends Model
{
    protected $fillable = [
        'school_id', 'type', 'recipient_phone', 'recipient_name',
        'method', 'status', 'wa_message_id', 'message_body',
    ];

    public function school()
    {
        return $this->belongsTo(School::class);
    }
}
