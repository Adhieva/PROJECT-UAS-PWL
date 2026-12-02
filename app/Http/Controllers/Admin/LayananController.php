<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $daftarLayanan = Layanan::when($q !== '', fn ($query) => $query->where('nama_layanan', 'like', "%{$q}%"))
            ->orderBy('nama_layanan')
            ->get();

        return view('admin.layanan.index', compact('daftarLayanan', 'q'));
    }

    public function store(Request $request)
    {
        Layanan::create($this->validasi($request));

        return redirect()->route('admin.layanan.index')->with('toast', 'Berhasil ditambahkan');
    }

    public function update(Request $request, Layanan $layanan)
    {
        $layanan->update($this->validasi($request));

        return redirect()->route('admin.layanan.index')->with('toast', 'Perubahan berhasil disimpan');
    }

    public function destroy(Layanan $layanan)
    {
        $layanan->delete();

        return redirect()->route('admin.layanan.index')->with('toast', 'Berhasil dihapus');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_layanan' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'integer', 'min:0'],
            'satuan' => ['required', 'string', 'max:30'],
        ], [
            'nama_layanan.required' => 'Nama layanan wajib diisi.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.integer' => 'Harga harus berupa angka.',
            'satuan.required' => 'Satuan wajib diisi.',
        ]);
    }
}