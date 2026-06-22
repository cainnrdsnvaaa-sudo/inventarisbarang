<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SembakoKu - Inventaris Toko</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f4f8f4;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background-color: #198754 !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .navbar-brand {
            font-weight: bold;
            color: white !important;
        }

        .nav-link {
            color: white !important;
            font-weight: 500;
        }

        .nav-link:hover {
            color: #fff3cd !important;
        }

        .hero-card {
            background: linear-gradient(135deg, #198754, #37b56a);
            color: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 8px 18px rgba(0,0,0,0.08);
        }

        .card-custom {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
        }

        .page-title {
            font-weight: bold;
            color: #1f2937;
        }

        .btn-primary,
        .btn-success {
            background-color: #198754;
            border-color: #198754;
        }

        .btn-primary:hover,
        .btn-success:hover {
            background-color: #146c43;
            border-color: #146c43;
        }

        .table thead {
            background-color: #d1e7dd;
        }

        .back-home-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            margin-bottom: 20px;
            background-color: white;
            color: #198754;
            border: 2px solid #198754;
            border-radius: 50%;
            text-decoration: none;
            font-size: 24px;
            font-weight: bold;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        }

        .back-home-btn:hover {
            background-color: #198754;
            color: white;
        }

        .footer {
            margin-top: 60px;
            padding: 20px;
            text-align: center;
            color: #6b7280;
            font-size: 14px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            SembakoKu
        </a>

        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="{{ route('dashboard') }}">Beranda</a>
            <a class="nav-link" href="{{ route('barang.index') }}">Data Barang</a>
            <a class="nav-link" href="{{ route('barang.create') }}">Tambah Barang</a>
        </div>
    </div>
</nav>

<main class="container mt-4">

    @if (!request()->routeIs('dashboard'))
        <a href="{{ route('dashboard') }}" class="back-home-btn" title="Kembali ke Beranda">
            ←
        </a>
    @endif

    @yield('content')
</main>

<div class="footer">
    <p>SembakoKu - Sistem Inventaris Toko Sembako</p>
    <p>Tugas Besar Cloud Computing</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>