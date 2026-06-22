@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="mb-4">
            <h1 class="fw-bold">Edit Barang</h1>
            <p class="text-muted">Ubah data barang yang sudah tersimpan.</p>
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

                <form action="{{ route('barang.update', $barang->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Kode Barang</label>
                        <input type="text" name="kode_barang" class="form-control"
                               value="{{ old('kode_barang', $barang->kode_barang) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control"
                               value="{{ old('nama_barang', $barang->nama_barang) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" class="form-control"
                               value="{{ old('stok', $barang->stok) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="harga" class="form-control"
                               value="{{ old('harga', $barang->harga) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $barang->keterangan) }}</textarea>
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
        Simpan Perubahan
    </button>
</div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection