@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="mb-4">
            <h1 class="fw-bold">Tambah Barang</h1>
            <p class="text-muted">Masukkan data barang baru ke dalam inventaris toko.</p>
        </div>

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Terjadi kesalahan!</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('barang.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Kode Barang</label>
                        <input type="text" name="kode_barang" class="form-control"
                               value="{{ old('kode_barang') }}"
                               placeholder="Contoh: GR123">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control"
                               value="{{ old('nama_barang') }}"
                               placeholder="Contoh: Garam">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" class="form-control"
                               value="{{ old('stok') }}"
                               placeholder="Contoh: 10">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="harga" class="form-control"
                               value="{{ old('harga') }}"
                               placeholder="Contoh: 5000">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3"
                                  placeholder="Contoh: Barang kebutuhan dapur">{{ old('keterangan') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-between">
    <div>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-success me-2">
            Beranda
        </a>

        <a href="{{ route('barang.index') }}" class="btn btn-secondary">
            Data Barang
        </a>
    </div>

    <button type="submit" class="btn btn-success">
        Simpan Barang
    </button>
</div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection