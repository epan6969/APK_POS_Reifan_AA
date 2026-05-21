<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Pagination\Paginator;
use App\Models\Produk;
use App\Models\ItemPenjualan;    
use App\Policies\ItemPenjualanPolicy;
use App\Models\Penjualan;
use App\Policies\ProdukPolicy;
use App\Policies\PenjualanPolicy;

class AppServiceProvider extends ServiceProvider
{
    protected $policies = [
    Produk::class => ProdukPolicy::class,
    Penjualan::class => PenjualanPolicy::class,
    ItemPenjualan::class => ItemPenjualanPolicy::class, 
];
    

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Gate::policy(Produk::class, ProdukPolicy::class);
        Gate::policy(Penjualan::class, PenjualanPolicy::class);
    }
}
