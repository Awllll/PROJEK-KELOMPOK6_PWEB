<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $base = Transaksi::whereDate('created_at', $today);

        $totalPenjualanHariIni = (clone $base)->sum('total_harga');
        $jumlahTransaksi = (clone $base)->count();

        $jumlahPelanggan = (clone $base)
            ->whereNotNull('nama_pembeli')
            ->distinct('nama_pembeli')
            ->count('nama_pembeli');

        $rataRataTransaksi = $jumlahTransaksi > 0
            ? (int) round($totalPenjualanHariIni / $jumlahTransaksi)
            : 0;

        $riwayat = Transaksi::with(['user'])
            ->whereDate('created_at', $today)
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalPenjualanHariIni',
            'jumlahTransaksi',
            'jumlahPelanggan',
            'rataRataTransaksi',
            'riwayat'
        ));
    }
}
