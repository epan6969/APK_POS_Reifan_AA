<?php

namespace App\Policies;

use App\Models\Jenis;
use App\Models\User;

class JenisPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'kasir']);
    }

    public function view(User $user, Jenis $jenis): bool
    {
        return in_array($user->role, ['admin', 'kasir']);
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'kasir']);
    }

    public function update(User $user, Jenis $jenis): bool
    {
        return in_array($user->role, ['admin', 'kasir']);
    }

    public function delete(User $user, Jenis $jenis): bool
    {
        // misal cuma admin yang boleh hapus
        return $user->role === 'admin';
    }

    public function restore(User $user, Jenis $jenis): bool
    {
        return $user->role === 'admin';
    }

    public function forceDelete(User $user, Jenis $jenis): bool
    {
        return $user->role === 'admin';
    }
}