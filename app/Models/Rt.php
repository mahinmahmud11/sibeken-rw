<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rt extends Model
{
    protected $table = 'rts';

    protected $fillable = [
        'rw_id', 'nomor', 'nama_ketua', 'alamat',
        'is_active', 'config',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'config'    => 'array',
    ];

    public function rw()
    {
        return $this->belongsTo(Rw::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function warga()
    {
        return $this->hasMany(Warga::class);
    }
}
