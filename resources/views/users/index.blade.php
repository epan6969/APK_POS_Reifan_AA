@extends('layouts.app')

@section('title', 'User')

@section('content')

    @include('layouts.navbar')

    <div class="container-fluid mt-4">

        {{-- Header: Judul + Subtitle + Tombol Tambah --}}
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h1 class="fw-bold mb-1">User</h1>
                <p class="text-muted mb-0">Kelola daftar user dan akses toko Anda.</p>
            </div>
            <a href="{{ route('admin.users.create') }}"
                class="btn btn-dark rounded-pill px-4 py-2 fw-semibold">
                <i class="bi bi-plus-lg"></i> Tambah User
            </a>
        </div>

        {{-- Search --}}
        <form action="{{ route('admin.users') }}" method="GET" class="mb-4">
            <div class="input-group rounded-3 border" style="max-width: 400px; overflow: hidden;">
                <span class="input-group-text bg-white border-0">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    class="form-control border-0 shadow-none"
                    placeholder="Cari username atau email..."
                >
                <button class="btn btn-light border-0 fw-semibold" type="submit">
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
                            <th scope="col">Nama</th>
                            <th scope="col">Email</th>
                            <th scope="col">Role</th>
                            <th scope="col" class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td class="ps-3">{{ $users->firstItem() + $loop->index }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->role->nama ?? '-' }}</td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                        class="btn btn-warning btn-sm text-black fw-semibold">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Yakin hapus user ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm fw-semibold">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    Tidak ada data user.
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
                @if($users->total() > 0)
                    Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} results
                @endif
            </div>
            {{ $users->links() }}
        </div>

    </div>

@endsection