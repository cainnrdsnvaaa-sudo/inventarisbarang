<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function dashboard()
{
    $totalBarang = Barang::count();
    $totalStok = Barang::sum('stok');
    $totalNilai = Barang::selectRaw('SUM(stok * harga) as total')->value('total') ?? 0;
    $barangTerbaru = Barang::orderBy('id', 'desc')->take(5)->get();

    return view('dashboard', compact(
        'totalBarang',
        'totalStok',
        'totalNilai',
        'barangTerbaru'
    ));
}

    public function index(Request $request)
{
    $keyword = $request->keyword;

    $barangs = Barang::when($keyword, function ($query, $keyword) {
        return $query->where('kode_barang', 'like', '%' . $keyword . '%')
                     ->orWhere('nama_barang', 'like', '%' . $keyword . '%');
    })->orderBy('id', 'desc')->get();

    return view('barang.index', compact('barangs', 'keyword'));
}

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|unique:barangs',
            'nama_barang' => 'required',
            'stok' => 'required|integer',
            'harga' => 'required|numeric',
            'keterangan' => 'nullable'
        ]);

        Barang::create($request->all());

        return redirect()->route('barang.index')
            ->with('success', 'Data barang berhasil ditambahkan');
    }

    public function show(Barang $barang)
    {
        return view('barang.show', compact('barang'));
    }

    public function edit(Barang $barang)
    {
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'kode_barang' => 'required',
            'nama_barang' => 'required',
            'stok' => 'required|integer',
            'harga' => 'required|numeric',
            'keterangan' => 'nullable'
        ]);

        $barang->update($request->all());

        return redirect()->route('barang.index')
            ->with('success', 'Data barang berhasil diperbarui');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', 'Data barang berhasil dihapus');
    }
}