<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgendaPeserta extends Model
{
    protected $table = 'agenda_peserta';

    protected $fillable = [
        'agenda_id', 'warga_id',
        'status', 'hadir_at', 'catatan',
    ];

    protected $casts = [
        'hadir_at' => 'datetime',
    ];

    public function agenda() { return $this->belongsTo(Agenda::class); }
    public function warga()  { return $this->belongsTo(Warga::class); }
}
