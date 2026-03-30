<?php

namespace App\Models;

use App\Models\Scopes\RwScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Warga extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'warga';

    protected $fillable = [
        'rw_id', 'rt_id', 'user_id',
        'nik', 'no_kk', 'nama_lengkap',
        'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir',
        'agama', 'golongan_darah', 'status_perkawinan',
        'pekerjaan', 'pendidikan',
        'is_kepala_keluarga', 'status_dalam_keluarga',
        'alamat', 'status_domisili',
        'bpjs_kesehatan', 'no_bpjs_kesehatan', 'bpjs_ketenagakerjaan',
        'is_dtks',
        'status_verifikasi', 'verified_at', 'verified_by', 'catatan_verifikasi',
        'ktp_path', 'kk_path', 'foto_path',
    ];

    protected $casts = [
        'tanggal_lahir'         => 'date',
        'verified_at'           => 'datetime',
        'is_kepala_keluarga'    => 'boolean',
        'bpjs_kesehatan'        => 'boolean',
        'bpjs_ketenagakerjaan'  => 'boolean',
        'is_dtks'               => 'boolean',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new RwScope());
    }

    // ── Accessors ─────────────────────────────────────────
    public function getUmurAttribute(): int
    {
        return $this->tanggal_lahir->age;
    }

    public function getJenisKelaminLabelAttribute(): string
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    public function getStatusVerifikasiLabelAttribute(): array
    {
        return match($this->status_verifikasi) {
            'terverifikasi' => ['label' => 'Terverifikasi', 'badge' => 'success'],
            'ditolak'       => ['label' => 'Ditolak',       'badge' => 'danger'],
            default         => ['label' => 'Belum Verifikasi', 'badge' => 'warning'],
        };
    }

    // ── Query Scopes ──────────────────────────────────────
    public function scopeKepalaKeluarga($q)
    {
        return $q->where('is_kepala_keluarga', true);
    }

    public function scopeTerverifikasi($q)
    {
        return $q->where('status_verifikasi', 'terverifikasi');
    }

    public function scopeByRt($q, $rtId)
    {
        return $q->where('rt_id', $rtId);
    }

    public function scopeSearch($q, string $term)
    {
        return $q->where(function ($b) use ($term) {
            $b->where('nama_lengkap', 'like', "%{$term}%")
              ->orWhere('nik', 'like', "%{$term}%")
              ->orWhere('no_kk', 'like', "%{$term}%");
        });
    }

    // ── Relations ─────────────────────────────────────────
    public function rw()
    {
        return $this->belongsTo(Rw::class);
    }

    public function rt()
    {
        return $this->belongsTo(Rt::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function anggotaKeluarga()
    {
        return $this->hasMany(Warga::class, 'no_kk', 'no_kk')
            ->where('id', '!=', $this->id);
    }

    public function surat()
    {
        return $this->hasMany(Surat::class);
    }

    public function pengaduan()
    {
        return $this->hasMany(Pengaduan::class);
    }

    public function bansosProgram()
    {
        return $this->belongsToMany(BansosProgram::class, 'bansos_penerima', 'warga_id', 'bansos_program_id')
            ->withPivot(['is_disalurkan', 'disalurkan_at', 'catatan'])
            ->withTimestamps();
    }
}
