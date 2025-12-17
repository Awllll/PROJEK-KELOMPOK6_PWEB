@extends('layouts.karyawan')

@section('title', 'Menu Minuman')

@section('content')
<div class="mb-8">
    @if(session('success'))
    <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
    @endif
    
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Menu Minuman</h1>
            <p class="text-gray-600">Pilih minuman untuk ditambahkan ke transaksi</p>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('karyawan.cart.index') }}"
               class="px-4 py-2 bg-purple-500 text-white rounded-lg hover:bg-purple-600 transition-colors text-sm">
                🛒 Keranjang
            </a>
            <a href="{{ route('karyawan.menu.index') }}"
               class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors text-sm">
                Semua Menu
            </a>
            <a href="{{ route('karyawan.menu.makanan') }}"
               class="px-4 py-2 bg-emerald-500 text-white rounded-lg hover:bg-emerald-600 transition-colors text-sm">
                Lihat Makanan
            </a>
        </div>
    </div>
</div>

@if(isset($menus) && $menus->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($menus as $item)
        <div class="stats-card p-5 hover:shadow-lg transition-shadow">
            <div class="flex items-start">
                <!-- Gambar Produk -->
                <div class="w-24 h-24 bg-gray-100 rounded-lg flex items-center justify-center mr-4 overflow-hidden">
                    @if(!empty($item->gambar))
                        <img src="{{ asset($item->gambar) }}"
                             alt="{{ $item->nama }}"
                             class="w-full h-full object-cover">
                    @else
                        <span class="text-3xl text-gray-400">🍵</span>
                    @endif
                </div>

                <!-- Info Produk -->
                <div class="flex-1">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="font-semibold text-gray-800 text-lg">{{ $item->nama }}</h3>
                            <p class="text-sm text-gray-500 mt-1">
                                {{ $item->kategori->nama_kategori ?? 'Minuman' }}
                            </p>
                        </div>
                        <span class="px-2 py-1 text-xs font-medium {{ $item->stok > 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }} rounded">
                            {{ $item->stok > 0 ? 'Stok: ' . $item->stok : 'Stok Habis' }}
                        </span>
                    </div>

                    <p class="text-gray-600 text-sm mt-3 line-clamp-2">
                        {{ $item->deskripsi ?? 'Tidak ada deskripsi' }}
                    </p>

                    <div class="flex items-center justify-between mt-4">
                        <div>
                            <p class="text-lg font-bold text-emerald-600">
                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </p>
                        </div>

                        <!-- MINUMAN: Ada 2 pilihan (Standar & Personalisasi) -->
                        @if($item->stok > 0)
                            <div class="flex space-x-2">
                                <!-- Tambah Standar -->
                                <form action="{{ route('karyawan.cart.add', $item->id) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                            class="px-3 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-300 transition-colors">
                                        <span class="flex items-center">
                                            <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                            </svg>
                                            Standar
                                        </span>
                                    </button>
                                </form>
                                
                                <!-- Personalisasi -->
                                <a href="{{ route('karyawan.personalisasi.form', $item->id) }}"
                                   class="px-3 py-2 bg-emerald-500 text-white text-sm font-medium rounded-lg hover:bg-emerald-600 transition-colors flex items-center">
                                    Custom
                                </a>
                            </div>
                        @else
                            <button disabled
                                    class="px-4 py-2 bg-gray-200 text-gray-500 text-sm font-medium rounded-lg cursor-not-allowed">
                                Stok Habis
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@else
    <div class="stats-card p-12 text-center">
        <span class="text-6xl mb-4 block">🍵</span>
        <h3 class="text-lg font-medium text-gray-800 mb-2">Belum ada menu minuman</h3>
        <p class="text-gray-500 mb-4">Silakan hubungi admin untuk menambahkan menu</p>
    </div>
@endif
@endsection

@push('styles')
<style>
    .line-clamp-2 {
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }
</style>
@endpush