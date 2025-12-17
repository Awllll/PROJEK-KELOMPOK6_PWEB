<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Ukuran;
use App\Models\TingkatKemanisan;
use App\Models\Topping;
use App\Models\JenisSusu;
use App\Models\KepekatanMatcha;
use App\Models\EsBatu;
use Illuminate\Support\Facades\Auth;

class KasirController extends Controller
{
    public function dashboard()
    {
        $produks = Produk::with('kategori')->get();
        $pengguna = Auth::user();
        return view('karyawan.dashboard', compact('produks', 'pengguna'));
    }

    public function personalisasiForm($id)
    {
        $produk = Produk::findOrFail($id);
        
        $ukuran = Ukuran::all();
        $kemanisan = TingkatKemanisan::all();
        $topping = Topping::all();
        $jenis_susu = JenisSusu::all();
        $kepekatan = KepekatanMatcha::all();
        $es_batu = EsBatu::all();

        return view('karyawan.personalisasi.form', compact(
            'produk', 
            'ukuran', 
            'kemanisan', 
            'topping',
            'jenis_susu',
            'kepekatan',
            'es_batu'
        ));
    }

    public function addToCart(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);
        $cart = session()->get('cart', []);

        $kategoriNama = '';
        if(is_object($produk->kategori)) {
            $kategoriNama = $produk->kategori->nama_kategori ?? '';
        } elseif(is_string($produk->kategori)) {
            $kategoriNama = $produk->kategori;
        }

        $isMinuman = stripos($kategoriNama, 'minuman') !== false;

        if(!$isMinuman || !$request->has('ukuran_id')) {
            $found = false;

            foreach($cart as $key => $item) {
                if($item['id'] == $produk->id && $item['tipe'] == 'biasa') {
                    $cart[$key]['qty']++;
                    $found = true;
                    break;
                }
            }

            if(!$found) {
                $cart[] = [
                    'id' => $produk->id,
                    'nama' => $produk->nama,
                    'harga' => $produk->harga,
                    'qty' => 1,
                    'tipe' => 'biasa',
                ];
            }

            session()->put('cart', $cart);
            return back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
        }

        $ukuran = Ukuran::find($request->ukuran_id);
        $kemanisan = TingkatKemanisan::find($request->kemanisan_id);
        $jenis_susu = $request->jenis_susu_id ? JenisSusu::find($request->jenis_susu_id) : null;
        $kepekatan = $request->kepekatan_id ? KepekatanMatcha::find($request->kepekatan_id) : null;
        $es_batu = $request->es_batu_id ? EsBatu::find($request->es_batu_id) : null;
        
        $topping_ids = $request->topping ?? [];
        $toppings = Topping::whereIn('id', $topping_ids)->get();

        $hargaDasar = $produk->harga;
        $hargaUkuran = $ukuran ? $ukuran->harga_tambahan : 0;

        $toppingData = [];
        foreach($toppings as $top) {
            $toppingData[] = [
                'id' => $top->id,
                'nama' => $top->nama_topping,
                'harga' => $top->harga
            ];
        }

        $personalisasi = [];
        if($ukuran) $personalisasi[] = "Ukuran: {$ukuran->nama_ukuran}";
        if($kemanisan) $personalisasi[] = "Kemanisan: {$kemanisan->nama_tingkat}";
        if($jenis_susu) $personalisasi[] = "Susu: {$jenis_susu->nama_jenis_susu}";
        if($kepekatan) $personalisasi[] = "Kepekatan: {$kepekatan->nama_kepekatan}";
        if($es_batu) $personalisasi[] = "Es: {$es_batu->nama_es}";
        if(!empty($toppingData)) {
            $toppingNames = array_column($toppingData, 'nama');
            $personalisasi[] = "Topping: " . implode(', ', $toppingNames);
        }

        $found = false;
        foreach($cart as $key => $item) {
            if(
                $item['id'] == $produk->id &&
                $item['tipe'] == 'personalisasi' &&
                ($item['ukuran_id'] ?? null) == ($ukuran->id ?? null) &&
                ($item['kemanisan_id'] ?? null) == ($kemanisan->id ?? null) &&
                ($item['jenis_susu_id'] ?? null) == ($jenis_susu->id ?? null) &&
                ($item['kepekatan_id'] ?? null) == ($kepekatan->id ?? null) &&
                ($item['es_batu_id'] ?? null) == ($es_batu->id ?? null) &&
                json_encode($item['topping_id'] ?? []) == json_encode($topping_ids)
            ) {
                $cart[$key]['qty']++;
                $found = true;
                break;
            }
        }

        if(!$found) {
            $cart[] = [
                'id' => $produk->id,
                'nama' => $produk->nama,
                'tipe' => 'personalisasi',
                'harga' => $hargaDasar,
                'qty' => 1,
                'ukuran_id' => $ukuran->id ?? null,
                'ukuran_nama' => $ukuran->nama_ukuran ?? null,
                'ukuran_harga' => $hargaUkuran,
                'kemanisan_id' => $kemanisan->id ?? null,
                'kemanisan_nama' => $kemanisan->nama_tingkat ?? null,
                'jenis_susu_id' => $jenis_susu->id ?? null,
                'jenis_susu_nama' => $jenis_susu->nama_jenis_susu ?? null,
                'kepekatan_id' => $kepekatan->id ?? null,
                'kepekatan_nama' => $kepekatan->nama_kepekatan ?? null,
                'es_batu_id' => $es_batu->id ?? null,
                'es_batu_nama' => $es_batu->nama_es ?? null,
                'topping_id' => $topping_ids,
                'topping_data' => $toppingData,
                'personalisasi' => implode(' | ', $personalisasi),
            ];
        }

        session()->put('cart', $cart);
        
        $pesan = '✓ Minuman dengan personalisasi berhasil ditambahkan!';
        if(!empty($personalisasi)) {
            $pesan .= ' (' . implode(', ', $personalisasi) . ')';
        }
        
        return redirect()->route('karyawan.cart.index')->with('success', $pesan);
    }

    public function cart()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        
        foreach($cart as $item) {
            $itemTotal = ($item['harga'] ?? 0) * ($item['qty'] ?? 1);
            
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
        
        return view('karyawan.transaksi.cart', compact('cart', 'total'));
    }

    public function cartRemove($key)
    {
        $cart = session()->get('cart', []);
        
        if(isset($cart[$key])) {
            unset($cart[$key]);
            $cart = array_values($cart);
        }
        
        session()->put('cart', $cart);
        return back()->with('success', 'Item berhasil dihapus dari keranjang');
    }

    public function cartClear()
    {
        session()->forget('cart');
        return back()->with('success', 'Keranjang berhasil dikosongkan!');
    }

    public function cartPlus($key)
    {
        $cart = session()->get('cart', []);
        
        if(isset($cart[$key])) {
            $cart[$key]['qty']++;
        }
        
        session()->put('cart', $cart);
        return back();
    }

    public function cartMinus($key)
    {
        $cart = session()->get('cart', []);
        
        if(isset($cart[$key])) {
            $cart[$key]['qty']--;
            
            if($cart[$key]['qty'] <= 0) {
                unset($cart[$key]);
                $cart = array_values($cart);
            }
        }
        
        session()->put('cart', $cart);
        return back();
    }
}