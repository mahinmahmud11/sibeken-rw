<?php

namespace App\Models;

use App\Models\Scopes\RwScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pengaduan extends Model
{
    use SoftDeletes;

    protected $table = 'pengaduan';

    protected $fillable = [
        'rw_id', 'warga_id',
        'tipe', 'kategori',
        'judul', 'deskripsi', 'lokasi',
        'status', 'selesai_at', 'ditangani_oleh',
        'lampiran', 'likes_count', 'views_count',
        'is_anonim',
    ];

    protected $casts = [
        'lampiran'   => 'array',
        'selesai_at' => 'datetime',
        'is_anonim'  => 'boolean',
    ];

    const KATEGORI = [
        'infrastruktur' => ['label' => 'Infrastruktur',  'icon' => '🚧', 'color' => 'var(--prim-amber-600)', 'badge' => 'warning'],
        'lingkungan'    => ['label' => 'Lingkungan',     'icon' => '♻️', 'color' => 'var(--prim-green-600)', 'badge' => 'success'],
        'keamanan'      => ['label' => 'Keamanan',       'icon' => '🔒', 'color' => 'var(--prim-red-600)',   'badge' => 'danger'],
        'sosial'        => ['label' => 'Sosial',         'icon' => '🤝', 'color' => 'var(--prim-blue-600)', 'badge' => 'info'],
        'administrasi'  => ['label' => 'Administrasi',   'icon' => '📋', 'color' => 'var(--prim-teal-600)', 'badge' => 'info'],
        'lainnya'       => ['label' => 'Lainnya',       'icon' => '•',  'color' => 'var(--prim-gray-500)', 'badge' => 'neutral'],
    ];

    const STATUS = [
        'baru'            => ['label' => 'Baru',             'badge' => 'warning', 'icon' => '🆕'],
        'ditindaklanjuti' => ['label' => 'Ditindaklanjuti',  'badge' => 'info',    'icon' => '⚙️'],
        'selesai'         => ['label' => 'Selesai',          'badge' => 'success', 'icon' => '✅'],
        'ditolak'         => ['label' => 'Ditolak',          'badge' => 'danger',  'icon' => '❌'],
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
        return self::STATUS[$this->status] ?? ['label' => $this->status, 'badge' => 'neutral', 'icon' => '•'];
    }

    public function getPelapor(): string
    {
        if ($this->is_anonim) return 'Anonim';
        return $this->warga?->nama_lengkap ?? 'Tidak diketahui';
    }

    public function getDurasiPenyelesaianAttribute(): ?string
    {
        if (!$this->selesai_at) return null;
        return $this->created_at->diffForHumans($this->selesai_at, true);
    }

    public function scopeAktif($q)
    {
        return $q->whereIn('status', ['baru', 'ditindaklanjuti']);
    }

    public function scopeByKategori($q, string $kategori)
    {
        return $q->where('kategori', $kategori);
    }

    public function rw()            { return $this->belongsTo(Rw::class); }
    public function warga()         { return $this->belongsTo(Warga::class); }
    public function ditanganiOleh() { return $this->belongsTo(User::class, 'ditangani_oleh'); }
    public function tanggapan()     { return $this->hasMany(PengaduanTanggapan::class); }
}
