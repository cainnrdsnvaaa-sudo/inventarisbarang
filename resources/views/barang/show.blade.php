@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="mb-4">
            <h1 class="fw-bold">Detail Barang</h1>
            <p class="text-muted">Informasi lengkap data barang inventaris.</p>
        </div>

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">

                <table class="table table-bordered">
                    <tr>
                        <th width="30%" class="table-success">Kode Barang</th>
                        <td>{{ $barang->kode_barang }}</td>
                    </tr>

                    <tr>
                        <th class="table-success">Nama Barang</th>
                        <td>{{ $barang->nama_barang }}</td>
                    </tr>

                    <tr>
                        <th class="table-success">Stok</th>
                        <td>{{ $barang->stok }}</td>
                    </tr>

                    <tr>
                        <th class="table-success">Harga</th>
                        <td>Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                    </tr>

                    <tr>
                        <th class="table-success">Keterangan</th>
                        <td>{{ $barang->keterangan ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th class="table-success">Tanggal Dibuat</th>
                        <td>{{ $barang->created_at->format('d-m-Y H:i') }}</td>
                    </tr>

                    <tr>
                        <th class="table-success">Terakhir Diperbarui</th>
                        <td>{{ $barang->updated_at->format('d-m-Y H:i') }}</td>
                    </tr>
                </table>

                <div class="d-flex justify-content-between mt-4">
    <div>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-success me-2">
            Beranda
        </a>

        <a href="{{ route('barang.index') }}" class="btn btn-secondary">
            Data Barang
        </a>
    </div>

    <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-warning">
        Edit Barang
    </a>
</div>

            </div>
        </div>

    </div>
</div>

@endsection