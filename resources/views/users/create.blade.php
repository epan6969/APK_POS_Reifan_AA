@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
<h4>Tambah User</h4>

<{{ route('admin.users.store') }} method="POST">
    @csrf
@include('users._form') </form>
@endsection