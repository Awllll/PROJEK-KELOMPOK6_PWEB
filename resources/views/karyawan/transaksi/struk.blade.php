@extends('layouts.karyawan')

@section('title', 'Struk Transaksi')

@section('content')

<style>
    @media print {
        .no-print {
            display: none !important;
        }
        body {
            margin: 0;
            padding: 20px;
        }
    }
    
    .struk-box {
        max-width: 400px;
        margin: 20px auto;
        background: #fff;
        padding: 30px;
        border: 2px dashed #333;
        font-family: 'Courier New', monospace;
    }
    
    .center {
        text-align: center;
    }
    
    .line {
        border-bottom: 1px dashed #333;
        margin: 15px 0;
    }
    
    .item-row {
        display: flex;
        justify-between;
        margin-bottom: 8px;
    }
</style>

<div class="container mx-auto px-4 py-6">
    <div class="struk-box">

        <h2 class="center" style="margin-bottom: 10px; font-size: 24px;">STRUK PEMBELIAN</h2>
        <div class="center" style="margin-bottom: 5px;">Much Matcha</div>
        <div class="center" style="font-size: 14px;">Kasir: {{ $transaksi->user->name ?? $transaksi->user->username ?? '-' }}</div>

        <div class="line"></div>

        <p><strong>Kode:</strong> {{ $transaksi->kode_transaksi }}</p>
        <p><strong>Pembeli:</strong> {{ $transaksi->nama_pembeli }}</p>
        <p><strong>Tanggal:</strong> {{ $transaksi->created_at->format('d/m/Y H:i') }}</p>
        <p><strong>Metode:</strong> {{ $transaksi->metodePembayaran->nama ?? 'Tunai' }}</p>

        <div class="line"></div>

        <h4 style="margin-bottom: 15px;">Daftar Pesanan:</h4>

        @foreach($transaksi->detailTransaksi as $detail)
            <div style="margin-bottom: 20px;">
                <div class="item-row">
                    <span><strong>{{ $detail->produk->nama }}</strong></span>
                    <span>x{{ $detail->jumlah }}</span>
                </div>
                
                <!-- Personalisasi -->
                @if($detail->ukuran)
                <div style="margin-left: 15px; font-size: 13px; color: #666;">
                    Ukuran: {{ $detail->ukuran->nama_ukuran }}
                    @if($detail->ukuran->harga_tambahan > 0)
                    (+Rp {{ number_format($detail->ukuran->harga_tambahan, 0, ',', '.') }})
                    @endif
                </div>
                @endif

                @if($detail->kemanisan)
                <div style="margin-left: 15px; font-size: 13px; color: #666;">
                    Kemanisan: {{ $detail->kemanisan->nama_tingkat }}
                </div>
                @endif

                <!-- Topping -->
                @if($detail->topping && $detail->topping->count() > 0)
                    <div style="margin-left: 15px; font-size: 13px; color: #666;">
                        Topping:
                        @foreach($detail->topping as $tp)
                            <div style="margin-left: 10px;">
                                + {{ $tp->topping->nama_topping }} 
                                (Rp {{ number_format($tp->harga_topping_saat_transaksi, 0, ',', '.') }})
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- Subtotal item -->
                <div class="item-row" style="margin-top: 8px;">
                    <span>Subtotal:</span>
                    <span>
                        @php
                            $subtotalItem = $detail->harga_saat_transaksi * $detail->jumlah;
                            if($detail->ukuran) {
                                $subtotalItem += ($detail->ukuran->harga_tambahan * $detail->jumlah);
                            }
                            if($detail->topping && $detail->topping->count() > 0) {
                                foreach($detail->topping as $tp) {
                                    $subtotalItem += ($tp->harga_topping_saat_transaksi * $detail->jumlah);
                                }
                            }
                        @endphp
                        Rp {{ number_format($subtotalItem, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <div class="line"></div>
        @endforeach

        <div class="item-row" style="font-size: 18px; margin-top: 15px;">
            <strong>TOTAL:</strong>
            <strong>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</strong>
        </div>

        <div class="line"></div>

        <div class="center" style="margin-top: 20px;">
            <p style="margin: 5px 0;">Terima Kasih!</p>
            <p style="margin: 5px 0;">Semoga Hari Anda Menyenangkan 😊</p>
        </div>

    </div>

    <div class="center mt-6 no-print" style="margin-top: 30px;">
        <a href="{{ route('karyawan.dashboard') }}" 
           class="inline-block px-6 py-3 bg-matcha-500 text-white rounded-lg hover:bg-matcha-600 transition-colors mr-3">
            Kembali ke Dashboard
        </a>
        <button onclick="window.print()" 
                class="inline-block px-6 py-3 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors">
            🖨️ Print Struk
        </button>
    </div>
</div>

@endsection