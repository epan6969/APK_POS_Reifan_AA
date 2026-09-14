<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">

        <h5 class="fw-bold mb-1">{{ isset($produk) ? 'Edit Produk' : 'Tambah Produk' }}</h5>
        <p class="text-muted small mb-4">Lengkapi detail produk di bawah ini.</p>

        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Gambar</label>
                <input type="file" name="foto" onchange="previewImage(this)"
                    class="form-control rounded-3 @error('foto') is-invalid @enderror">
                @error('foto')
                    <div class="invalid-feedback d-block">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Preview</label>
                <div class="border rounded-3 p-2 d-flex align-items-center justify-content-center bg-light" style="height: 90px;">
                    @if (!empty($produk->foto))
                        <img id="preview" class="img-fluid rounded-3"
                            src="{{ asset('storage/' . $produk->foto) }}"
                            style="max-height: 80px;">
                    @else
                        <img id="preview" class="img-fluid rounded-3" style="display:none; max-height: 80px;">
                        <span id="preview-placeholder" class="text-muted small">Belum ada foto</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Produk</label>
            <input type="text" name="name"
                class="form-control form-control-lg rounded-3 @error('name') is-invalid @enderror"
                value="{{ old('name', $produk->nama ?? '') }}"
                placeholder="Masukkan nama produk">
            @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Jenis</label>
            <select name="jenis_id"
                class="form-select form-select-lg rounded-3 @error('jenis_id') is-invalid @enderror">
                <option value="">Pilih Jenis</option>
                @foreach ($jenis as $j)
                    <option value="{{ $j->id }}"
                        {{ old('jenis_id', $produk->jenis_id ?? '') == $j->id ? 'selected' : '' }}>
                        {{ $j->nama_jenis }}
                    </option>
                @endforeach
            </select>
            @error('jenis_id')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Harga Modal</label>
                <div class="input-group">
                    <span class="input-group-text rounded-start-3">Rp</span>
                    <input type="number" name="purchase_price"
                        class="form-control rounded-end-3 @error('purchase_price') is-invalid @enderror"
                        value="{{ old('purchase_price', $produk->harga_beli ?? '') }}">
                </div>
                @error('purchase_price')
                    <div class="invalid-feedback d-block">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">Harga Jual</label>
                <div class="input-group">
                    <span class="input-group-text rounded-start-3">Rp</span>
                    <input type="number" name="selling_price"
                        class="form-control rounded-end-3 @error('selling_price') is-invalid @enderror"
                        value="{{ old('selling_price', $produk->harga_jual ?? '') }}">
                </div>
                @error('selling_price')
                    <div class="invalid-feedback d-block">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">Stok</label>
                <input type="number" name="stock"
                    class="form-control rounded-3 @error('stock') is-invalid @enderror"
                    value="{{ old('stock', $produk->stok ?? '') }}">
                @error('stock')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>

        <hr class="my-4">

        <div class="d-flex gap-2">
            <button class="btn btn-dark rounded-pill px-4 py-2 fw-semibold" type="submit">
                Simpan
            </button>
            <a href="{{ route('produk.index') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold">
                Kembali
            </a>
        </div>

    </div>
</div>

<script>
    function previewImage(input) {
        const preview = document.getElementById('preview');
        const placeholder = document.getElementById('preview-placeholder');
        const file = input.files[0];

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
            if (placeholder) placeholder.style.display = 'none';
        }
    }
</script>

<style>
    :root {
        --hijau-tua: #1e5631;
        --hijau-terang: #2e8b57;
        --hijau-muda: #e8f5ec;
    }

    .card-tema {
        background: #ffffff;
        border-top: 4px solid var(--hijau-tua) !important;
    }

    .card-tema h5 {
        color: var(--hijau-tua);
    }

    label.form-label {
        color: #1a1a1a;
    }

    label.form-label::before {
        content: "● ";
        color: var(--hijau-terang);
        font-size: 0.6rem;
    }

    .form-control,
    .form-select {
        border: 1.5px solid #dcdcdc;
        background-color: #fafafa;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--hijau-tua);
        background-color: #fff;
        box-shadow: 0 0 0 0.2rem rgba(30, 86, 49, 0.15);
    }

    .input-group-text {
        background-color: var(--hijau-muda);
        color: var(--hijau-tua);
        font-weight: 600;
        border: 1.5px solid #dcdcdc;
    }

    .preview-box {
        background: var(--hijau-muda);
        border: 1.5px dashed var(--hijau-terang) !important;
    }

    .btn-simpan {
        background-color: var(--hijau-tua);
        border-color: var(--hijau-tua);
        color: #fff;
    }

    .btn-simpan:hover {
        background-color: #163f24;
        border-color: #163f24;
        color: #fff;
    }

    .btn-kembali {
        border-color: var(--hijau-tua);
        color: var(--hijau-tua);
    }

    .btn-kembali:hover {
        background-color: var(--hijau-muda);
        color: var(--hijau-tua);
    }

    .invalid-feedback {
        color: #d9364f;
        font-weight: 500;
    }

    .is-invalid {
        border-color: #d9364f !important;
    }
</style>