@extends('layouts.app')

@section('content')
<div class="card-modern">

    <h1 class="mb-3 text-center">About Us</h1>
    <!-- Team Section -->
    <h3 class="mt-5 mb-3 text-center">Meet The Developers</h3>

    <div class="row justify-content-center">
        <!-- Developer 1 -->
        <div class="col-md-4 mb-4">
            <div class="p-3 border rounded shadow-sm bg-dark text-white text-center">
                <img src="{{ asset('build/assets/profil.jpg') }}"
                     class="rounded-circle mb-3 img-fluid shadow" 
                      style="width: 140px; height: 140px; object-fit: cover;">
                <h4 class="fw-bold">Irfan Pramono Aryosetyo</h4>
                <p class="mb-1">Fullstack Developer</p>
                <p class="small">Mahasiswa Teknik Informatika <br>pengembang antarmuka dan logika backend.</p>
            </div>
        </div>

    <!-- Description -->
    <p class="mt-4 text-center">
        Kami berkomitmen untuk membangun website dengan tampilan modern, minimalis, dan fungsional.  
        Semua halaman menggunakan layout yang sama dengan navigasi responsif.
    </p>

</div>
@endsection
