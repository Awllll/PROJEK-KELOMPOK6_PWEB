@extends('layouts.karyawan')

@section('title', 'Checkout')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="max-w-3xl mx-auto">
        
        @if(session('error'))
        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
            <div class="flex items-center">
                <svg class="h-5 w-5 text-red-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-red-800">{{ session('error') }}</span>
            </div>
        </div>
        @endif

        @if($errors->any())
        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
            <div class="flex items-start">
                <svg class="h-5 w-5 text-red-400 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div class="flex-1">
                    <p class="font-medium text-red-800 mb-2">Terjadi kesalahan:</p>
                    <ul class="list-disc list-inside text-red-700">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif

        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-gray-900">Checkout</h1>
            <p class="text-gray-600 mt-1">Periksa pesanan Anda sebelum melanjutkan pembayaran</p>
        </div>

        @if(count($cart) == 0)
            <div class="bg-white border border-gray-200 rounded-lg p-12 text-center">
                <svg class="h-16 w-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Keranjang Kosong</h3>
                <p class="text-gray-600 mb-6">Silakan tambahkan produk terlebih dahulu</p>
                <a href="{{ route('karyawan.menu.index') }}" 
                   class="inline-block px-6 py-3 bg-matcha-500 text-white rounded-lg hover:bg-matcha-600 transition-colors">
                    Lihat Menu
                </a>
            </div>
        @else
            <div class="bg-white border border-gray-200 rounded-lg p-6 mb-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4">Ringkasan Pesanan</h2>
                
                <div class="space-y-3 mb-4">
                    @php
                        $total = 0;
                    @endphp

                    @foreach($cart as $index => $item)
                        @php
                            $itemTotal = ($item['harga'] ?? 0) * ($item['qty'] ?? 1);
                            
                            // Tambah harga ukuran
                            if(!empty($item['ukuran_harga'])) {
                                $itemTotal += $item['ukuran_harga'] * $item['qty'];
                            }
                            
                            // Tambah harga topping
                            if(!empty($item['topping_data'])) {
                                foreach($item['topping_data'] as $topping) {
                                    $itemTotal += $topping['harga'] * $item['qty'];
                                }
                            }
                            
                            $total += $itemTotal;
                        @endphp

                        <div class="flex justify-between items-start py-3 border-b border-gray-100">
                            <div class="flex-1">
                                <p class="font-medium text-gray-900">{{ $item['nama'] }}</p>
                                
                                @if(($item['tipe'] ?? '') == 'personalisasi')
                                <div class="text-sm text-gray-600 mt-1">
                                    @if(!empty($item['ukuran_nama']))
                                    <span>• Ukuran: {{ $item['ukuran_nama'] }}</span><br>
                                    @endif
                                    @if(!empty($item['kemanisan_nama']))
                                    <span>• Kemanisan: {{ $item['kemanisan_nama'] }}</span><br>
                                    @endif
                                    @if(!empty($item['topping_data']))
                                    <span>• Topping: 
                                        @foreach($item['topping_data'] as $topping)
                                            {{ $topping['nama'] }}@if(!$loop->last), @endif
                                        @endforeach
                                    </span>
                                    @endif
                                </div>
                                @endif
                                
                                <p class="text-sm text-gray-500 mt-1">Qty: {{ $item['qty'] }}</p>
                            </div>
                            <div class="text-right ml-4">
                                <p class="font-medium text-gray-900">Rp {{ number_format($itemTotal, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="pt-4 border-t border-gray-200">
                    <div class="flex justify-between items-center">
                        <span class="text-lg font-semibold text-gray-900">Total</span>
                        <span class="text-xl font-bold text-matcha-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <form action="{{ route('karyawan.transaksi.checkout.confirm') }}" method="POST">
                @csrf

                <div class="bg-white border border-gray-200 rounded-lg p-6 mb-6">
                    <h2 class="text-lg font-medium text-gray-900 mb-4">Data Pembeli</h2>
                    
                    <div class="mb-4">
                        <label for="nama_pembeli" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Pembeli <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="nama_pembeli" 
                               id="nama_pembeli"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-matcha-500 focus:border-transparent {{ $errors->has('nama_pembeli') ? 'border-red-500' : '' }}" 
                               required 
                               placeholder="Masukkan nama pembeli"
                               value="{{ old('nama_pembeli') }}">
                        
                        @error('nama_pembeli')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        
                        <p class="mt-2 text-sm text-gray-500">
                            <svg class="inline-block h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Nama pembeli akan dicantumkan di struk transaksi
                        </p>
                    </div>
                </div>

                <div class="flex gap-4">
                    <a href="{{ route('karyawan.cart.index') }}" 
                       class="flex-1 px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-center font-medium">
                        Kembali ke Keranjang
                    </a>
                    <button type="submit" 
                            class="flex-1 px-6 py-3 bg-matcha-500 text-white rounded-lg hover:bg-matcha-600 transition-colors font-medium">
                        Lanjut ke Pembayaran
                    </button>
                </div>
            </form>
        @endif
    </div>
</div>
@endsection