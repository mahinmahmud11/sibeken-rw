<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rw extends Model
{
    protected $table = 'rws';

    protected $fillable = [
        'nomor', 'nama_ketua', 'alamat',
        'is_active', 'logo_path', 'config',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'config'    => 'array',
    ];

    public function rts()
    {
        return $this->hasMany(Rt::class);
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
