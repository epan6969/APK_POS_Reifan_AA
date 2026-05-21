<?php

namespace App\Policies;

use App\Models\Produk;
use App\Models\User;

class ProdukPolicy
{
   public function viewAny(User $user): bool
{
    return in_array($user->role->nama, ['admin', 'kasir'], true); // ✅ nama
}

public function view(User $user, Produk $produk): bool
{
    return in_array($user->role->nama, ['admin', 'kasir'], true); // ✅ nama
}

public function create(User $user): bool
{
    return $user->role->nama === 'admin'; // ✅ nama
}

public function update(User $user, Produk $produk): bool
{
    return $user->role->nama === 'admin'; // ✅ nama
}

public function delete(User $user, Produk $produk): bool
{
    return $user->role->nama === 'admin'; // ✅ nama
}
}