@extends('layouts.app')

@section('title', 'Produk')

@section('content')

    @include('layouts.navbar')

    <div class="dash-wrapper">

        <div class="dash-header d-flex flex-wrap justify-content-between align-items-end gap-2">
            <div>
                <h1 class="dash-title">Produk</h1>
                <p class="dash-subtitle">Kelola daftar produk dan stok toko Anda.</p>
            </div>

            @can('create', App\Models\Produk::class)
                <a href="{{ route('produk.create') }}" class="btn btn-brand">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Tambah Produk
                </a>
            @endcan
        </div>

        <form action="{{ route('produk.index') }}" method="GET" class="search-bar mb-3">
            <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                class="search-input"
                placeholder="Cari nama produk..."
            >
            <button class="btn btn-brand-outline" type="submit">Cari</button>
        </form>

        <div class="panel">
            <div class="table-responsive">
                <table class="table dash-table mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Foto</th>
                            <th>Nama</th>
                            <th class="text-end">Harga Beli</th>
                            <th class="text-end">Harga Jual</th>
                            <th class="text-end">Stok</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($products as $product)
                            <tr>
                                <td>{{ $products->firstItem() + $loop->index }}</td>
                                <td>
                                    <img src="{{ asset('storage/'.$product->foto) }}"
                                         width="48"
                                         height="48"
                                         class="product-thumb"
                                         alt="{{ $product->nama }}">
                                </td>
                                <td class="fw-semibold">{{ $product->nama }}</td>
                                <td class="text-end">Rp {{ number_format($product->harga_beli) }}</td>
                                <td class="text-end">Rp {{ number_format($product->harga_jual) }}</td>
                                <td class="text-end">
                                    @if ($product->stok == 0)
                                        <span class="pill pill-danger">{{ $product->stok }}</span>
                                    @elseif ($product->stok <= 10)
                                        <span class="pill pill-warn">{{ $product->stok }}</span>
                                    @else
                                        <span class="pill pill-ok">{{ $product->stok }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-2 justify-content-end">
                                        @can('update', $product)
                                            <a href="{{ route('produk.edit', $product) }}" class="btn-icon btn-icon-edit" title="Edit">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                                Edit
                                            </a>
                                        @endcan

                                        @can('delete', $product)
                                            <form action="{{ route('produk.destroy', $product) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-icon btn-icon-delete" title="Hapus"
                                                    onclick="return confirm('Apakah anda yakin akan menghapus produk ini?')">
                                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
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

            <div class="panel-footer">
                {{ $products->links() }}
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
            margin-bottom: 1.5rem;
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

        .btn-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: var(--brand-ink);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 0.55rem 1.1rem;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            transition: background 0.15s ease;
        }
        .btn-brand:hover {
            background: var(--brand-accent);
            color: #fff;
        }
        .btn-brand-outline {
            border: 1.5px solid var(--border-soft);
            background: #fff;
            color: var(--brand-ink);
            border-radius: 0 10px 10px 0;
            padding: 0 1.1rem;
            font-weight: 600;
            font-size: 0.9rem;
        }
        .btn-brand-outline:hover {
            border-color: var(--brand-accent);
            color: var(--brand-accent);
        }

        .search-bar {
            display: flex;
            align-items: center;
            max-width: 480px;
            background: #fff;
            border: 1.5px solid var(--border-soft);
            border-radius: 10px;
            overflow: hidden;
        }
        .search-icon {
            color: #8a92a3;
            margin-left: 0.85rem;
            flex-shrink: 0;
        }
        .search-input {
            border: none;
            outline: none;
            padding: 0.55rem 0.75rem;
            flex: 1;
            font-size: 0.9rem;
        }
        .search-bar:focus-within {
            border-color: var(--brand-accent);
        }

        .panel {
            background: #fff;
            border: 1px solid var(--border-soft);
            border-radius: 12px;
            overflow: hidden;
        }
        .panel-footer {
            padding: 0.6rem 1.1rem 0.9rem;
        }

        .dash-table thead th {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #8a92a3;
            border-bottom: 1px solid var(--border-soft);
            font-weight: 600;
            padding: 0.7rem 1.1rem;
            white-space: nowrap;
        }
        .dash-table tbody td {
            padding: 0.6rem 1.1rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f2f5;
        }
        .dash-table tbody tr:last-child td {
            border-bottom: none;
        }

        .product-thumb {
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid var(--border-soft);
        }

        .pill {
            display: inline-block;
            padding: 0.15rem 0.6rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .pill-ok {
            background: #e6f6ec;
            color: #1e7d3c;
        }
        .pill-warn {
            background: #fff3e0;
            color: #b25e00;
        }
        .pill-danger {
            background: #fde8e8;
            color: #c62828;
        }

        .btn-icon {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            border: 1.5px solid var(--border-soft);
            background: #fff;
            border-radius: 8px;
            padding: 0.3rem 0.65rem;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .btn-icon-edit {
            color: #b25e00;
        }
        .btn-icon-edit:hover {
            background: #fff3e0;
            border-color: #ffb066;
        }
        .btn-icon-delete {
            color: #c62828;
        }
        .btn-icon-delete:hover {
            background: #fde8e8;
            border-color: #f19999;
        }
    </style>

@endsection