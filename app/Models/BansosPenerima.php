<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class BansosPenerima extends Pivot
{
    protected $table = 'bansos_penerima';

    protected $fillable = [
        'bansos_program_id', 'warga_id',
        'is_disalurkan', 'disalurkan_at',
        'disalurkan_oleh', 'catatan',
    ];

    protected $casts = [
        'is_disalurkan' => 'boolean',
        'disalurkan_at' => 'datetime',
    ];

    public function program()   { return $this->belongsTo(BansosProgram::class, 'bansos_program_id'); }
    public function warga()     { return $this->belongsTo(Warga::class); }
    public function oleh()      { return $this->belongsTo(User::class, 'disalurkan_oleh'); }
}
