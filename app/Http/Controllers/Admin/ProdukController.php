<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q', '');

        $products = Produk::with('kategori')
            ->when($q, fn ($query) => $query->where('nama_produk', 'like', "%{$q}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.produk.index', [
            'q'          => $q,
            'products'   => $products,
            'categories' => Kategori::all(),
        ]);
    }

    public function store(Request $request)
    {
        Produk::create($request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori,id',
            'harga'       => 'required|integer|min:0',
            'stock'       => 'required|integer|min:0',
        ]));

        return back()->with('success', 'Produk ditambahkan.');
    }

    public function update(Request $request, Produk $produk)
    {
        $produk->update($request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori,id',
            'harga'       => 'required|integer|min:0',
            'stock'       => 'required|integer|min:0',
        ]));

        return back()->with('success', 'Produk diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        $produk->delete();

        return back()->with('success', 'Produk dihapus.');
    }
}