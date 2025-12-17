<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Produk;
use Illuminate\Http\Request;
use Carbon\Carbon;

class KaryawanDashboardController extends Controller
{
    public function index()
    {
        $transaksiHariIni = Transaksi::whereDate('created_at', today())->count();

        $totalPendapatanHariIni = Transaksi::whereDate('created_at', today())
            ->sum('total_harga');

        $jumlahPelanggan = Transaksi::whereDate('created_at', today())
            ->distinct('nama_pembeli')
            ->count('nama_pembeli');

        $menuTersedia = Produk::where('stok', '>', 0)
            ->where('status', 'aktif')
            ->count();

        return view('karyawan.dashboard', compact(
            'transaksiHariIni',
            'totalPendapatanHariIni',
            'jumlahPelanggan',
            'menuTersedia'
        ));
    }
}
