<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Transaksi::whereDate('tanggal', today());

        $raw = Transaksi::whereDate('tanggal', '>=', now()->subDays(6)->toDateString())
            ->selectRaw('DATE(tanggal) as d, SUM(total) as t')
            ->groupBy('d')
            ->pluck('t', 'd');

        $daily = collect(range(6, 0))->map(fn ($i) => [
            'label' => now()->subDays($i)->format('d/m'),
            'total' => (int) ($raw[now()->subDays($i)->toDateString()] ?? 0),
        ]);

        return view('admin.dashboard', [
            'todayTotal' => (int) (clone $today)->sum('total'),
            'todayCount' => (clone $today)->count(),
            'productCount' => Produk::count(),
            'serviceCount' => Layanan::count(),
            'cashierCount' => User::where('usertype', 'kasir')->where('status', 'Aktif')->count(),
            'daily' => $daily,
        ]);
    }
}