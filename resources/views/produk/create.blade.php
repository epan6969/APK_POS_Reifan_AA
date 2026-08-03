@extends('layouts.app')

@section('title', 'create produk')

@section('content')
    <h4>Tambah Produk</h4>

<form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('produk._form')
</form>
@endsection