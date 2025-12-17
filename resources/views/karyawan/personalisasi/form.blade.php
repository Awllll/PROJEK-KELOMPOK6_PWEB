@extends('layouts.karyawan')

@section('title', 'Personalisasi Pesanan')

@section('content')
<div class="mb-8">
    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
        <strong class="font-bold">Berhasil!</strong>
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
    @endif

    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Personalisasi Pesanan</h1>
            <p class="text-gray-600">Sesuaikan minuman sesuai selera Anda</p>
        </div>
    </div>
</div>

<form action="{{ route('karyawan.cart.add', $produk->id) }}" method="POST">
    @csrf
    
    <div class="stats-card p-6 mb-6">
        <div class="flex items-start mb-6 pb-6 border-b border-gray-200">
            <div class="w-32 h-32 bg-gray-100 rounded-lg flex items-center justify-center mr-6 overflow-hidden">
                @if(!empty($produk->gambar))
                    <img src="{{ asset($produk->gambar) }}" alt="{{ $produk->nama }}" class="w-full h-full object-cover">
                @else
                    <span class="text-5xl text-gray-400">🍵</span>
                @endif
            </div>
            
            <div class="flex-1">
                <h2 class="text-2xl font-bold text-gray-800">{{ $produk->nama }}</h2>
                <p class="text-gray-600 mt-2">{{ $produk->deskripsi ?? 'Minuman segar pilihan Anda' }}</p>
                <p class="text-2xl font-bold text-emerald-600 mt-4">Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-900 mb-2">
                    Pilih Ukuran <span class="text-red-500">*</span>
                </label>
                
                <select name="ukuran_id" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all" required>
                    <option value="">-- Pilih Ukuran --</option>
                    @if(isset($ukuran) && $ukuran->count() > 0)
                        @foreach($ukuran as $u)
                        <option value="{{ $u->id }}">
                            {{ $u->nama_ukuran }} - Stok: {{ $u->stok }}
                            @if($u->harga_tambahan > 0)
                                (+Rp {{ number_format($u->harga_tambahan, 0, ',', '.') }})
                            @else
                                (Gratis)
                            @endif
                        </option>
                        @endforeach
                    @else
                        <option value="" disabled>Tidak ada ukuran tersedia</option>
                    @endif
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-900 mb-2">
                    Tingkat Kemanisan <span class="text-red-500">*</span>
                </label>
                
                <select name="kemanisan_id" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all" required>
                    <option value="">-- Pilih Tingkat Kemanisan --</option>
                    @if(isset($kemanisan) && $kemanisan->count() > 0)
                        @foreach($kemanisan as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_tingkat }}</option>
                        @endforeach
                    @else
                        <option value="" disabled>Tidak ada pilihan kemanisan tersedia</option>
                    @endif
                </select>
            </div>

            @if(isset($jenis_susu) && $jenis_susu->count() > 0)
            <div>
                <label class="block text-sm font-medium text-gray-900 mb-2">
                    Jenis Susu (Opsional)
                </label>
                
                <select name="jenis_susu_id" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all">
                    <option value="">-- Pilih Jenis Susu (Opsional) --</option>
                    @foreach($jenis_susu as $js)
                    <option value="{{ $js->id }}">{{ $js->nama_jenis_susu }} - Stok: {{ $js->stok }}</option>
                    @endforeach
                </select>
            </div>
            @endif

            @if(isset($kepekatan) && $kepekatan->count() > 0)
            <div>
                <label class="block text-sm font-medium text-gray-900 mb-2">
                    Kepekatan Matcha (Opsional)
                </label>
                
                <select name="kepekatan_id" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all">
                    <option value="">-- Pilih Kepekatan Matcha (Opsional) --</option>
                    @foreach($kepekatan as $kp)
                    <option value="{{ $kp->id }}">{{ $kp->nama_kepekatan }} - Stok: {{ $kp->stok }}</option>
                    @endforeach
                </select>
            </div>
            @endif

            @if(isset($es_batu) && $es_batu->count() > 0)
            <div>
                <label class="block text-sm font-medium text-gray-900 mb-2">
                    Level Es Batu (Opsional)
                </label>
                
                <select name="es_batu_id" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all">
                    <option value="">-- Pilih Level Es Batu (Opsional) --</option>
                    @foreach($es_batu as $es)
                    <option value="{{ $es->id }}">{{ $es->nama_es }}</option>
                    @endforeach
                </select>
            </div>
            @endif

            <div>
                <label class="block text-sm font-medium text-gray-900 mb-2">
                    Tambahkan Topping (Opsional - Bisa pilih lebih dari 1)
                </label>
                
                @if(isset($topping) && $topping->count() > 0)
                    <div class="border-2 border-gray-300 rounded-lg p-4 max-h-60 overflow-y-auto">
                        @foreach($topping as $t)
                        <label class="flex items-center p-3 hover:bg-gray-50 rounded-lg cursor-pointer transition-colors mb-2">
                            <input type="checkbox" 
                                   name="topping[]" 
                                   value="{{ $t->id }}" 
                                   class="w-5 h-5 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500">
                            <div class="flex items-center justify-between w-full ml-3">
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $t->nama_topping }}</p>
                                    <p class="text-xs text-gray-500">Stok: {{ $t->stok }}</p>
                                </div>
                                <p class="font-bold text-emerald-600">
                                    +Rp {{ number_format($t->harga, 0, ',', '.') }}
                                </p>
                            </div>
                        </label>
                        @endforeach
                    </div>
                    <p class="text-xs text-gray-500 mt-2">💡 Tip: Anda bisa memilih lebih dari satu topping</p>
                @else
                    <div class="border-2 border-gray-300 rounded-lg p-4 bg-gray-50 text-center">
                        <p class="text-gray-500">Tidak ada topping tersedia saat ini</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="flex space-x-4">
        <a href="{{ route('karyawan.menu.minuman') }}" 
           class="flex-1 px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors text-center font-medium">
            Batal
        </a>
        <button type="submit" 
                class="flex-1 px-6 py-3 bg-emerald-500 text-white rounded-lg hover:bg-emerald-600 transition-colors font-medium">
            ✓ Tambah ke Keranjang
        </button>
    </div>
</form>

@endsection

@push('styles')
<style>
    select:focus, input:focus {
        outline: none;
    }
    
    .stats-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
</style>
@endpush