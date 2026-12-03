<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $q      = trim((string) $request->query('q'));
        $method = $request->query('method', 'Semua');

        $sales = Transaksi::where('kasir', $request->user()->name)
            ->search($q)
            ->when($method !== 'Semua', fn ($s) => $s->where('metode', $method))
            ->orderByDesc('tanggal')
            ->orderByDesc('jam')
            ->orderByDesc('id')
            ->simplePaginate(15)
            ->withQueryString();

        return view('kasir.riwayat', compact('sales', 'q', 'method'));
    }
}