<?php

namespace App\Models;

use App\Models\Scopes\RwScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BansosProgram extends Model
{
    use SoftDeletes;

    protected $table = 'bansos_program';

    protected $fillable = [
        'rw_id', 'dibuat_oleh', 'nama', 'tipe',
        'deskripsi', 'sumber_dana', 'status',
        'tanggal_mulai', 'tanggal_selesai',
        'target_penerima', 'nilai_per_penerima', 'dokumen',
    ];

    protected $casts = [
        'tanggal_mulai'     => 'date',
        'tanggal_selesai'   => 'date',
        'dokumen'           => 'array',
        'nilai_per_penerima'=> 'decimal:2',
    ];

    const STATUS = [
        'disiapkan'  => ['label' => 'Disiapkan',  'badge' => 'info'],
        'aktif'      => ['label' => 'Aktif',       'badge' => 'success'],
        'disalurkan' => ['label' => 'Disalurkan',  'badge' => 'warning'],
        'selesai'    => ['label' => 'Selesai',     'badge' => 'neutral'],
    ];

    const TIPE = [
        'sembako' => ['label' => 'Sembako',  'icon' => '🛒'],
        'tunai'   => ['label' => 'Tunai',    'icon' => '💵'],
        'lainnya' => ['label' => 'Lainnya',  'icon' => '📦'],
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new RwScope());
    }

    public function getStatusConfigAttribute(): array
    {
        return self::STATUS[$this->status] ?? ['label' => $this->status, 'badge' => 'neutral'];
    }

    public function getTipeConfigAttribute(): array
    {
        return self::TIPE[$this->tipe] ?? ['label' => $this->tipe, 'icon' => '📦'];
    }

    public function getNilaiTotalAttribute(): float
    {
        return ($this->nilai_per_penerima ?? 0) * $this->penerima()->count();
    }

    public function rw()         { return $this->belongsTo(Rw::class); }
    public function dibuatOleh() { return $this->belongsTo(User::class, 'dibuat_oleh'); }

    public function penerima()
    {
        return $this->belongsToMany(Warga::class, 'bansos_penerima', 'bansos_program_id', 'warga_id')
            ->withPivot(['is_disalurkan', 'disalurkan_at', 'disalurkan_oleh', 'catatan'])
            ->withTimestamps();
    }

    public function penerimaDisalurkan()
    {
        return $this->penerima()->wherePivot('is_disalurkan', true);
    }
}
