<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class StrukController extends Controller
{
    public function show(Request $request, Transaksi $transaksi)
    {
        $user = $request->user();

        // Admin boleh melihat semua struk, kasir hanya transaksinya sendiri.
        abort_unless(
            $user->usertype === 'admin' || $transaksi->kasir === $user->name,
            403,
            'Anda tidak berhak melihat struk ini.'
        );

        return view('struk.tampil', [
            'transaksi' => $transaksi->load('detail'),
        ]);
    }
}