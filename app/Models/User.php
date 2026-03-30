<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password',
        'rw_id', 'rt_id', 'role',
        'is_active', 'last_login_at',
        'avatar_path', 'phone',
        'google_id',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at'     => 'datetime',
        'is_active'         => 'boolean',
        'password'          => 'hashed',
    ];

    const ROLES = [
        'admin'      => 'Admin Sistem',
        'ketua_rw'   => 'Ketua RW',
        'sekretaris' => 'Sekretaris RW',
        'bendahara'  => 'Bendahara RW',
        'ketua_rt'   => 'Ketua RT',
        'warga'      => 'Warga',
    ];

    public function hasRole(string|array $role): bool
    {
        return in_array($this->role, (array) $role);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPengurusRw(): bool
    {
        return in_array($this->role, ['admin', 'ketua_rw', 'sekretaris', 'bendahara']);
    }

    public function canApproveSurat(): bool
    {
        return in_array($this->role, ['admin', 'ketua_rw', 'ketua_rt']);
    }

    public function firstName(): string
    {
        return explode(' ', $this->name)[0];
    }

    public function avatarColor(): string
    {
        $palette = ['#1565C0','#00838F','#2E7D32','#E65100','#6A1B9A','#AD1457','#00695C'];
        return $palette[abs(crc32($this->email)) % count($palette)];
    }

    public function initials(): string
    {
        return collect(explode(' ', $this->name))
            ->take(2)
            ->map(fn($w) => strtoupper($w[0] ?? ''))
            ->join('');
    }

    public function getRoleLabelAttribute(): string
    {
        if ($this->role === 'ketua_rt' && $this->rt) {
            return "Ketua RT {$this->rt->nomor}";
        }
        return self::ROLES[$this->role] ?? ucfirst($this->role);
    }

    public function rw()
    {
        return $this->belongsTo(Rw::class);
    }

    public function rt()
    {
        return $this->belongsTo(Rt::class);
    }

    public function warga()
    {
        return $this->hasOne(Warga::class);
    }

    public function aktivitasLogs()
    {
        return $this->hasMany(AktivitasLog::class)->latest();
    }
}
