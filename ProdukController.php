<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    // HALAMAN DASHBOARD
    public function dashboard()
    {
        $totalProduk = Produk::count();
        $totalStok = Produk::sum('stok');
        $nilaiInventaris = Produk::selectRaw(
            'COALESCE(SUM(harga * stok), 0) as total'
        )->value('total');

        return view('produk.index', [
            'halaman' => 'dashboard',
            'produks' => collect(),
            'totalProduk' => $totalProduk,
            'totalStok' => $totalStok,
            'nilaiInventaris' => $nilaiInventaris,
        ]);
    }

    // HALAMAN DAFTAR PRODUK
    public function index()
    {
        $produks = Produk::latest()->get();

        $totalProduk = Produk::count();
        $totalStok = Produk::sum('stok');
        $nilaiInventaris = Produk::selectRaw(
            'COALESCE(SUM(harga * stok), 0) as total'
        )->value('total');

        return view('produk.index', [
            'halaman' => 'produk',
            'produks' => $produks,
            'totalProduk' => $totalProduk,
            'totalStok' => $totalStok,
            'nilaiInventaris' => $nilaiInventaris,
        ]);
    }

    public function create()
    {
        return view('produk.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0'
        ]);

        Produk::create($validated);

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $produk = Produk::findOrFail($id);

        return view('produk.edit', compact('produk'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0'
        ]);

        $produk = Produk::findOrFail($id);
        $produk->update($validated);

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        $produk->delete();

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil dihapus!');
    }
}
