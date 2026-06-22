@extends('layouts.app')

@section('content')

<div class="hero-card mb-4">
    <h1 class="fw-bold">Selamat Datang di SembakoKu</h1>
    <p class="mb-0">
        Website untuk mengelola data inventaris toko sembako secara sederhana,
        rapi, dan mudah digunakan.
    </p>
</div>

<div class="card card-custom p-4 mb-4">
    <h5 class="fw-bold mb-3">Cari Barang</h5>

    <form action="{{ route('barang.index') }}" method="GET" class="row">
        <div class="col-md-10 mb-2">
            <input type="text"
                   name="keyword"
                   class="form-control"
                   placeholder="Masukkan kode barang atau nama barang...">
        </div>

        <div class="col-md-2 mb-2">
            <button type="submit" class="btn btn-success w-100">
                Cari
            </button>
        </div>
    </form>
</div>

<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card card-custom p-4">
            <h6 class="text-muted">Total Jenis Barang</h6>
            <h2 class="fw-bold">{{ $totalBarang }}</h2>
            <p class="text-muted mb-0">Barang terdaftar</p>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card card-custom p-4">
            <h6 class="text-muted">Total Stok</h6>
            <h2 class="fw-bold">{{ $totalStok }}</h2>
            <p class="text-muted mb-0">Jumlah stok tersedia</p>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card card-custom p-4">
            <h6 class="text-muted">Total Nilai Inventaris</h6>
            <h2 class="fw-bold">Rp {{ number_format($totalNilai, 0, ',', '.') }}</h2>
            <p class="text-muted mb-0">Estimasi nilai barang</p>
        </div>
    </div>
</div>

<div class="card card-custom p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">Barang Terbaru</h4>
        <a href="{{ route('barang.index') }}" class="btn btn-primary btn-sm">
            Lihat Semua
        </a>
    </div>

    <table class="table table-bordered align-middle">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Stok</th>
                <th>Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($barangTerbaru as $barang)
                <tr>
                    <td>{{ $barang->kode_barang }}</td>
                    <td>{{ $barang->nama_barang }}</td>
                    <td>{{ $barang->stok }}</td>
                    <td>Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">
                        Belum ada data barang.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection