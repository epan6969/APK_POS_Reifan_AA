@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    @include('layouts.navbar')

    <div class="container-fluid mt-4">

        {{-- Header --}}
        <div class="mb-4">
            <h1 class="fw-bold mb-1">Ringkasan Hari ini</h1>
            <p class="text-muted mb-0">{{ $tanggalHariIni->translatedFormat('l, d F Y') }}</p>
        </div>

        @if(auth()->user()->role->nama == 'admin')

            {{-- Penjualan Hari Ini --}}
            <h2 class="text-uppercase text-muted fw-bold small mb-3" style="letter-spacing: .04em;">
                Penjualan Hari Ini
            </h2>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                                style="width:48px;height:48px;background:#e7f0ff;color:#2f6fed;">
                                <i class="bi bi-cash-stack fs-5"></i>
                            </div>
                            <div>
                                <div class="text-muted small mb-1">Total Nilai Penjualan</div>
                                <div class="fs-5 fw-bold">Rp {{ number_format($ringkasan['total_penjualan']) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                                style="width:48px;height:48px;background:#e7f0ff;color:#2f6fed;">
                                <i class="bi bi-receipt fs-5"></i>
                            </div>
                            <div>
                                <div class="text-muted small mb-1">Jumlah Transaksi</div>
                                <div class="fs-5 fw-bold">{{ $ringkasan['total_transaksi'] }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Status Kas & Pembayaran --}}
            <h2 class="text-uppercase text-muted fw-bold small mb-3" style="letter-spacing: .04em;">
                Status Kas & Pembayaran
            </h2>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                                style="width:48px;height:48px;background:#e5f7ee;color:#1a9c5b;">
                                <i class="bi bi-wallet2 fs-5"></i>
                            </div>
                            <div>
                                <div class="text-muted small mb-1">Total Pembayaran Tunai</div>
                                <div class="fs-5 fw-bold">Rp {{ number_format($ringkasan['total_cash']) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                                style="width:48px;height:48px;background:#e5f7ee;color:#1a9c5b;">
                                <i class="bi bi-credit-card fs-5"></i>
                            </div>
                            <div>
                                <div class="text-muted small mb-1">Total Pembayaran Non-Tunai</div>
                                <div class="fs-5 fw-bold">Rp {{ number_format($ringkasan['total_non_tunai']) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @endif

        {{-- Status Stok Kritis --}}
        <h2 class="text-uppercase text-muted fw-bold small mb-3" style="letter-spacing: .04em;">
            Status Stok Kritis
        </h2>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body d-flex justify-content-between align-items-center py-3">
                        <span class="fw-semibold">
                            <i class="bi bi-exclamation-triangle-fill text-warning me-1"></i>
                            Stok Rendah
                        </span>
                        <span class="badge rounded-pill" style="background:#fff3e0;color:#b25e00;">
                            {{ $produkStokRendah->total() }}
                        </span>
                    </div>
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead>
                                <tr class="table-dark">
                                    <th class="ps-3">#</th>
                                    <th>Nama</th>
                                    <th class="text-end pe-3">Stok</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($produkStokRendah as $index => $produk)
                                    <tr>
                                        <td class="ps-3">{{ $produkStokRendah->firstItem() + $index }}</td>
                                        <td>{{ $produk->nama }}</td>
                                        <td class="text-end pe-3">
                                            <span class="badge rounded-pill" style="background:#fff3e0;color:#b25e00;">
                                                {{ $produk->stok }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-muted text-center py-3">
                                            Seluruh produk berada dalam kondisi stok aman.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="card-body pt-2 pb-3">
                        {{ $produkStokRendah->links() }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body d-flex justify-content-between align-items-center py-3">
                        <span class="fw-semibold">
                            <i class="bi bi-x-circle-fill text-danger me-1"></i>
                            Habis Stok
                        </span>
                        <span class="badge rounded-pill" style="background:#fde8e8;color:#c62828;">
                            {{ $produkStokHabis->total() }}
                        </span>
                    </div>
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead>
                                <tr class="table-dark">
                                    <th class="ps-3">#</th>
                                    <th>Nama</th>
                                    <th class="text-end pe-3">Stok</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($produkStokHabis as $produk)
                                    <tr>
                                        <td class="ps-3">{{ $loop->iteration }}</td>
                                        <td>{{ $produk->nama }}</td>
                                        <td class="text-end pe-3">
                                            <span class="badge rounded-pill" style="background:#fde8e8;color:#c62828;">
                                                {{ $produk->stok }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-muted text-center py-3">
                                            Seluruh produk berada dalam kondisi stok aman.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="card-body pt-2 pb-3">
                        {{ $produkStokHabis->links() }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Produk Terlaris --}}
        <h2 class="text-uppercase text-muted fw-bold small mb-3" style="letter-spacing: .04em;">
            <i class="bi bi-trophy-fill text-warning me-1"></i>
            Produk Terlaris
        </h2>
        <div class="card shadow-sm border-0 mb-4">
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                        <tr class="table-dark">
                            <th class="ps-3">Nama</th>
                            <th class="text-end">Stok</th>
                            <th class="text-end pe-3">Unit Terjual</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($produkTerlaris as $produk)
                            <tr>
                                <td class="ps-3">{{ $produk->nama }}</td>
                                <td class="text-end">{{ $produk->stok }}</td>
                                <td class="text-end pe-3">
                                    <span class="badge rounded-pill" style="background:#f0e7ff;color:#7c3aed;">
                                        {{ $produk->total_terjual }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-muted text-center py-3">
                                    Belum ada data penjualan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

@endsection