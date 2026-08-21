<div class="card border-0 shadow-sm rounded-4 card-tema">
    <div class="card-body p-4">

        <h5 class="fw-bold mb-1">{{ isset($user) ? 'Edit User' : 'Tambah User' }}</h5>
        <p class="text-muted small mb-4">Kelola akun dan hak akses pengguna.</p>

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama</label>
            <input type="text" name="name"
                class="form-control form-control-lg rounded-3 @error('name') is-invalid @enderror"
                value="{{ old('name', $user->name ?? '') }}"
                placeholder="Masukkan nama lengkap">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Email</label>
            <input type="email" name="email"
                class="form-control form-control-lg rounded-3 @error('email') is-invalid @enderror"
                value="{{ old('email', $user->email ?? '') }}"
                placeholder="nama@email.com">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">
                Password
                @if (isset($user))
                    <span class="text-muted fw-normal small">(kosongkan jika tidak diubah)</span>
                @endif
            </label>
            <input type="password" name="password"
                class="form-control form-control-lg rounded-3 @error('password') is-invalid @enderror"
                placeholder="••••••••">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Role</label>
            <select name="role_id" class="form-select form-select-lg rounded-3 @error('role_id') is-invalid @enderror">
                <option value="">-- Pilih Role --</option>
                @foreach ($roles as $role)
                    <option value="{{ $role->id }}" @selected(old('role_id', $user->role_id ?? '') == $role->id)>
                        {{ ucfirst($role->nama) }}
                    </option>
                @endforeach
            </select>
            @error('role_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <hr class="my-4">

        <div class="d-flex gap-2">
            <button class="btn btn-simpan rounded-pill px-4 py-2 fw-semibold" type="submit">
                Simpan
            </button>
            <a href="{{ route('admin.users') }}" class="btn btn-kembali rounded-pill px-4 py-2 fw-semibold">
                Kembali
            </a>
        </div>

    </div>
</div>

<style>
    :root {
        --hijau-tua: #000000;
        --hijau-terang: #020202;
        --hijau-muda: #e8f5ec;
    }

    .card-tema {
        background: #ffffff;
        border-top: 4px solid var(--hijau-tua) !important;
    }

    .card-tema h5 {
        color: var(--hijau-tua);
    }

    .card-tema label.form-label {
        color: #1a1a1a;
    }

    .card-tema label.form-label::before {
        content: "● ";
        color: var(--hijau-terang);
        font-size: 0.6rem;
    }

    .card-tema .form-control,
    .card-tema .form-select {
        border: 1.5px solid #dcdcdc;
        background-color: #fafafa;
    }

    .card-tema .form-control:focus,
    .card-tema .form-select:focus {
        border-color: var(--hijau-tua);
        background-color: #fff;
        box-shadow: 0 0 0 0.2rem rgba(30, 86, 49, 0.15);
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
        border: 1.5px solid var(--hijau-tua);
        color: var(--hijau-tua);
        background-color: #fff;
    }

    .btn-kembali:hover {
        background-color: var(--hijau-muda);
        color: var(--hijau-tua);
    }

    .card-tema .invalid-feedback {
        color: #d9364f;
        font-weight: 500;
    }

    .card-tema .is-invalid {
        border-color: #d9364f !important;
    }
</style>