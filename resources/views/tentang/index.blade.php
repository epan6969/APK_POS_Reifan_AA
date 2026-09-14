@extends('layouts.app')

@section('title', 'Tentang Toko')

@section('content')
    @include('layouts.navbar')

    <main class="py-4">
        <h1>Tentang Toko</h1>
        <p>Selamat datang di aplikasi kasir restoran makanan.</p>
        <h4>INI MENU YANG KAMI SAJIKAN</h4>
        <br>
    <div class="menu-card">
        <img src="{{ asset('storage/products/HZUNsGubkyZ4JKsm46Mh5UZfuWIVEPJT2sxZZtsD.jpg') }}" alt="Menu 1">
        <p>Mie Ayam</p>
    </div>
    <div class="menu-card">
        <img src="{{ asset('storage/products/l0YMTFqltpBKPbZa5B783SJHDjSdmASOXVPkpIyb.jpg') }}" alt="Menu 1">
        <p>Bakso</p>
    </div>
    <div class="menu-card">
        <img src="{{ asset('storage/products/liKlhUkBYffJjg6MPkRJRQNmiaMS8HEACiHpua6k.jpg') }}" alt="Menu 1">
        <p>Jus Mangga</p>
    </div>

        <section class="mt-4" aria-labelledby="lokasi-toko">
            <h2 id="lokasi-toko" class="h4">INI ALAMAT KAMI</h2>
            <a
                class="btn btn-outline-primary mt-3"
                href="https://www.google.com/maps/@-7.3332415,108.2410248,3a,90y,172.59h,84.14t/data=!3m7!1e1!3m5!1sV_UGZ3EJUn1oh10bzO-eCg!2e0!6shttps:%2F%2Fstreetviewpixels-pa.googleapis.com%2Fv1%2Fthumbnail%3Fcb_client%3Dmaps_sv.tactile%26w%3D900%26h%3D600%26pitch%3D5.857153072343053%26panoid%3DV_UGZ3EJUn1oh10bzO-eCg%26yaw%3D172.58917774659113!7i16384!8i8192?entry=ttu&g_ep=EgoyMDI2MDkwOS4wIKXMDSoASAFQAw%3D%3D"
                target="_blank"
                rel="noopener noreferrer">Buka di Google Maps</a>
        </section>
    </main> 
    
@endsection