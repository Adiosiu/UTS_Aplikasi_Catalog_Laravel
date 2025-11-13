<!-- Menggunakan layout utama Anda -->
@extends('layouts.app')

<!-- Header dihilangkan agar halaman utama terlihat lebih bersih -->
@section('header')
    <!-- Header dikosongkan untuk tampilan katalog di halaman utama -->
@endsection

@section('content')
<div class="py-12 bg-white dark:bg-gray-900 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Bagian Judul dan Pencarian -->
        <div class="mb-8 flex flex-col md:flex-row justify-between items-center">
            
            <div class="p-4 text-left md:p-0">
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Koleksi Terbaru Kami</h1>
            </div>

            <!-- FORM PENCARIAN -->
            <form action="{{ route('dashboard') }}" method="GET" class="w-full md:w-auto md:max-w-sm">
                <div class="relative flex items-center">
                    <!-- Input Pencarian -->
                    <input type="search" 
                           name="q" 
                           placeholder="Cari produk..." 
                           value="{{ request('q') }}"
                           class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-700 dark:text-gray-200 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-lg shadow-sm pl-4 pr-10 py-2 transition duration-150">
                    
                    <!-- Tombol / Ikon Pencarian -->
                    <button type="submit" class="absolute right-0 top-0 mt-2 mr-3 text-gray-500 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </button>
                    
                    <!-- Tombol Reset (Hanya muncul jika ada query) -->
                    @if (request('q'))
                        <a href="{{ route('dashboard') }}" class="absolute right-0 top-0 mt-[2.7rem] mr-3 text-sm text-red-500 hover:text-red-700">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
        
        <!-- Pesan Hasil Pencarian (Jika ada query) -->
        @if (request('q'))
            <div class="mb-6 text-gray-700 dark:text-gray-300">
                Menampilkan hasil untuk: "<strong class="text-indigo-600 dark:text-indigo-400">{{ request('q') }}</strong>" ({{ $barangs->count() }} item ditemukan)
            </div>
        @endif

        <!-- Tampilan Produk dalam format grid yang cantik -->
        <!-- Grid diatur 2 (hp), 3 (tablet), dan 4 (desktop) -->
        <div class="grid grid-cols-2 gap-x-4 gap-y-8 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-4">
            
            @forelse ($barangs as $barang)
                {{-- KARTU PRODUK MINIMALIS (4 ITEM BERDERET) --}}
                <div class="group relative bg-white dark:bg-gray-900 overflow-hidden">
                    
                    <!-- Area Gambar Produk (Tinggi Ditetapkan menjadi H-56 / 224px, paling ringkas) -->
                    <div class="relative w-full h-56 bg-gray-100 dark:bg-gray-700 overflow-hidden">
                        @if ($barang->gambar)
                            <!-- Gambar (object-cover untuk mengisi area) -->
                            <img src="{{ asset($barang->gambar) }}" alt="{{ $barang->nama_barang }}" class="w-full h-full object-cover transition duration-500 ease-in-out group-hover:opacity-75">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-500 dark:text-gray-400 text-sm">
                                Gambar Tidak Tersedia
                            </div>
                        @endif
                        
                        <!-- Badge Penjualan Terbaik (Hitam) -->
                        <span class="absolute top-3 left-3 bg-black text-white text-xs font-semibold px-3 py-1 uppercase rounded-sm shadow-md">
                            Penjualan Terbaik
                        </span>

                        <!-- Badge Stok -->
                        @if ($barang->stok > 0)
                            <span class="absolute bottom-3 right-3 bg-green-500 text-white text-xs font-semibold px-2 py-0.5 rounded-md">
                                In Stock
                            </span>
                        @else
                            <span class="absolute bottom-3 right-3 bg-red-600 text-white text-xs font-semibold px-2 py-0.5 rounded-md">
                                Sold Out
                            </span>
                        @endif
                    </div>

                    <!-- Area Detail Produk (Minimalis) -->
                    <div class="mt-2">
                        <!-- Judul Produk -->
                        <h3 class="text-sm font-medium text-gray-700 dark:text-gray-200 truncate" title="{{ $barang->nama_barang }}">
                            {{ $barang->nama_barang }}
                        </h3>
                        
                        <!-- Harga -->
                        <p class="mt-0.5 text-base font-semibold text-gray-900 dark:text-white">
                            Rp {{ number_format($barang->harga, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            @empty
                <!-- Tampilan jika tidak ada barang -->
                <div class="col-span-full text-center p-10 bg-gray-50 dark:bg-gray-800 rounded-lg shadow-md">
                    @if (request('q'))
                        <p class="text-2xl text-gray-700 dark:text-gray-300">Maaf, barang dengan kata kunci "{{ request('q') }}" tidak ditemukan.</p>
                        <a href="{{ route('dashboard') }}" class="mt-4 inline-block text-indigo-600 dark:text-indigo-400 hover:underline">Tampilkan semua produk</a>
                    @else
                        <p class="text-2xl text-gray-700 dark:text-gray-300">Oops! Katalog barang sedang kosong.</p>
                        <p class="text-gray-500 dark:text-gray-400 mt-2">Silakan cek lagi nanti atau hubungi administrator.</p>
                    @endif
                </div>
            @endforelse
            
        </div>
    </div>
</div>
@endsection