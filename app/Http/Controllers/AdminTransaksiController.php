<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;

class AdminTransaksiController extends Controller
{
    public function show($id)
    {
        $transaksi = Transaksi::with([
            'user',
            'metodePembayaran',

        ])->findOrFail($id);

        return view('admin.transaksi.detail', compact('transaksi'));
    }
}
