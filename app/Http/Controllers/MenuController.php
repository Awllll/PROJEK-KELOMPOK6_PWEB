<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Produk::with('kategori')->orderBy('nama', 'asc')->get();

        $totalMenu = Produk::count();
        $menuTersedia = Produk::where('stok', '>', 0)->count();
        $lastUpdate = now()->format('d M Y');

        return view('karyawan.menu.index', compact('menus', 'totalMenu', 'menuTersedia', 'lastUpdate'));
    }

    public function makanan()
    {
        $menus = Produk::where('kategori', 'LIKE', '%makanan%')
            ->orderBy('nama', 'asc')
            ->get();

        $totalMenu = $menus->count();
        $menuTersedia = $menus->where('stok', '>', 0)->count();
        $lastUpdate = now()->format('d M Y');

        return view('karyawan.menu.makanan', compact('menus', 'totalMenu', 'menuTersedia', 'lastUpdate'));
    }

    public function minuman()
    {
        $menus = Produk::where('kategori', 'LIKE', '%minuman%')
            ->orderBy('nama', 'asc')
            ->get();

        $totalMenu = $menus->count();
        $menuTersedia = $menus->where('stok', '>', 0)->count();
        $lastUpdate = now()->format('d M Y');

        return view('karyawan.menu.minuman', compact('menus', 'totalMenu', 'menuTersedia', 'lastUpdate'));
    }

    public function search(Request $request)
    {
        $search = $request->input('search');
        
        $menus = Produk::where('nama', 'LIKE', "%{$search}%")
            ->orWhere('deskripsi', 'LIKE', "%{$search}%")
            ->orderBy('nama', 'asc')
            ->get();

        $totalMenu = $menus->count();
        $menuTersedia = $menus->where('stok', '>', 0)->count();
        $lastUpdate = now()->format('d M Y');

        return view('karyawan.menu.index', compact('menus', 'totalMenu', 'menuTersedia', 'lastUpdate', 'search'));
    }
}