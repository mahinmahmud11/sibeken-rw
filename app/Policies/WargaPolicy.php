<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Warga;
use Illuminate\Support\Facades\Gate;

class WargaPolicy
{
    public function viewAny(User $user): bool { return true; }

    public function view(User $user, Warga $warga): bool
    {
        if ($user->hasRole('warga')) {
            return $warga->user_id === $user->id;
        }
        return $user->rw_id === $warga->rw_id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(['admin', 'ketua_rw', 'sekretaris', 'ketua_rt']);
    }

    public function update(User $user, Warga $warga): bool
    {
        return $user->hasRole(['admin', 'ketua_rw', 'sekretaris', 'ketua_rt']) && $user->rw_id === $warga->rw_id;
    }

    public function verify(User $user, Warga $warga): bool
    {
        return $user->isPengurusRw() && $user->rw_id === $warga->rw_id;
    }

    public function delete(User $user, Warga $warga): bool
    {
        return $user->hasRole(['admin', 'ketua_rw']) && $user->rw_id === $warga->rw_id;
    }
}
