@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="fw-bold">Data Inventaris Barang</h1>
        <p class="text-muted">Kelola data barang toko sembako dengan mudah.</p>
    </div>

    <div>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-success me-2">
            Beranda
        </a>

        <a href="{{ route('barang.create') }}" class="btn btn-success">
            + Tambah Barang
        </a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body">

        <form action="{{ route('barang.index') }}" method="GET" class="row mb-4">
    <div class="col-md-10">
        <input type="text" 
               name="keyword" 
               class="form-control"
               placeholder="Cari kode barang atau nama barang..."
               value="{{ request('keyword') }}">
    </div>

    <div class="col-md-2">
        <button type="submit" class="btn btn-success w-100">
            Cari
        </button>
    </div>
</form>

@if(request('keyword'))
    <div class="alert alert-info">
        Hasil pencarian untuk: <strong>{{ request('keyword') }}</strong>
        <a href="{{ route('barang.index') }}" class="btn btn-sm btn-secondary ms-2">
            Reset
        </a>
    </div>
@endif

        <table class="table table-bordered table-hover align-middle">
            <thead class="table-success">
                <tr>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Stok</th>
                    <th>Harga</th>
                    <th width="230">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($barangs as $barang)
                    <tr>
                        <td>{{ $barang->kode_barang }}</td>
                        <td>{{ $barang->nama_barang }}</td>
                        <td>{{ $barang->stok }}</td>
                        <td>Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('barang.show', $barang->id) }}" class="btn btn-info btn-sm">
                                Detail
                            </a>

                            <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            Data barang belum tersedia.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

@endsection