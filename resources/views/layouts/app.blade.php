<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sistem Manajemen Mahasiswa</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #111;
            color: #fff;
            font-family: "Poppins", sans-serif;
        }

        /* Navbar Monochrome */
        .navbar {
            background-color: #000 !important;
            border-bottom: 1px solid #333;
        }
        .navbar-brand, .nav-link {
            color: #fff !important;
            font-weight: 500;
            letter-spacing: .5px;
        }
        .nav-link:hover {
            color: #aaa !important;
        }

        /* Card Modern */
        .card-modern {
            background: #1a1a1a;
            border: 1px solid #333;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 0 20px rgba(255,255,255,0.05);
            transition: 0.3s;
        }
        .card-modern:hover {
            transform: translateY(-5px);
            border-color: #555;
        }

        /* Button Monochrome */
        .btn-mono {
            background: #fff;
            color: #000;
            border-radius: 10px;
            font-weight: 600;
            padding: 10px 16px;
        }
        .btn-mono:hover {
            background: #ccc;
        }

        footer {
            border-top: 1px solid #333;
            text-align: center;
            padding: 20px;
            margin-top: 60px;
            color: #888;
        }
        html, body {
    height: 100%;
}

body {
    display: flex;
    flex-direction: column;
}

footer {
    margin-top: auto;
}

    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="{{ route('home') }}">LIVIMA</a>
    <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contact</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('mahasiswa.index') }}">Mahasiswa</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-5">
    @yield('content')
</div>

<footer>
    © {{ date('Y') }} Irfan Pramono Aryosetyo G.211.23.0060
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
