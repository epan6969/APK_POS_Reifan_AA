@extends('layouts.app')

@section('title', 'Produk')

@section('content')

    @include('layouts.navbar')

    <div class="container-fluid mt-4">

        {{-- Header --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h1 class="fw-bold mb-1">Produk</h1>
                <p class="text-muted mb-0">Kelola daftar produk dan stok toko Anda.</p>
            </div>
        
 
    @if(auth()->user()->role === 'admin' || auth()->user()->role_id == 1)
            {{-- Tombol Tambah --}}
            <div class="d-flex gap-2">
                {{-- 1. Tombol Tambah Jenis --}}
                    <a href="{{ route('jenis.create') }}"
                    class="btn btn-outline-dark rounded-pill px-4 py-2 fw-semibold">
                        <i class="bi bi-plus-lg"></i> Tambah Jenis
                    </a>
      
    @endif
                {{-- 2. Tombol Tambah Produk --}}
                @can('create', \App\Models\Produk::class)
                    <a href="{{ route('produk.create') }}"
                       class="btn rounded-pill px-4 py-2 fw-semibold text-white"
                       style="background:#000000;">
                        <i class="bi bi-plus-lg"></i> Tambah Produk
                    </a>
                @endcan
            </div>
        </div>

        {{-- Search --}}
        <form action="{{ route('produk.index') }}" method="GET" class="mb-4">
            <div class="input-group rounded-3 border" style="max-width: 400px; overflow: hidden;">
                <span class="input-group-text bg-white border-0">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    class="form-control border-0 shadow-none"
                    placeholder="Cari nama produk..."
                >
                <button class="btn btn-light border-0 fw-semibold" type="submit">
                    Cari
                </button>
            </div>
        </form>

        {{-- Card Tabel --}}
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead>
                            <tr class="table-dark">
                                <th class="ps-3">#</th>
                                <th>Foto</th>
                                <th>Nama Jenis</th>
                                <th>Nama</th>
                                <th class="text-end">Harga Modal</th>
                                <th class="text-end">Harga Jual</th>
                                <th class="text-end">Stok</th>
                                <th class="text-end pe-3">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($products as $product)
                                <tr>
                                    <td class="ps-3">{{ $products->firstItem() + $loop->index }}</td>
                                    <td>
                                        <img src="{{ asset('storage/'.$product->foto) }}"
                                             width="48"
                                             height="48"
                                             class="rounded-3 border"
                                             style="object-fit: cover;"
                                             alt="{{ $product->nama }}">
                                    </td>
                                    <td class="fw-semibold">{{ $product->jenis?->nama_jenis ?? '-' }}</td>
                                    <td class="fw-semibold">{{ $product->nama }}</td>
                                    <td class="text-end">Rp {{ number_format($product->harga_beli) }}</td>
                                    <td class="text-end">Rp {{ number_format($product->harga_jual) }}</td>
                                    <td class="text-end">
                                        @if ($product->stok == 0)
                                            <span class="badge rounded-pill" style="background:#fde8e8;color:#c62828;">
                                                {{ $product->stok }}
                                            </span>
                                        @elseif ($product->stok <= 10)
                                            <span class="badge rounded-pill" style="background:#fff3e0;color:#b25e00;">
                                                {{ $product->stok }}
                                            </span>
                                        @else
                                            <span class="badge rounded-pill" style="background:#e6f6ec;color:#1e7d3c;">
                                                {{ $product->stok }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-3">
                                        <div class="d-flex gap-2 justify-content-end">
                                            @can('update', $product)
                                                <a href="{{ route('produk.edit', $product) }}"
                                                   class="btn btn-warning btn-sm text-black">
                                                    Edit
                                                </a>
                                            @endcan

                                            @can('delete', $product)
                                                <form action="{{ route('produk.destroy', $product) }}" method="POST" class="d-inline"
                                                      onsubmit="return confirm('Apakah anda yakin akan menghapus produk ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm text-white">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        Data produk tidak tersedia.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted small">
                @if($products->total() > 0)
                    Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }} results
                @endif
            </div>
            {{ $products->links() }}
        </div>

    </div>

@endsection