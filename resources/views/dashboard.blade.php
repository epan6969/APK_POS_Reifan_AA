@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    @include('layouts.navbar')

    <div class="dash-wrapper">

        <div class="dash-header">
            <h1 class="dash-title">Ringkasan Hari ini</h1>
            <p class="dash-subtitle">{{ $tanggalHariIni->translatedFormat('l, d F Y') }}</p>
        </div>

        @if(auth()->user()->role->nama == 'admin')

            <div class="dash-section">
                <h2 class="dash-section-title">Penjualan Hari Ini</h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="stat-card stat-card-accent">
                            <div class="stat-icon">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                            </div>
                            <div>
                                <div class="stat-label">Total Nilai Penjualan</div>
                                <div class="stat-value">Rp {{ number_format($ringkasan['total_penjualan']) }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                            </div>
                            <div>
                                <div class="stat-label">Jumlah Transaksi</div>
                                <div class="stat-value">{{ $ringkasan['total_transaksi'] }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dash-section">
                <h2 class="dash-section-title">Status Kas & Pembayaran</h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2"/></svg>
                            </div>
                            <div>
                                <div class="stat-label">Total Pembayaran Tunai</div>
                                <div class="stat-value">Rp {{ number_format($ringkasan['total_cash']) }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                            </div>
                            <div>
                                <div class="stat-label">Total Pembayaran Non-Tunai</div>
                                <div class="stat-value">Rp {{ number_format($ringkasan['total_non_tunai']) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @endif

        <div class="dash-section">
            <h2 class="dash-section-title">Status Stok Kritis</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="panel">
                        <div class="panel-header">
                            <span>Stok Rendah</span>
                            <span class="badge-warn">{{ $produkStokRendah->total() }}</span>
                        </div>
                        <div class="table-responsive">
                            <table class="table dash-table mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Nama</th>
                                        <th class="text-end">Stok</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($produkStokRendah as $index => $produk)
                                        <tr>
                                            <td>{{ $produkStokRendah->firstItem() + $index }}</td>
                                            <td>{{ $produk->nama }}</td>
                                            <td class="text-end"><span class="pill pill-warn">{{ $produk->stok }}</span></td>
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
                        <div class="panel-footer">
                            {{ $produkStokRendah->links() }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="panel">
                        <div class="panel-header">
                            <span>Habis Stok</span>
                            <span class="badge-danger">{{ $produkStokHabis->total() }}</span>
                        </div>
                        <div class="table-responsive">
                            <table class="table dash-table mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Nama</th>
                                        <th class="text-end">Stok</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($produkStokHabis as $produk)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $produk->nama }}</td>
                                            <td class="text-end"><span class="pill pill-danger">{{ $produk->stok }}</span></td>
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
                        <div class="panel-footer">
                            {{ $produkStokHabis->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="dash-section">
            <h2 class="dash-section-title">Produk Terlaris</h2>
            <div class="panel">
                <div class="table-responsive">
                    <table class="table dash-table mb-0">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th class="text-end">Stok</th>
                                <th class="text-end">Unit Terjual</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($produkTerlaris as $produk)
                                <tr>
                                    <td>{{ $produk->nama }}</td>
                                    <td class="text-end">{{ $produk->stok }}</td>
                                    <td class="text-end fw-semibold">{{ $produk->total_terjual }}</td>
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

    </div>

    <style>
        :root {
            --brand-ink: #1a2332;
            --brand-accent: #ff6b35;
            --border-soft: #e7e9ee;
        }

        .dash-wrapper {
            padding: 1.5rem clamp(1rem, 4vw, 2.5rem) 3rem;
        }

        .dash-header {
            margin-bottom: 1.75rem;
        }
        .dash-title {
            font-weight: 700;
            color: var(--brand-ink);
            margin-bottom: 0.15rem;
        }
        .dash-subtitle {
            color: #8a92a3;
            margin-bottom: 0;
        }

        .dash-section {
            margin-bottom: 2.25rem;
        }
        .dash-section-title {
            font-size: 1rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #8a92a3;
            margin-bottom: 0.9rem;
        }

        .stat-card {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: #fff;
            border: 1px solid var(--border-soft);
            border-radius: 12px;
            padding: 1.1rem 1.25rem;
            height: 100%;
        }
        .stat-card-accent {
            border-color: rgba(255, 107, 53, 0.35);
            background: linear-gradient(135deg, rgba(255,107,53,0.06), #fff);
        }
        .stat-icon {
            flex: 0 0 44px;
            height: 44px;
            width: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--brand-ink);
            color: #fff;
        }
        .stat-card-accent .stat-icon {
            background: var(--brand-accent);
        }
        .stat-label {
            font-size: 0.8rem;
            color: #8a92a3;
            margin-bottom: 0.15rem;
        }
        .stat-value {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--brand-ink);
        }

        .panel {
            background: #fff;
            border: 1px solid var(--border-soft);
            border-radius: 12px;
            overflow: hidden;
        }
        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.85rem 1.1rem;
            font-weight: 600;
            color: var(--brand-ink);
            border-bottom: 1px solid var(--border-soft);
        }
        .panel-footer {
            padding: 0.5rem 1.1rem 0.85rem;
        }

        .dash-table {
            margin-bottom: 0;
        }
        .dash-table thead th {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #8a92a3;
            border-bottom: 1px solid var(--border-soft);
            font-weight: 600;
            padding: 0.7rem 1.1rem;
        }
        .dash-table tbody td {
            padding: 0.65rem 1.1rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f2f5;
        }
        .dash-table tbody tr:last-child td {
            border-bottom: none;
        }

        .pill {
            display: inline-block;
            padding: 0.15rem 0.6rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .pill-warn {
            background: #fff3e0;
            color: #b25e00;
        }
        .pill-danger {
            background: #fde8e8;
            color: #c62828;
        }
        .badge-warn, .badge-danger {
            font-size: 0.75rem;
            font-weight: 700;
            padding: 0.15rem 0.55rem;
            border-radius: 20px;
        }
        .badge-warn {
            background: #fff3e0;
            color: #b25e00;
        }
        .badge-danger {
            background: #fde8e8;
            color: #c62828;
        }
    </style>

@endsection