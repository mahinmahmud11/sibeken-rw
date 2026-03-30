<?php

namespace App\Policies;

use App\Models\Surat;
use App\Models\User;

class SuratPolicy
{
    public function viewAny(User $user): bool
    {
        return true; 
    }

    public function view(User $user, Surat $surat): bool
    {
        if ($user->hasRole('warga')) {
            return $surat->warga?->user_id === $user->id;
        }
        return $user->rw_id === $surat->rw_id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Surat $surat): bool
    {
        return $surat->status === 'menunggu' &&
               $surat->warga?->user_id === $user->id;
    }

    public function approve(User $user, Surat $surat): bool
    {
        return $user->canApproveSurat() && $user->rw_id === $surat->rw_id;
    }

    public function delete(User $user, Surat $surat): bool
    {
        return $user->isPengurusRw() && $user->rw_id === $surat->rw_id;
    }
}
