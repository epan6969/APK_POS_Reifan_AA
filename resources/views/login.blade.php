@extends('layouts.app')
@section('title', 'Login')
@section('content')

<div class="d-flex justify-content-center align-items-center min-vh-100 bg-light">
    <div class="card shadow-lg border-0 rounded-4 overflow-hidden" style="width: 100%; max-width: 420px;">
        
        {{-- Header hitam --}}
        <div class="text-center pt-5 pb-4 px-4 bg-dark">
            <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle bg-white bg-opacity-10 border border-white border-opacity-25" style="width: 64px; height: 64px;">
                <i class="bi bi-shop text-white fs-3"></i>
            </div>
            <h4 class="fw-bold text-white mb-1">Login POS</h4>
            <p class="text-white-50 small mb-0">Silakan masuk ke akun Anda</p>
        </div>

        <div class="card-body p-4 p-sm-5 pt-4">
            <form action="{{ route('auth') }}" method="POST">
                @csrf

                {{-- Input Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label text-secondary fw-semibold small">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 rounded-start-3">
                            <i class="bi bi-envelope text-dark"></i>
                        </span>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control border-start-0 ps-0 rounded-end-3 @error('email') is-invalid @enderror"
                            placeholder="nama@email.com"
                            value="{{ old('email') }}"
                            required
                            autofocus
                        >
                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                {{-- Input Password --}}
                <div class="mb-4">
                    <label for="password" class="form-label text-secondary fw-semibold small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 rounded-start-3">
                            <i class="bi bi-lock text-dark"></i>
                        </span>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control border-start-0 border-end-0 ps-0 @error('password') is-invalid @enderror"
                            placeholder=""
                            required
                        >
                        <button class="input-group-text bg-white border-start-0 rounded-end-3" type="button" id="togglePassword" style="cursor: pointer;">
                            <i class="bi bi-eye text-dark" id="toggleIcon"></i>
                        </button>
                        @error('password')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                {{-- Tombol Submit --}}
                <button type="submit" class="btn btn-dark w-100 py-2 fw-semibold rounded-3 shadow-sm">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                </button>
            </form>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
    .btn-dark {
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .btn-dark:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.25) !important;
    }
    .form-control:focus {
        border-color: #212529;
        box-shadow: none;
    }
    .input-group:focus-within .input-group-text {
        border-color: #212529;
    }
</style>

<script>
    document.getElementById('togglePassword').addEventListener('click', function () {
        const password = document.getElementById('password');
        const icon = document.getElementById('toggleIcon');
        const isPassword = password.type === 'password';
        password.type = isPassword ? 'text' : 'password';
        icon.classList.toggle('bi-eye');
        icon.classList.toggle('bi-eye-slash');
    });
</script>

@endsection