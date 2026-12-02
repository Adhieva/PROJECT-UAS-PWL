<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->input('q', ''));

        $products = Produk::with('category')
            ->when($q !== '', fn ($query) => $query->where('nama_produk', 'like', "%{$q}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.produk.index', [
            'q'          => $q,
            'products'   => $products,
            'categories' => Kategori::orderBy('nama_kategori')->get()
                ->map(fn ($k) => ['id' => $k->id, 'name' => $k->nama_kategori])
                ->values(),
        ]);
    }

    public function store(Request $request)
    {
        Produk::create($this->validasi($request));

        return back()->with('toast', 'Berhasil ditambahkan');
    }

    public function update(Request $request, Produk $produk)
    {
        $data = $this->validasi($request);

        // Gambar lama dihapus hanya kalau ada gambar baru.
        if (isset($data['gambar'])) {
            $this->hapusGambar($produk);
        }

        $produk->update($data);

        return back()->with('toast', 'Perubahan berhasil disimpan');
    }

    public function destroy(Produk $produk)
    {
        $this->hapusGambar($produk);
        $produk->delete();

        return back()->with('toast', 'Berhasil dihapus');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'nama_produk' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'exists:kategori,id'],
            'harga'       => ['required', 'integer', 'min:0'],
            'stock'       => ['required', 'integer', 'min:0'],
            'image'       => ['nullable', 'image', 'max:2048'],
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists'   => 'Kategori tidak valid.',
            'harga.required'       => 'Harga wajib diisi.',
            'harga.integer'        => 'Harga harus berupa angka.',
            'stock.required'       => 'Stok wajib diisi.',
            'stock.integer'        => 'Stok harus berupa angka.',
            'image.image'          => 'File harus berupa gambar.',
            'image.max'            => 'Ukuran gambar maksimal 2 MB.',
            'image.uploaded'       => 'Gambar gagal diunggah (ukuran terlalu besar).',
        ]);

        // Isian form bernama "image", tapi kolom di database bernama "gambar".
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['gambar'] = $request->file('image')->store('produk', 'public');
        }

        return $data;
    }

    private function hapusGambar(Produk $produk): void
    {
        if ($produk->gambar) {
            Storage::disk('public')->delete($produk->gambar);
        }
    }
}
