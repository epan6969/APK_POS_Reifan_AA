@extends('layouts.app')

@section('title', 'Penjualan')

@section('content')

    @include('layouts.navbar')

    <div class="container-fluid mt-4">

        @if (session('errors'))
            <div class="alert alert-danger">
                {{ session('errors') }}
            </div>
        @endif

        {{-- Header: Judul + Subtitle + Tombol Tambah --}}
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h1 class="fw-bold mb-1">Penjualan</h1>
                <p class="text-muted mb-0">Kelola data transaksi penjualan toko Anda.</p>
            </div>
            <a href="{{ route('penjualan.create') }}"
                class="btn btn-dark rounded-pill px-4 py-2 fw-semibold">
                <i class="bi bi-plus-lg"></i> Tambah Penjualan
            </a>
        </div>

        {{-- Search --}}
        <form action="{{ route('penjualan.index') }}" method="GET" class="mb-4">
            <div class="d-flex flex-wrap align-items-center gap-2">
                
                <div class="input-group rounded-3 border" style="max-width: 220px; overflow: hidden;">
                    <span class="input-group-text bg-white border-0">
                        <i class="bi bi-calendar3 text-muted"></i>
                    </span>
                    <input
                        type="date"
                        name="tanggal"
                        value="{{ request()->tanggal }}"
                        class="form-control border-0 shadow-none"
                        aria-label="Tanggal transaksi"
                    >
                </div>
                <button class="btn btn-dark fw-semibold" type="submit">
                    Cari
                </button>
            </div>
        </form>

        {{-- Card Tabel --}}
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr class="table-dark">
                            <th scope="col" class="ps-3">No</th>
                          
                            <th scope="col">Kasir</th>
                            <th scope="col">Total Pembayaran</th>
                            <th scope="col">Metode Pembayaran</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $sale)
                            <tr>
                                <td class="ps-3">{{ $sales->firstItem() + $loop->index }}</td>
                                
                                <td>{{ $sale->user->name }}</td>
                                <td>Rp. {{ number_format($sale->total_pembayaran) }}</td>
                                <td>{{ $sale->metode_pembayaran }}</td>
                                <td>{{ $sale->status }}</td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('penjualan.show', $sale) }}" 
                                           class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1"
                                           title="Detail Penjualan">
                                           
                                            <span>Detail</span>
                                        </a>
                                    @can('update', $sale)
                                        <a href="{{ route('penjualan.edit', $sale) }}"
                                            class="btn btn-warning btn-sm text-white fw-semibold">
                                            Edit
                                        </a>
                                    @endcan
                                    @can('delete', $sale)
                                        <form action="{{ route('penjualan.destroy', $sale) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Apakah anda yakin akan menghapus penjualan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm fw-semibold">
                                                Hapus
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Transaksi Tidak Ditemukan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted small">
                @if($sales->total() > 0)
                    Showing {{ $sales->firstItem() }} to {{ $sales->lastItem() }} of {{ $sales->total() }} results
                @endif
            </div>
            {{ $sales->links() }}
        </div>

    </div>

@endsection