@extends('layouts.karyawan')

@section('title','Pilih Metode Pembayaran')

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

        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-gray-900">Pilih Metode Pembayaran</h1>
            <p class="text-gray-600 mt-1">Pilih cara pembayaran untuk menyelesaikan transaksi</p>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg p-6 mb-6">
            <h2 class="text-lg font-medium text-gray-900 mb-4">Ringkasan Pesanan</h2>
            
            <div class="space-y-3 mb-4">
                @foreach($cart as $item)
                <div class="flex justify-between items-start py-2 border-b border-gray-100">
                    <div class="flex-1">
                        <p class="font-medium text-gray-900">{{ $item['nama'] }}</p>
                        @if($item['tipe'] == 'personalisasi')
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
                        <p class="font-medium text-gray-900">
                            @php
                                $itemTotal = $item['harga'] * $item['qty'];
                                if(!empty($item['ukuran_harga'])) {
                                    $itemTotal += $item['ukuran_harga'] * $item['qty'];
                                }
                                if(!empty($item['topping_data'])) {
                                    foreach($item['topping_data'] as $topping) {
                                        $itemTotal += $topping['harga'] * $item['qty'];
                                    }
                                }
                            @endphp
                            Rp {{ number_format($itemTotal, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="pt-4 border-t border-gray-200">
                <div class="flex justify-between items-center">
                    <span class="text-lg font-semibold text-gray-900">Total Pembayaran</span>
                    <span class="text-xl font-bold text-matcha-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <form action="{{ route('karyawan.transaksi.checkout.process') }}" method="POST">
            @csrf

            <div class="bg-white border border-gray-200 rounded-lg p-6 mb-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4">Pilih Metode Pembayaran</h2>

                <div class="space-y-3">
                    @foreach($metode as $m)
                    <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-matcha-500 transition-colors">
                        <input type="radio" 
                               name="metode_pembayaran_id" 
                               value="{{ $m->id }}" 
                               class="w-4 h-4 text-matcha-600 focus:ring-matcha-500" 
                               required>
                        <div class="ml-4 flex-1">
                            <span class="font-medium text-gray-900">{{ $m->nama }}</span>
                        </div>
                        <div class="ml-4">
                            @if(strtolower($m->nama) == 'tunai' || strtolower($m->nama) == 'cash')
                            <span class="text-2xl">💵</span>
                            @elseif(strtolower($m->nama) == 'qris')
                            <span class="text-2xl">📱</span>
                            @elseif(strtolower($m->nama) == 'transfer' || strtolower($m->nama) == 'bank')
                            <span class="text-2xl">🏦</span>
                            @else
                            <span class="text-2xl">💳</span>
                            @endif
                        </div>
                    </label>
                    @endforeach
                </div>

                @error('metode_pembayaran_id')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-4">
                <a href="{{ route('karyawan.cart.index') }}" 
                   class="flex-1 px-4 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-center font-medium">
                    Kembali ke Keranjang
                </a>
                <button type="submit" 
                        class="flex-1 px-4 py-3 bg-matcha-500 text-white rounded-lg hover:bg-matcha-600 transition-colors font-medium">
                    Bayar Sekarang
                </button>
            </div>
        </form>
    </div>
</div>
@endsection