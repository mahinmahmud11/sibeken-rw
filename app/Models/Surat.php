<?php

namespace App\Models;

use App\Models\Scopes\RwScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Surat extends Model
{
    use SoftDeletes;

    protected $table = 'surat';

    protected $fillable = [
        'rw_id', 'rt_id', 'warga_id', 'dibuat_oleh',
        'nomor_surat',
        'jenis_surat', 'perihal', 'keperluan',
        'data_tambahan', 'catatan_pemohon',
        'status', 'catatan_penolakan',
        'disetujui_ketua_rt', 'disetujui_rt_at',
        'disetujui_ketua_rw', 'disetujui_rw_at',
        'ttd_ketua_rt_path', 'ttd_ketua_rw_path', 'ttd_at',
        'pdf_path', 'download_count',
    ];

    protected $casts = [
        'disetujui_rt_at' => 'datetime',
        'disetujui_rw_at' => 'datetime',
        'ttd_at'          => 'datetime',
        'data_tambahan'   => 'array',
    ];

    const JENIS_LIST = [
        'domisili'          => ['label' => 'Surat Keterangan Domisili',  'icon' => '🏠', 'desc' => 'Bukti bertempat tinggal di wilayah RT/RW'],
        'pengantar_skck'    => ['label' => 'Surat Pengantar SKCK',       'icon' => '🔏', 'desc' => 'Pengantar untuk permohonan SKCK ke Kepolisian'],
        'tidak_mampu'       => ['label' => 'Surat Keterangan Tidak Mampu','icon' => '📋', 'desc' => 'Keterangan kondisi ekonomi untuk berbagai keperluan'],
        'kematian'          => ['label' => 'Surat Keterangan Kematian',  'icon' => '📄', 'desc' => 'Keterangan resmi meninggalnya warga'],
        'kelahiran'         => ['label' => 'Surat Keterangan Kelahiran', 'icon' => '👶', 'desc' => 'Keterangan resmi kelahiran'],
        'pindah'            => ['label' => 'Surat Keterangan Pindah',    'icon' => '📦', 'desc' => 'Keterangan pindah domisili'],
        'usaha'             => ['label' => 'Surat Keterangan Usaha',     'icon' => '🏪', 'desc' => 'Keterangan adanya usaha di wilayah RT/RW'],
        'keterangan_umum'   => ['label' => 'Surat Keterangan Umum',     'icon' => '📝', 'desc' => 'Surat keterangan untuk keperluan lainnya'],
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new RwScope());
    }

    public function getJenisSuratLabelAttribute(): string
    {
        return self::JENIS_LIST[$this->jenis_surat]['label'] ?? ucfirst($this->jenis_surat);
    }

    public function getStatusConfigAttribute(): array
    {
        return match($this->status) {
            'menunggu'  => ['badge' => 'warning',  'label' => 'Menunggu',   'icon' => '⏳'],
            'diproses'  => ['badge' => 'info',     'label' => 'Diproses',   'icon' => '⚙️'],
            'disetujui' => ['badge' => 'success',  'label' => 'Disetujui',  'icon' => '✅'],
            'selesai'   => ['badge' => 'success',  'label' => 'Selesai',    'icon' => '✅'],
            'ditolak'   => ['badge' => 'danger',   'label' => 'Ditolak',    'icon' => '❌'],
            default     => ['badge' => 'neutral',  'label' => $this->status,'icon' => '•'],
        };
    }

    public function rtSudahSetujui(): bool
    {
        return !is_null($this->disetujui_ketua_rt);
    }

    public function rwSudahSetujui(): bool
    {
        return !is_null($this->disetujui_ketua_rw);
    }

    public function bisaDisetujuiOleh(User $user): bool
    {
        if ($user->hasRole('ketua_rt') && !$this->rtSudahSetujui() && $this->status === 'menunggu') {
            return $user->rt_id === $this->rt_id;
        }
        if ($user->hasRole(['ketua_rw','admin']) && $this->rtSudahSetujui() && $this->status === 'diproses') {
            return true;
        }
        return false;
    }

    public function rw()           { return $this->belongsTo(Rw::class); }
    public function rt()           { return $this->belongsTo(Rt::class); }
    public function warga()        { return $this->belongsTo(Warga::class); }
    public function dibuatOleh()   { return $this->belongsTo(User::class, 'dibuat_oleh'); }
    public function disetujuiKetuaRt()  { return $this->belongsTo(User::class, 'disetujui_ketua_rt'); }
    public function disetujuiKetuaRw()  { return $this->belongsTo(User::class, 'disetujui_ketua_rw'); }
}
