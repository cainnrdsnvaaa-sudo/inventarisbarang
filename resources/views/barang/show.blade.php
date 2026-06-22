<!DOCTYPE html>
<html>
<head>
    <title>Detail Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Detail Barang</h2>

    <table class="table table-bordered">

        <tr>
            <th>Kode Barang</th>
            <td>{{ $barang->kode_barang }}</td>
        </tr>

        <tr>
            <th>Nama Barang</th>
            <td>{{ $barang->nama_barang }}</td>
        </tr>

        <tr>
            <th>Stok</th>
            <td>{{ $barang->stok }}</td>
        </tr>

        <tr>
            <th>Harga</th>
            <td>Rp {{ number_format($barang->harga,0,',','.') }}</td>
        </tr>

        <tr>
            <th>Keterangan</th>
            <td>{{ $barang->keterangan }}</td>
        </tr>

    </table>

    <a href="{{ route('barang.index') }}" class="btn btn-primary">
        Kembali
    </a>

</div>

</body>
</html>