<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AktivitasLog extends Model
{
    protected $table = 'aktivitas_log';

    protected $fillable = [
        'rw_id', 'user_id', 'event', 'description',
        'properties', 'ip_address', 'color',
        'subject_type', 'subject_id',
    ];

    protected $casts = [
        'properties' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function rw()
    {
        return $this->belongsTo(Rw::class);
    }

    public function subject()
    {
        return $this->morphTo();
    }
}
