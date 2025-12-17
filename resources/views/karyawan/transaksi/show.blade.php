@extends('layouts.karyawan')

@section('title', 'Detail Transaksi')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="max-w-4xl mx-auto">
        
        <div class="mb-6 flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Detail Transaksi</h1>
                <p class="text-gray-600 mt-1">{{ $transaksi->kode_transaksi }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('karyawan.transaksi.struk', $transaksi->id) }}"
                   class="px-4 py-2 bg-matcha-500 text-white rounded-lg hover:bg-matcha-600 transition-colors">
                    📄 Lihat Struk
                </a>
                <a href="{{ route('karyawan.transaksi.index') }}"
                   class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                    Kembali
                </a>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg p-6 mb-6">
            <h2 class="text-lg font-medium text-gray-900 mb-4">Informasi Transaksi</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Kode Transaksi</p>
                    <p class="font-medium text-gray-900">{{ $transaksi->kode_transaksi }}</p>
                </div>
                
                <div>
                    <p class="text-sm text-gray-600">Tanggal & Waktu</p>
                    <p class="font-medium text-gray-900">{{ $transaksi->created_at->format('d F Y, H:i') }} WIB</p>
                </div>
                
                <div>
                    <p class="text-sm text-gray-600">Nama Pembeli</p>
                    <p class="font-medium text-gray-900">{{ $transaksi->nama_pembeli ?? '-' }}</p>
                </div>
                
                <div>
                    <p class="text-sm text-gray-600">Kasir</p>
                    <p class="font-medium text-gray-900">{{ $transaksi->user->name ?? $transaksi->user->username ?? '-' }}</p>
                </div>
                
                <div>
                    <p class="text-sm text-gray-600">Metode Pembayaran</p>
                    <p class="font-medium text-gray-900">{{ $transaksi->metodePembayaran->nama ?? 'Tunai' }}</p>
                </div>
                
                <div>
                    <p class="text-sm text-gray-600">Status</p>
                    @php
                        $statusClass = 'bg-gray-100 text-gray-800';
                        if($transaksi->status == 'selesai') {
                            $statusClass = 'bg-matcha-100 text-matcha-800';
                        } elseif($transaksi->status == 'pending') {
                            $statusClass = 'bg-yellow-100 text-yellow-800';
                        } elseif($transaksi->status == 'batal') {
                            $statusClass = 'bg-red-100 text-red-800';
                        }
                    @endphp
                    <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full {{ $statusClass }}">
                        {{ ucfirst($transaksi->status) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg p-6 mb-6">
            <h2 class="text-lg font-medium text-gray-900 mb-4">Detail Pesanan</h2>
            
            <div class="space-y-4">
                @foreach($transaksi->detailTransaksi as $detail)
                <div class="border-b border-gray-100 pb-4 last:border-0 last:pb-0">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="font-medium text-gray-900">{{ $detail->produk->nama }}</h3>
                            
                            @if($detail->ukuran || $detail->kemanisan || $detail->topping->count() > 0)
                            <div class="mt-2 space-y-1 text-sm text-gray-600">
                                @if($detail->ukuran)
                                <p class="flex items-center">
                                    <svg class="h-4 w-4 mr-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                                    </svg>
                                    Ukuran: {{ $detail->ukuran->nama_ukuran }}
                                    @if($detail->ukuran->harga_tambahan > 0)
                                    <span class="ml-1 text-matcha-600">(+Rp {{ number_format($detail->ukuran->harga_tambahan, 0, ',', '.') }})</span>
                                    @endif
                                </p>
                                @endif
                                
                                @if($detail->kemanisan)
                                <p class="flex items-center">
                                    <svg class="h-4 w-4 mr-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                    Kemanisan: {{ $detail->kemanisan->nama_tingkat }}
                                </p>
                                @endif
                                
                                @if($detail->topping && $detail->topping->count() > 0)
                                <div class="flex items-start">
                                    <svg class="h-4 w-4 mr-2 mt-0.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                    <div>
                                        <p class="font-medium">Topping:</p>
                                        @foreach($detail->topping as $tp)
                                        <p class="ml-4">
                                            • {{ $tp->topping->nama_topping }}
                                            <span class="text-matcha-600">(Rp {{ number_format($tp->harga_topping_saat_transaksi, 0, ',', '.') }})</span>
                                        </p>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                            </div>
                            @endif
                            
                            <p class="text-sm text-gray-600 mt-2">
                                Harga Satuan: Rp {{ number_format($detail->harga_saat_transaksi, 0, ',', '.') }} × {{ $detail->jumlah }}
                            </p>
                        </div>
                        
                        <div class="text-right ml-4">
                            <p class="font-semibold text-gray-900">
                                @php
                                    $subtotal = $detail->harga_saat_transaksi * $detail->jumlah;
                                    
                                    if($detail->ukuran) {
                                        $subtotal += ($detail->ukuran->harga_tambahan * $detail->jumlah);
                                    }
                                    
                                    if($detail->topping && $detail->topping->count() > 0) {
                                        foreach($detail->topping as $tp) {
                                            $subtotal += ($tp->harga_topping_saat_transaksi * $detail->jumlah);
                                        }
                                    }
                                @endphp
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <h2 class="text-lg font-medium text-gray-900 mb-4">Ringkasan Pembayaran</h2>
            
            <div class="space-y-2">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
                </div>
                
                <div class="flex justify-between text-gray-600">
                    <span>Pajak (10%)</span>
                    <span>Rp {{ number_format($transaksi->total_harga * 0.1, 0, ',', '.') }}</span>
                </div>
                
                <div class="pt-4 border-t border-gray-200">
                    <div class="flex justify-between items-center">
                        <span class="text-lg font-semibold text-gray-900">Total Pembayaran</span>
                        <span class="text-2xl font-bold text-matcha-600">
                            Rp {{ number_format($transaksi->total_harga * 1.1, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex gap-4">
            <a href="{{ route('karyawan.transaksi.struk', $transaksi->id) }}"
               class="flex-1 px-6 py-3 bg-matcha-500 text-white rounded-lg hover:bg-matcha-600 transition-colors text-center font-medium">
                📄 Cetak Struk
            </a>
            <a href="{{ route('karyawan.transaksi.index') }}"
               class="flex-1 px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-center font-medium">
                Kembali ke Daftar
            </a>
        </div>
    </div>
</div>
@endsection