@extends('layouts.app')

@section('content')

<!-- HERO SECTION -->
<div class="card-modern text-center py-5 mb-4">
    <h1 class="fw-bold display-4">Welcome to Monochrome Web</h1>
    <p class="lead mt-3">
        Website modern minimalis bertema hitam–putih yang clean, elegan, dan responsif.
    </p>
    <a href="{{ route('about') }}" class="btn btn-mono mt-4 px-4 py-2">
        Learn More →
    </a>
</div>

<!-- FEATURE SECTION -->
<h2 class="mb-4">Why Choose Monochrome?</h2>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card-modern text-center p-4">
            <h4 class="fw-bold mb-2">Minimalist</h4>
            <p>Desain simpel namun modern, fokus pada kenyamanan pengguna.</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-modern text-center p-4">
            <h4 class="fw-bold mb-2">Fast & Clean</h4>
            <p>Tampilan cepat, bersih, dan ringan ketika diakses di berbagai device.</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-modern text-center p-4">
            <h4 class="fw-bold mb-2">Modern UI/UX</h4>
            <p>Gaya UI/UX tahun 2024–2025 dengan estetika black & white premium.</p>
        </div>
    </div>
</div>

<!-- TEXT WITH IMAGE SECTION -->
<div class="row mt-5 align-items-center">
    <div class="col-md-6">
        <h2 class="fw-bold">Modern Design for Modern Web</h2>
        <p class="mt-3">
            Monochrome theme memberikan tampilan lebih elegan, profesional, dan fokus
            pada elemen penting tanpa distraksi warna. Cocok untuk website portfolio,
            company profile, atau sistem akademik modern.
        </p>

        <a href="{{ route('contact') }}" class="btn btn-mono mt-3">
            Contact Us
        </a>
    </div>

    <div class="col-md-6 text-center">
        <img src="{{ asset('build/assets/profile.webp') }}"
             class="img-fluid rounded shadow">
    </div>
</div>

@endsection
