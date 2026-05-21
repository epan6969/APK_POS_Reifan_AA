<?php

namespace App\Policies;

use App\Models\Penjualan;
use App\Models\User;

class PenjualanPolicy
{
    public function update(User $user, Penjualan $penjualan): bool
    {
        return $user->role->nama === 'admin'
            && $penjualan->status === 'OPEN';
    }

    public function delete(User $user, Penjualan $penjualan): bool
    {
        return $user->role->nama === 'admin'
            && $penjualan->status === 'OPEN';
    }
}