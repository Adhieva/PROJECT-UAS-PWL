<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\Layanan;
use App\Models\Produk;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    public function add(Request $request)
    {
        $data = $request->validate([
            'kind' => 'required|in:p,s',
            'id'   => 'required|integer',
            'qty'  => 'nullable|integer|min:1',
        ]);

        $qty = $data['qty'] ?? 1;

        if ($data['kind'] === 'p') {
            $item = Produk::findOrFail($data['id']);

            if ($item->stock < 1) {
                return back()->with('notice', 'Stok produk habis.');
            }

            $nama   = $item->nama_produk;
            $satuan = null;
        } else {
            $item   = Layanan::findOrFail($data['id']);
            $nama   = $item->nama_layanan;
            $satuan = $item->satuan;
        }

        $row = Keranjang::firstOrNew([
            'user_id' => auth()->id(),
            'jenis'   => $data['kind'],
            'item_id' => $item->id,
        ]);

        $row->nama   = $nama;
        $row->harga  = $item->harga;
        $row->satuan = $satuan;
        $row->qty    = ($row->qty ?? 0) + $qty;

        if ($data['kind'] === 'p') {
            $row->qty = min($row->qty, $item->stock);
        }

        $row->save();

        return back()->with('toast', 'Ditambahkan ke keranjang');
    }
}
