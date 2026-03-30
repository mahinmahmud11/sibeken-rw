<?php

namespace App\Models;

use App\Models\Scopes\RwScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    use HasFactory;

    protected $fillable = [
        'rw_id', 'dibuat_oleh', 'judul', 'kategori',
        'deskripsi', 'lokasi', 'tanggal_mulai', 'tanggal_selesai',
        'target_rt_id', 'status', 'is_wajib_hadir', 'cover_path', 'peserta_count',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'datetime',
        'tanggal_selesai' => 'datetime',
        'is_wajib_hadir'  => 'boolean',
    ];

    const KATEGORI = [
        'kerja_bakti'    => ['label' => 'Kerja Bakti',   'icon' => '🧹', 'badge' => 'success'],
        'rapat'          => ['label' => 'Rapat',         'icon' => '🗣️', 'badge' => 'info'],
        'arisan'         => ['label' => 'Arisan',        'icon' => '💰', 'badge' => 'warning'],
        'kegiatan_pemuda'=> ['label' => 'Kegiatan Pemuda','icon'=> '⚽', 'badge' => 'info'],
        'posyandu'       => ['label' => 'Posyandu',      'icon' => '🏥', 'badge' => 'danger'],
        'keagamaan'      => ['label' => 'Keagamaan',     'icon' => '🕌', 'badge' => 'neutral'],
        'lainnya'        => ['label' => 'Lainnya',       'icon' => '📅', 'badge' => 'neutral'],
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new RwScope());
    }

    public function getKategoriConfigAttribute(): array
    {
        return self::KATEGORI[$this->kategori] ?? self::KATEGORI['lainnya'];
    }

    public function getStatusConfigAttribute(): array
    {
        return match($this->status) {
            'draft'      => ['label' => 'Draft',      'badge' => 'neutral'],
            'published'  => ['label' => 'Terpublikasi','badge' => 'success'],
            'selesai'    => ['label' => 'Selesai',    'badge' => 'info'],
            'dibatalkan' => ['label' => 'Dibatalkan', 'badge' => 'danger'],
            default      => ['label' => $this->status,'badge' => 'neutral'],
        };
    }

    public function rw()         { return $this->belongsTo(Rw::class); }
    public function rt()         { return $this->belongsTo(Rt::class, 'target_rt_id'); }
    public function dibuatOleh() { return $this->belongsTo(User::class, 'dibuat_oleh'); }
    public function peserta()    { return $this->hasMany(AgendaPeserta::class); }
}
