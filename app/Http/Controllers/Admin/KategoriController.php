<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function store(Request $request)
    {
        // Modal produk mengirim isian "name"; samakan dengan kolom nama_kategori
        if ($request->has('name') && ! $request->has('nama_kategori')) {
            $request->merge(['nama_kategori' => $request->input('name')]);
        }

        $kategori = Kategori::create($this->validasi($request));

        // Dipanggil lewat fetch() dari modal produk ("Tambah kategori").
        if ($request->expectsJson()) {
            return response()->json(['id' => $kategori->id, 'name' => $kategori->nama_kategori], 201);
        }

        return back()->with('toast', 'Berhasil ditambahkan');
    }

    public function update(Request $request, Kategori $kategori)
    {
        $kategori->update($this->validasi($request));

        return back()->with('toast', 'Perubahan berhasil disimpan');
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->produk()->exists()) {
            return back()->with('notice', 'Kategori tidak bisa dihapus karena masih dipakai produk.');
        }

        $kategori->delete();

        return back()->with('toast', 'Berhasil dihapus');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_kategori' => ['required', 'string', 'max:255'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
        ]);
    }
}