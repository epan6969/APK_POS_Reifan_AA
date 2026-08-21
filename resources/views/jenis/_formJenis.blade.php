<div class="card border-0 shadow-sm rounded-4" style="max-width: 520px;">
    <div class="card-body p-4">

    

        <div class="mb-4">

            <input type="text" name="nama_jenis" id="nama_jenis"
                class="form-control form-control-lg rounded-3 @error('nama_jenis') is-invalid @enderror"
                
                placeholder="Contoh: Makanan, Minuman, dll" autofocus>

           
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-dark rounded-pill px-4 py-2 fw-semibold">
                Simpan
            </button>
            <a href="{{ route('produk.index') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold">
                Kembali
            </a>
        </div>

    </div>
</div>
<style>
    #nama_jenis:focus {
        border-color: #000000;
        box-shadow: 0 0 0 0.2rem rgba(0, 0, 0, 0.15);
    }
    .btn-dark:hover {
        background-color: #000000;
        border-color: #000000;
    }
</style>