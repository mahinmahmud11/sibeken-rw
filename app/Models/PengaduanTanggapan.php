<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PengaduanTanggapan extends Model
{
    use SoftDeletes;

    protected $table = 'pengaduan_tanggapan';

    protected $fillable = [
        'pengaduan_id', 'user_id', 'parent_id',
        'isi', 'is_official', 'ubah_status', 'lampiran',
    ];

    protected $casts = [
        'is_official' => 'boolean',
        'lampiran'    => 'array',
    ];

    public function pengaduan() { return $this->belongsTo(Pengaduan::class); }
    public function user()      { return $this->belongsTo(User::class); }
    public function parent()    { return $this->belongsTo(self::class, 'parent_id'); }
    public function replies()   { return $this->hasMany(self::class, 'parent_id'); }
}
