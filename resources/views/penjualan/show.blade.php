@extends('layouts.app')

@section('title', 'Detail Penjualan #' . ($sale->no_nota ?? $sale->id))

@section('content')



{{-- Tombol Kembali & Cetak (Sembunyi saat dicetak) --}}
<div class="d-flex justify-content-between align-items-center mb-4 mt-4 d-print-none">
    <a href="{{ route('penjualan.index') }}" class="pos-back-btn">
        <i class="bi bi-arrow-left"></i>
        <span>Kembali ke Penjualan</span>
    </a>
</div>

{{-- Container Struk / Transaksi --}}
<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-7">
        <div class="card pos-receipt-card bg-white">

            {{-- Header Card / Nota --}}
            <div class="pos-receipt-header">
                <h4>STRUK PENJUALAN</h4>
                <span class="font-monospace pos-nota">No. Nota: #{{ $sale->no_nota ?? $sale->id }}</span>

                <div>
                    @php
                        $status = strtolower($sale->status ?? 'selesai');
                        $badgeClass = in_array($status, ['selesai', 'lunas', 'completed'])
                            ? 'pos-status-success'
                            : 'pos-status-pending';
                    @endphp
                    <span class="pos-status-badge {{ $badgeClass }}">
                        {{ $sale->status ?? 'COMPLETED' }}
                    </span>
                </div>
            </div>

            {{-- Informasi Transaksi (2 Kolom) --}}
            <div class="card-body p-4">
                <div class="row g-3 pos-info-row">
                    <div class="col-6">
                        <span class="pos-info-label d-block">Kasir</span>
                        <span class="pos-info-value d-block">{{ $sale->user->name ?? 'Kasir System' }}</span>
                    </div>
                    <div class="col-6 text-end">
                        <span class="pos-info-label d-block">Waktu Transaksi</span>
                        <span class="pos-info-value font-monospace d-block">
                            {{ $sale->created_at ? $sale->created_at->translatedFormat('d M Y, H:i') : '-' }}
                        </span>
                    </div>
                </div>

                {{-- Tabel Item Penjualan --}}
                <h6 class="pos-section-title">Rincian Produk</h6>
                <div class="table-responsive mb-4">
                    <table class="table table-borderless align-middle pos-items-table">
                        <thead>
                            <tr>
                                <th class="ps-3" style="width: 40%;">Produk</th>
                                <th class="text-center">Jenis</th>
                                <th class="text-center">Harga</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end pe-3">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sale->itemPenjualan as $item)
                                <tr class="border-bottom">
                                    <td class="ps-3">
                                        <div class="fw-semibold text-dark">{{ $item->produk->nama ?? 'Produk Dihapus' }}</div>
                                    </td>
                                    <td class="text-center text-muted small">
                                        {{ $item->produk?->jenis?->nama_jenis ?? '-' }}
                                    </td>
                                    <td class="text-center text-muted small">
                                        Rp {{ number_format($item->produk->harga_jual ?? ($item->subtotal / max($item->kuantitas, 1)), 0, ',', '.') }}
                                    </td>
                                    <td class="text-center fw-semibold">
                                        {{ $item->kuantitas }}
                                    </td>
                                    <td class="text-end pe-3 fw-bold text-dark">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        Tidak ada item pada transaksi ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                

                @if (strtoupper($sale->metode_pembayaran ?? '') === 'QRIS')
                    <div class="text-center mb-4">
                        <img src="{{ route('qris.image') }}" alt="QR Code Pembayaran"
                            class="img-fluid" style="max-width:180px;">
                        <p class="text-muted small mt-2 mb-0">Dibayar via QRIS</p>
                    </div>
                @endif

                {{-- Summary & Pembayaran --}}
                <div class="row justify-content-end w-100 m-0">
                    <div class="pos-summary-box">

                        <!-- Baris 1: Metode Pembayaran -->
                        <div class="d-flex justify-content-between align-items-center mb-2 small">
                            <span class="text-muted">Metode Pembayaran:</span>
                            <span class="pos-payment-badge">
                                {{ $sale->metode_pembayaran ?? $sale->payment_method ?? 'CASH' }}
                            </span>
                        </div>

                        <hr class="my-2 text-muted opacity-25">

                        <!-- Baris 2: Total Pembayaran (Kiri vs Kanan) -->
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-dark">Total Pembayaran:</span>
                            <span class="pos-total-value text-end">
                                Rp {{ number_format($sale->total_pembayaran ?? $sale->total_harga ?? 0, 0, ',', '.') }}
                            </span>
                        </div>

                        <hr class="my-2 text-muted opacity-25">

                        <!-- Baris 3: Uang Dibayar -->
                        <div class="d-flex justify-content-between align-items-center mb-2 small">
                            <span class="text-muted">Uang Dibayar:</span>
                            <span class="fw-semibold">Rp {{ number_format($sale->jumlah_dibayar ?? 0, 0, ',', '.') }}</span>
                        </div>

                        <!-- Baris 4: Kembalian -->
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Kembalian:</span>
                            <span class="fw-bold">Rp {{ number_format($sale->kembalian ?? 0, 0, ',', '.') }}</span>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Footer Struk --}}
            <div class="pos-receipt-footer">
                <p class="mb-1">Terima kasih telah berbelanja!</p>
                <span class="font-monospace opacity-50">-- Simpan struk ini sebagai bukti pembayaran --</span>
            </div>

        </div>
    </div>
</div>
<style>
    :root{
        --pos-dark:#182420;
        --pos-green:#1f8a5f;
        --pos-green-light:#d7f7e3;
        --pos-green-text:#188a53;
        --pos-yellow:#f7b500;
        --pos-red:#ef4463;
        --pos-red-light:#fdecef;
        --pos-gray:#6b7280;
        --pos-border:#eef1f0;
    }

    .pos-back-btn{
        border:1px solid var(--pos-border);
        background:#fff;
        color:#111827;
        border-radius:999px;
        padding:.55rem 1.1rem;
        font-weight:600;
        font-size:.88rem;
        display:inline-flex;
        align-items:center;
        gap:.5rem;
        transition:background .15s, border-color .15s;
    }
    .pos-back-btn:hover{
        background:#f5f6f6;
        border-color:#d5d8d7;
        color:#111827;
    }

    .pos-receipt-card{
        border:none;
        border-radius:18px;
        box-shadow:0 4px 18px rgba(0,0,0,.06);
        overflow:hidden;
    }

    .pos-receipt-header{
        background:var(--pos-dark);
        padding:1.75rem 1.5rem;
        text-align:center;
        border-bottom:none;
    }
    .pos-receipt-header h4{
        color:#fff;
        font-weight:700;
        letter-spacing:.02em;
        margin-bottom:.25rem;
    }
    .pos-receipt-header .pos-nota{
        color:rgba(255,255,255,.65);
        font-size:.82rem;
    }

    .pos-status-badge{
        display:inline-block;
        margin-top:.75rem;
        padding:.35rem .9rem;
        border-radius:999px;
        font-weight:700;
        font-size:.72rem;
        text-transform:uppercase;
        letter-spacing:.04em;
    }
    .pos-status-success{
        background:var(--pos-green-light);
        color:var(--pos-green-text);
    }
    .pos-status-pending{
        background:#fff4d6;
        color:#a5710a;
    }

    .pos-info-row{
        border-bottom:1px solid var(--pos-border);
        padding-bottom:1rem;
        margin-bottom:1.5rem;
        font-size:.88rem;
    }
    .pos-info-label{
        color:var(--pos-gray);
        font-size:.78rem;
        text-transform:uppercase;
        letter-spacing:.03em;
        margin-bottom:.25rem;
    }
    .pos-info-value{
        color:#111827;
        font-weight:700;
    }

    .pos-section-title{
        font-weight:700;
        color:#111827;
        font-size:.95rem;
        margin-bottom:.9rem;
    }

    .pos-items-table{
        margin-bottom:0;
    }
    .pos-items-table thead th{
        background:var(--pos-dark);
        color:#fff;
        border:none;
        font-weight:600;
        font-size:.75rem;
        text-transform:uppercase;
        letter-spacing:.03em;
        padding:.75rem .9rem;
    }
    .pos-items-table thead th:first-child{
        border-top-left-radius:10px;
        border-bottom-left-radius:10px;
    }
    .pos-items-table thead th:last-child{
        border-top-right-radius:10px;
        border-bottom-right-radius:10px;
    }
    .pos-items-table tbody td{
        border-color:var(--pos-border);
        padding:.75rem .9rem;
        font-size:.88rem;
    }

    .pos-summary-box{
        background:#fafbfb;
        border:1px solid var(--pos-border);
        border-radius:14px;
        padding:1.1rem 1.25rem;
    }
    .pos-payment-badge{
        background:var(--pos-dark);
        color:#fff;
        font-weight:700;
        font-size:.72rem;
        text-transform:uppercase;
        letter-spacing:.04em;
        padding:.35rem .8rem;
        border-radius:999px;
    }
    .pos-total-value{
        font-size:1.5rem;
        font-weight:700;
        color:var(--pos-green-text);
    }

    .pos-receipt-footer{
        background:#fff;
        border-top:1px dashed var(--pos-border);
        padding:1.5rem;
        text-align:center;
        color:var(--pos-gray);
        font-size:.85rem;
    }

    @media print{
        .d-print-none{ display:none !important; }
        .pos-receipt-card{ box-shadow:none; border-radius:0; }
    }
</style>

@endsection     