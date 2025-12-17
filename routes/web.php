<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminTransaksiController;
use App\Http\Controllers\KaryawanDashboardController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ToppingController;
use App\Http\Controllers\UkuranController;
use App\Http\Controllers\JenisSusuController;
use App\Http\Controllers\KepekatanMatchaController;
use App\Http\Controllers\TingkatKemanisanController;
use App\Http\Controllers\EsBatuController;
use App\Models\Produk;

// ====================================================
// 1. HALAMAN PUBLIK (Landing Page)
// ====================================================
Route::get('/', function () {
    try {
        $produk = Produk::all();
    } catch (\Exception $e) {
        $produk = [];
    }
    return view('welcome', compact('produk'));
});

// ====================================================
// 2. HALAMAN LOGIN
// ====================================================
Route::get('/login', [AuthController::class, 'loginAdmin'])->name('login');
Route::post('/login', [AuthController::class, 'loginProcess'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ====================================================
// 3. HALAMAN ADMIN & KARYAWAN
// ====================================================
Route::middleware(['auth'])->group(function () {

    // --- AREA ADMIN ---
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/admin/transaksi/{id}', [AdminTransaksiController::class, 'show'])
        ->name('admin.transaksi.detail');

    // Resource routes
    Route::resource('admin/users', UserController::class)->names('admin.users');
    Route::resource('admin/produk', ProdukController::class)->names('admin.produk');
    Route::resource('admin/kategori', KategoriController::class)->names('admin.kategori');
    Route::resource('admin/topping', ToppingController::class)->names('admin.topping');
    Route::resource('admin/ukuran', UkuranController::class)->names('admin.ukuran');
    Route::resource('admin/jenis-susu', JenisSusuController::class)->names('admin.jenis_susu');
    Route::resource('admin/kepekatan', KepekatanMatchaController::class)->names('admin.kepekatan');
    Route::resource('admin/tingkat-kemanisan', TingkatKemanisanController::class)->names('admin.tingkat_kemanisan');
    Route::resource('admin/es-batu', EsBatuController::class)->names('admin.es_batu');

    // --- AREA KARYAWAN ---
    Route::prefix('karyawan')->name('karyawan.')->group(function() {
        // Dashboard
        Route::get('/dashboard', [KaryawanDashboardController::class, 'index'])
            ->name('dashboard');

        // Menu
        Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
        Route::get('/menu/makanan', [MenuController::class, 'makanan'])->name('menu.makanan');
        Route::get('/menu/minuman', [MenuController::class, 'minuman'])->name('menu.minuman');

        // Personalisasi
        Route::get('/personalisasi/{id}', [KasirController::class, 'personalisasiForm'])
            ->name('personalisasi.form');
    
        // Keranjang / Cart
        Route::get('/cart', [KasirController::class, 'cart'])->name('cart.index');
        Route::post('/cart/add/{id}', [KasirController::class, 'addToCart'])->name('cart.add');
        Route::get('/cart/increase/{key}', [KasirController::class, 'cartPlus'])->name('cart.increase');
        Route::get('/cart/decrease/{key}', [KasirController::class, 'cartMinus'])->name('cart.decrease');
        Route::get('/cart/remove/{key}', [KasirController::class, 'cartRemove'])->name('cart.remove');
        Route::post('/cart/clear', [KasirController::class, 'cartClear'])->name('cart.clear');

        // Transaksi
        Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
        
        // PERBAIKAN: Route Buat Transaksi mengarah ke Menu
        Route::get('/transaksi/create', function() {
            $cart = session()->get('cart', []);
            
            // Jika keranjang kosong, arahkan ke menu dengan pesan
            if(empty($cart)) {
                return redirect()->route('karyawan.menu.index')
                    ->with('info', 'Silakan pilih produk dari menu untuk memulai transaksi');
            }
            
            // Jika keranjang ada isi, langsung ke checkout
            return redirect()->route('karyawan.transaksi.checkout.form');
        })->name('transaksi.create');
        
        // Form checkout
        Route::get('/transaksi/checkout', [TransaksiController::class, 'checkoutForm'])
            ->name('transaksi.checkout.form');

        // Proses checkout - simpan nama pembeli
        Route::post('/transaksi/checkout/confirm', [TransaksiController::class, 'confirmPayment'])
            ->name('transaksi.checkout.confirm');

        // Pilih metode pembayaran
        Route::get('/transaksi/checkout/metode', [TransaksiController::class, 'metodePembayaran'])
            ->name('transaksi.checkout.metode');

        // Simpan transaksi final
        Route::post('/transaksi/checkout', [TransaksiController::class, 'checkout'])
            ->name('transaksi.checkout.process');

        // Struk
        Route::get('/transaksi/struk/{id}', [TransaksiController::class, 'struk'])
            ->name('transaksi.struk');

        // Detail transaksi
        Route::get('/transaksi/{id}', [TransaksiController::class, 'show'])
            ->name('transaksi.show');
    });
});