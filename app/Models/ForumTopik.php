<?php

namespace App\Models;

use App\Models\Scopes\RwScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ForumTopik extends Model
{
    use SoftDeletes;

    protected $table = 'forum_topik';

    protected $fillable = [
        'rw_id', 'user_id', 'tipe', 'kategori',
        'judul', 'isi', 'is_pinned', 'is_locked', 'is_anonim',
        'views_count', 'likes_count', 'komentar_count', 'last_activity_at',
    ];

    protected $casts = [
        'is_pinned'         => 'boolean',
        'is_locked'         => 'boolean',
        'is_anonim'         => 'boolean',
        'last_activity_at'  => 'datetime',
    ];

    const KATEGORI = [
        'umum'         => ['label' => 'Umum',         'badge' => 'neutral'],
        'keamanan'     => ['label' => 'Keamanan',     'badge' => 'danger'],
        'lingkungan'   => ['label' => 'Lingkungan',   'badge' => 'success'],
        'fasilitas'    => ['label' => 'Fasilitas',    'badge' => 'warning'],
        'sosial'       => ['label' => 'Sosial',       'badge' => 'info'],
        'pengumuman'   => ['label' => 'Pengumuman',   'badge' => 'info'],
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new RwScope());
    }

    public function getKategoriConfigAttribute(): array
    {
        return self::KATEGORI[$this->kategori] ?? self::KATEGORI['umum'];
    }

    public function getPenulis(): string
    {
        if ($this->is_anonim) return 'Anonim';
        return $this->user?->name ?? 'Warga';
    }

    public function user()     { return $this->belongsTo(User::class); }
    public function komentar() { return $this->hasMany(ForumKomentar::class, 'forum_topik_id'); }
}
