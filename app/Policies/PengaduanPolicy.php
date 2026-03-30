<?php

namespace App\Policies;

use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class PengaduanPolicy
{
    public function viewAny(User $user): bool { return true; }

    public function view(User $user, Pengaduan $pengaduan): bool
    {
        if ($user->hasRole('warga')) {
            return $pengaduan->warga?->user_id === $user->id;
        }
        return $user->rw_id === $pengaduan->rw_id;
    }

    public function create(User $user): bool { return true; }

    public function reply(User $user, Pengaduan $pengaduan): bool
    {
        if ($user->hasRole('warga')) {
            return $pengaduan->warga?->user_id === $user->id;
        }
        return $user->rw_id === $pengaduan->rw_id;
    }

    public function updateStatus(User $user, Pengaduan $pengaduan): bool
    {
        return $user->isPengurusRw() && $user->rw_id === $pengaduan->rw_id;
    }

    public function delete(User $user, Pengaduan $pengaduan): bool
    {
        $isOwner = $pengaduan->warga?->user_id === $user->id;
        return ($isOwner || $user->isPengurusRw()) && $user->rw_id === $pengaduan->rw_id;
    }
}
