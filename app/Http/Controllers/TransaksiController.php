<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\DetailTransaksiTopping;
use App\Models\Produk;
use App\Models\Topping;
use App\Models\MetodePembayaran;
use App\Models\TingkatKemanisan;
use App\Models\Ukuran;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    public function create()
    {
        $cart = session()->get('cart', []);
        
        if(empty($cart)) {
            return view('karyawan.transaksi.create');
        }
        
        return redirect()->route('karyawan.transaksi.checkout.form');
    }

    public function index()
    {
        $transaksi = Transaksi::with(['user', 'metodePembayaran'])
            ->latest()
            ->get();

        return view('karyawan.transaksi.index', compact('transaksi'));
    }

    public function show($id)
    {
        $transaksi = Transaksi::with([
            'detailTransaksi.produk',
            'detailTransaksi.ukuran',
            'detailTransaksi.kemanisan',
            'detailTransaksi.topping.topping',
            'user',
            'metodePembayaran'
        ])->findOrFail($id);

        return view('karyawan.transaksi.show', compact('transaksi'));
    }

    public function checkoutForm()
    {
        $cart = session()->get('cart', []);
        
        if(empty($cart)) {
            return redirect()->route('karyawan.menu.index')
                ->with('error', 'Keranjang kosong! Silakan tambahkan produk terlebih dahulu.');
        }

        $total = 0;
        foreach($cart as $item) {
            $itemTotal = $item['harga'] * $item['qty'];
            
            if(!empty($item['ukuran_harga'])) {
                $itemTotal += $item['ukuran_harga'] * $item['qty'];
            }
            
            if(!empty($item['topping_data'])) {
                foreach($item['topping_data'] as $topping) {
                    $itemTotal += $topping['harga'] * $item['qty'];
                }
            }
            
            $total += $itemTotal;
        }

        return view('karyawan.transaksi.checkout', compact('cart', 'total'));
    }

    public function confirmPayment(Request $request)
    {
        $cart = session()->get('cart', []);
        
        if(empty($cart)) {
            return redirect()->route('karyawan.cart.index')
                ->with('error', 'Keranjang kosong!');
        }

        $request->validate([
            'nama_pembeli' => 'required|string|max:100'
        ], [
            'nama_pembeli.required' => 'Nama pembeli wajib diisi',
            'nama_pembeli.max' => 'Nama pembeli maksimal 100 karakter'
        ]);

        session(['checkout_data' => [
            'nama_pembeli' => $request->nama_pembeli
        ]]);

        return redirect()->route('karyawan.transaksi.checkout.metode');
    }

    public function metodePembayaran()
{
    $cart = session()->get('cart', []);
    $checkoutData = session('checkout_data', []);
    
    if(empty($cart) || empty($checkoutData)) {
        return redirect()->route('karyawan.cart.index')
            ->with('error', 'Keranjang atau data pembeli kosong!');
    }

    $metode = MetodePembayaran::where('status', 1)->get();
    
    if($metode->isEmpty()) {
        $metode = MetodePembayaran::all();
    }
    
    if($metode->isEmpty()) {
        return redirect()->route('karyawan.cart.index')
            ->with('error', 'Belum ada metode pembayaran tersedia. Hubungi admin.');
    }

    $total = 0;
    foreach($cart as $item) {
        $itemTotal = $item['harga'] * $item['qty'];
        
        if(!empty($item['ukuran_harga'])) {
            $itemTotal += $item['ukuran_harga'] * $item['qty'];
        }
        
        if(!empty($item['topping_data'])) {
            foreach($item['topping_data'] as $topping) {
                $itemTotal += $topping['harga'] * $item['qty'];
            }
        }
        
        $total += $itemTotal;
    }

    return view('karyawan.transaksi.metode_pembayaran', compact('cart', 'total', 'metode'));
}

    public function checkout(Request $request)
{
    $cart = session()->get('cart', []);
    $checkoutData = session('checkout_data', []);
    
    if(empty($cart) || empty($checkoutData)) {
        return redirect()->route('karyawan.menu.index')
            ->with('error', 'Keranjang atau data pembeli kosong!');
    }

    $request->validate([
        'metode_pembayaran_id' => 'required|exists:metode_pembayaran,id'
    ], [
        'metode_pembayaran_id.required' => 'Metode pembayaran wajib dipilih',
        'metode_pembayaran_id.exists' => 'Metode pembayaran tidak valid'
    ]);

    $totalHarga = 0;
    foreach($cart as $item) {
        $itemTotal = $item['harga'] * $item['qty'];
        
        if(!empty($item['ukuran_harga'])) {
            $itemTotal += $item['ukuran_harga'] * $item['qty'];
        }
        
        if(!empty($item['topping_data'])) {
            foreach($item['topping_data'] as $topping) {
                $itemTotal += $topping['harga'] * $item['qty'];
            }
        }
        
        $totalHarga += $itemTotal;
    }

    $transaksi = null;

    try {
        DB::transaction(function() use($request, $cart, $totalHarga, $checkoutData, &$transaksi) {
            $transaksi = Transaksi::create([
                'user_id' => auth()->id(),
                'metode_pembayaran' => $request->metode_pembayaran_id,
                'nama_pembeli' => $checkoutData['nama_pembeli'],
                'total_harga' => $totalHarga,
                'kode_transaksi' => 'TRX-' . time() . '-' . auth()->id(),
                'status' => 'selesai',
            ]);

            foreach($cart as $item) {
                $produkId = $item['id'] ?? null;

                // PERBAIKAN: Set NULL jika tidak ada ukuran_id atau kemanisan_id
                $detailData = [
                    'transaksi_id' => $transaksi->id,
                    'produk_id' => $produkId,
                    'jumlah' => $item['qty'] ?? 1,
                    'harga_saat_transaksi' => $item['harga'] ?? 0,
                    'ukuran_id' => !empty($item['ukuran_id']) ? $item['ukuran_id'] : null,
                    'kemanisan_id' => !empty($item['kemanisan_id']) ? $item['kemanisan_id'] : null,
                ];

                $detail = DetailTransaksi::create($detailData);

                // Update stok produk
                if($produkId) {
                    $produk = Produk::find($produkId);
                    if($produk && $produk->stok >= $item['qty']) {
                        $produk->stok -= $item['qty'];
                        $produk->save();
                    }
                }

                if(!empty($item['topping_id']) && is_array($item['topping_id'])) {
                    foreach($item['topping_id'] as $toppingId) {
                        $topping = Topping::find($toppingId);
                        
                        if($topping) {
                            DetailTransaksiTopping::create([
                                'detail_transaksi_id' => $detail->id,
                                'topping_id' => $toppingId,
                                'harga_topping_saat_transaksi' => $topping->harga
                            ]);

                            if($topping->stok >= $item['qty']) {
                                $topping->stok -= $item['qty'];
                                $topping->save();
                            }
                        }
                    }
                }
            }
        });

        session()->forget(['cart', 'checkout_data']);

        return redirect()->route('karyawan.transaksi.struk', $transaksi->id)
            ->with('success', 'Transaksi berhasil disimpan!');

    } catch (\Exception $e) {
        return redirect()->route('karyawan.cart.index')
            ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}
    public function struk($id)
    {
        $transaksi = Transaksi::with([
            'metodePembayaran',
            'user',
            'detailTransaksi.produk',
            'detailTransaksi.ukuran',
            'detailTransaksi.kemanisan',
            'detailTransaksi.topping.topping'
        ])->findOrFail($id);

        return view('karyawan.transaksi.struk', compact('transaksi'));
    }
}