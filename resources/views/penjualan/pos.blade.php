@extends('layouts.app')

@section('title', 'POS')

@section('content')
 @include('layouts.navbar')


@if (session('errors'))
    <div class="alert pos-alert py-2 px-3 mb-3">
        {{ session('errors') }}
    </div>
@endif

<div class="pos-heading">
    <h4>{{ $mode == 'edit' ? 'Edit Penjualan' : 'Tambah Penjualan' }}</h4>
    <p>Pilih produk lalu kelola keranjang sebelum checkout.</p>
</div>

<div class="row g-3">

    {{-- ================== PRODUK ================== --}}
    <div class="col-md-6">
        <div class="card pos-card">
            <div class="card-body" style="max-height:70vh; overflow:auto">

                <div class="pos-search-wrap">
                    <form method="GET" action="{{ route('penjualan.create') }}">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        <input type="text" name="search" value="{{ request('search') }}" class="pos-search-input"
                            placeholder="Cari produk..." onkeyup="this.form.submit()">
                    </form>
                </div>

                @forelse ($products as $product)
                    <form method="POST" action="{{ route('itempenjualan.store') }}" class="pos-product-row row g-2 align-items-center mx-0">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <div class="col-7">
                            <button type="button"
                                class="pos-product-btn {{ $sale->status === 'COMPLETED' ? 'disabled' : '' }}">
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ asset('storage/' . $product->foto) }}" alt="Gambar"
                                        class="pos-product-img">
                                    <div>
                                        <div class="pos-product-name">{{ $product->nama }}</div>
                                        <div class="pos-product-price">Rp {{ number_format($product->harga_jual) }}</div>
                                    </div>
                                </div>
                            </button>
                        </div>

                        <div class="col-3">
                            <input type="number" name="quantity" value="1" min="1" class="form-control pos-qty-input">
                        </div>

                        <div class="col-2">
                            <button type="submit"
                                class="btn-pos-add {{ $sale->status === 'COMPLETED' ? 'disabled' : '' }}">+</button>
                        </div>
                    </form>
                @empty
                    <p class="pos-empty-cart text-center mb-0">Produk tidak ditemukan</p>
                @endforelse

            </div>
        </div>
    </div>

    {{-- ================== KERANJANG ================== --}}
    <div class="col-md-6">
        <div class="card pos-card">
            <div class="table-responsive">
                <table class="table pos-table mb-0">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sale->itemPenjualan as $item)
                            <tr>
                                <td>{{ $item->produk->nama }}</td>
                                <td>Rp {{ number_format($item->produk->harga_jual) }}</td>

                                <td>
                                    <form method="POST" action="{{ route('itempenjualan.update', $item->id) }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="number" name="quantity" value="{{ $item->kuantitas }}"
                                            class="form-control form-control-sm pos-cart-qty"
                                            onchange="this.form.submit()">
                                    </form>
                                </td>

                                <td>Rp {{ number_format($item->subtotal) }}</td>
                                <td>
                                    @can('delete', $item)
                                        <form method="POST" action="{{ route('itempenjualan.destroy', $item->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn-pos-hapus">Hapus</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center pos-empty-cart">Keranjang kosong</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pos-footer">
                <div class="pos-total-label">Total Pembayaran</div>
                <div class="pos-total-value">Rp {{ number_format($sale->total_pembayaran) }}</div>

                <form method="POST" action="{{ route('penjualan.update', $sale->id) }}"
                    onsubmit="return validasiCheckout()" class="mb-2">
                    @csrf
                    @method('PUT')

                    <select name="payment_method" id="payment_method" class="form-select pos-select mb-2"
                        onchange="toggleMetodePembayaran()" required>
                        <option value="">Pilih Pembayaran</option>
                        <option value="CASH">Cash</option>
                        <option value="QRIS">QRIS</option>
                    </select>

                    {{-- ===== Bagian CASH ===== --}}
                    <div id="cash-section">
                        <input type="number" name="jumlah_dibayar" id="jumlah_dibayar"
                            class="form-control pos-select mb-2"
                            placeholder="Uang diterima dari pelanggan"
                            min="{{ $sale->total_pembayaran }}"
                            oninput="hitungKembalian()">
                    </div>

                    {{-- ===== Bagian QRIS ===== --}}
                    <div id="qris-section" class="text-center mb-2" style="display:none;">
                        <img src="{{ asset('storage/products/tako.png') }}" alt="QR Code Pembayaran"
                            class="img-fluid" style="max-width:200px;">
                        <p class="text-muted small mt-2 mb-0">Scan QR di atas untuk membayar</p>
                    </div>

                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Kembalian:</span>
                        <span id="kembalian-tampil" class="fw-bold">Rp 0</span>
                    </div>

                    <button class="btn-pos-checkout {{ $sale->status === 'COMPLETED' ? 'disabled' : '' }}">
                        Checkout
                    </button>
                </form>

                @can('delete', $sale)
                    <form action="{{ route('penjualan.destroy', $sale->id) }}" method="POST"
                        onsubmit="return confirm('Yakin ingin membatalkan transaksi?')">
                        @csrf
                        @method('DELETE')

                        <button
                            class="btn-pos-cancel {{ $sale->status === 'COMPLETED' ? 'disabled' : '' }}">
                            Batalkan Transaksi
                        </button>
                    </form>
                @endcan

                <script>
                    const totalBelanja = {{ $sale->total_pembayaran }};

                    function toggleMetodePembayaran() {
                        const metode = document.getElementById('payment_method').value;
                        const cashSection = document.getElementById('cash-section');
                        const qrisSection = document.getElementById('qris-section');
                        const inputDibayar = document.getElementById('jumlah_dibayar');

                        if (metode === 'QRIS') {
                            // Uang otomatis dianggap pas, tidak perlu input manual
                            cashSection.style.display = 'none';
                            qrisSection.style.display = 'block';
                            inputDibayar.value = totalBelanja;
                            inputDibayar.removeAttribute('required');
                        } else {
                            cashSection.style.display = 'block';
                            qrisSection.style.display = 'none';
                            inputDibayar.value = '';
                            inputDibayar.setAttribute('required', 'required');
                        }
                        hitungKembalian();
                    }

                    function hitungKembalian() {
                        const dibayar = parseFloat(document.getElementById('jumlah_dibayar').value) || 0;
                        const kembalian = dibayar - totalBelanja;
                        const tampil = document.getElementById('kembalian-tampil');

                        if (kembalian < 0) {
                            tampil.innerText = '-Rp ' + Math.abs(kembalian).toLocaleString('id-ID');
                            tampil.classList.add('text-danger');
                        } else {
                            tampil.innerText = 'Rp ' + kembalian.toLocaleString('id-ID');
                            tampil.classList.remove('text-danger');
                        }
                    }

                    function validasiCheckout() {
                        const metode = document.getElementById('payment_method').value;
                        const dibayar = parseFloat(document.getElementById('jumlah_dibayar').value) || 0;

                        if (metode === '') {
                            alert('Pilih metode pembayaran terlebih dahulu!');
                            return false;
                        }

                        if (metode === 'CASH' && dibayar < totalBelanja) {
                            alert('Uang yang dibayarkan kurang dari total belanja!');
                            return false;
                        }

                        return confirm('Yakin ingin checkout ?');
                    }
                </script>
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
        --pos-gray:#6b7280;
        --pos-border:#eef1f0;
    }

    .pos-heading h4{
        font-weight:700;
        color:#111827;
        margin-bottom:2px;
    }
    .pos-heading p{
        color:var(--pos-gray);
        font-size:.9rem;
        margin-bottom:1.5rem;
    }

    .pos-card{
        border:none;
        border-radius:16px;
        box-shadow:0 2px 10px rgba(0,0,0,.05);
        overflow:hidden;
    }
    .pos-card .card-body{
        padding:1.25rem;
    }

    .pos-search-wrap{
        position:relative;
        margin-bottom:1rem;
    }
    .pos-search-wrap i,
    .pos-search-wrap svg{
        position:absolute;
        left:14px;
        top:50%;
        transform:translateY(-50%);
        color:var(--pos-gray);
        pointer-events:none;
    }
    .pos-search-input{
        width:100%;
        border:1px solid var(--pos-border);
        background:#fafbfb;
        border-radius:999px;
        padding:.6rem 1rem .6rem 2.4rem;
        font-size:.9rem;
        outline:none;
        transition:border-color .15s;
    }
    .pos-search-input:focus{
        border-color:var(--pos-green);
        background:#fff;
    }

    .pos-alert{
        border:none;
        border-radius:12px;
        background:#fdecef;
        color:var(--pos-red);
        font-size:.9rem;
    }

    /* product row */
    .pos-product-row{
        border:1px solid var(--pos-border);
        border-radius:14px;
        padding:.6rem;
        margin-bottom:.75rem;
        transition:box-shadow .15s, border-color .15s;
    }
    .pos-product-row:hover{
        border-color:var(--pos-green);
        box-shadow:0 2px 8px rgba(31,138,95,.12);
    }
    .pos-product-btn{
        border:none;
        background:transparent;
        text-align:left;
        width:100%;
        padding:.35rem;
    }
    .pos-product-img{
        width:48px;
        height:48px;
        object-fit:cover;
        border-radius:50%;
        border:1px solid var(--pos-border);
        flex-shrink:0;
    }
    .pos-product-name{
        font-weight:600;
        color:#111827;
        font-size:.92rem;
        margin-bottom:2px;
    }
    .pos-product-price{
        color:var(--pos-green-text);
        font-weight:600;
        font-size:.82rem;
    }

    .pos-qty-input{
        border:1px solid var(--pos-border);
        border-radius:10px;
        text-align:center;
        font-size:.9rem;
    }
    .pos-qty-input:focus{
        border-color:var(--pos-green);
        outline:none;
        box-shadow:none;
    }

    .btn-pos-add{
        border:none;
        background:var(--pos-dark);
        color:#fff;
        border-radius:10px;
        width:100%;
        height:100%;
        font-weight:600;
        transition:background .15s;
    }
    .btn-pos-add:hover{
        background:#0f1a16;
        color:#fff;
    }
    .btn-pos-add:disabled,
    .btn-pos-add.disabled{
        background:#c7ccca;
        color:#fff;
    }

    /* cart table */
    .pos-table{
        margin-bottom:0;
    }
    .pos-table thead th{
        background:var(--pos-dark);
        color:#fff;
        border:none;
        font-weight:600;
        font-size:.82rem;
        text-transform:uppercase;
        letter-spacing:.03em;
        padding:.85rem .9rem;
    }
    .pos-table tbody td{
        border-color:var(--pos-border);
        vertical-align:middle;
        padding:.75rem .9rem;
        font-size:.9rem;
    }
    .pos-table tbody tr:last-child td{
        border-bottom:none;
    }

    .pos-cart-qty{
        border:1px solid var(--pos-border);
        border-radius:8px;
        width:70px;
        text-align:center;
    }

    .btn-pos-hapus{
        background:var(--pos-red);
        border:none;
        color:#fff;
        border-radius:999px;
        padding:.3rem .9rem;
        font-size:.8rem;
        font-weight:600;
    }
    .btn-pos-hapus:hover{
        background:#d8324f;
        color:#fff;
    }

    .pos-footer{
        background:#fafbfb;
        border-top:1px solid var(--pos-border);
        padding:1.1rem 1.25rem;
    }
    .pos-total-label{
        color:var(--pos-gray);
        font-size:.8rem;
        text-transform:uppercase;
        letter-spacing:.04em;
        margin-bottom:2px;
    }
    .pos-total-value{
        font-size:1.4rem;
        font-weight:700;
        color:#111827;
        margin-bottom:.9rem;
    }

    .pos-select{
        border:1px solid var(--pos-border);
        border-radius:10px;
        padding:.55rem .8rem;
        font-size:.9rem;
    }
    .pos-select:focus{
        border-color:var(--pos-green);
        box-shadow:none;
        outline:none;
    }

    .btn-pos-checkout{
        background:var(--pos-green);
        border:none;
        color:#fff;
        border-radius:999px;
        padding:.65rem 1rem;
        font-weight:600;
        width:100%;
        transition:background .15s;
    }
    .btn-pos-checkout:hover{
        background:#177249;
        color:#fff;
    }
    .btn-pos-checkout.disabled,
    .btn-pos-checkout:disabled{
        background:#c7ccca;
    }

    .btn-pos-cancel{
        background:#fff;
        border:1px solid var(--pos-red);
        color:var(--pos-red);
        border-radius:999px;
        padding:.6rem 1rem;
        font-weight:600;
        width:100%;
        transition:background .15s, color .15s;
    }
    .btn-pos-cancel:hover{
        background:var(--pos-red);
        color:#fff;
    }
    .btn-pos-cancel.disabled,
    .btn-pos-cancel:disabled{
        border-color:#d5d8d7;
        color:#9aa1a0;
    }

    .pos-empty-cart{
        color:var(--pos-gray);
        font-size:.9rem;
        padding:2rem 0;
    }
</style>


@endsection