@extends('layouts.app')

@section('title', 'Jenis')

@section('content')

    @include('layouts.navbar')
    

    <div class="container mt-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Data Jenis Produk</h2>
 
        </div>

        

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama Jenis</th>
                    <th style="width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($jenis as $item)
                    <tr>
                        <td>{{ $loop->iteration + ($jenis->currentPage() - 1) * $jenis->perPage() }}</td>
                        <td>{{ $item->nama_jenis }}</td>
                        <td>
                           <a href="{{ route('jenis.edit', $item->id) }}" class="btn btn-sm btn-warning d-inline-flex align-items-center justify-content-center">
                                Edit
                            </a>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">Belum ada data jenis.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $jenis->links() }}

    </div>

@endsection