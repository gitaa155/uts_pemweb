<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UTS Pem Web</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand bg-body-tertiary mb-4">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('mahasiswa.index') }}">UTS Pem Web</a>
        <ul class="navbar-nav me-auto">
            <li class="nav-item"><a class="nav-link active" href="{{ route('mahasiswa.index') }}">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Features</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Zagita Suci Rahmadani</a></li>
            <li class="nav-item"><a class="nav-link disabled" href="#">24010110185</a></li>
        </ul>
    </div>
</nav>

<main class="container">
    @if (session('sukses'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('sukses') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @yield('isi')
</main>

<footer class="container py-5 mt-5">
    <ul class="nav justify-content-center border-bottom pb-3 mb-3">
        <li class="nav-item"><a href="{{ route('mahasiswa.index') }}" class="nav-link px-2 text-body-secondary">Home</a></li>
        <li class="nav-item"><a href="#" class="nav-link px-2 text-body-secondary">Features</a></li>
        <li class="nav-item"><a href="#" class="nav-link px-2 text-body-secondary">Pricing</a></li>
        <li class="nav-item"><a href="#" class="nav-link px-2 text-body-secondary">FAQs</a></li>
        <li class="nav-item"><a href="#" class="nav-link px-2 text-body-secondary">About</a></li>
    </ul>
    <p class="text-center text-body-secondary">&copy; 2025 Dibuat Sejujurnya Oleh Team Zagita Suci Rahmadani dan Lalu Muhammad Arya Nanda Tanpa Mencotek dari Tim Lain</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
