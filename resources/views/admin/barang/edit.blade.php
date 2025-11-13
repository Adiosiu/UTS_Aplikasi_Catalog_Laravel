@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
        Edit Barang: {{ $barang->nama_barang }}
    </h2>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg p-8">
            <h3 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6">Form Edit Barang</h3>

            <form action="{{ route('admin.barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT') {{-- PENTING: Gunakan method PUT/PATCH untuk update --}}

                <!-- Nama Barang -->
                <div>
                    <label for="nama_barang" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Barang</label>
                    <input type="text" name="nama_barang" id="nama_barang" 
                           value="{{ old('nama_barang', $barang->nama_barang) }}" required 
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    @error('nama_barang')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kode Barang -->
                <div>
                    <label for="kode_barang" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Kode Barang</label>
                    <input type="text" name="kode_barang" id="kode_barang" 
                           value="{{ old('kode_barang', $barang->kode_barang) }}" required 
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    @error('kode_barang')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Harga -->
                <div>
                    <label for="harga" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Harga (Rp)</label>
                    <input type="number" name="harga" id="harga" step="0.01" 
                           value="{{ old('harga', $barang->harga) }}" required 
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    @error('harga')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Stok dan Satuan (Side by Side) -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="stok" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Stok</label>
                        <input type="number" name="stok" id="stok" 
                               value="{{ old('stok', $barang->stok) }}" required 
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        @error('stok')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="satuan" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Satuan (e.g., Pcs, Unit, Meter)</label>
                        <input type="text" name="satuan" id="satuan" 
                               value="{{ old('satuan', $barang->satuan) }}" required 
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        @error('satuan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Gambar Saat Ini & Input Baru -->
                <div>
                    <label for="gambar" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Ganti Gambar Produk</label>
                    @if ($barang->gambar)
                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-2">Gambar saat ini:</p>
                        <img src="{{ asset($barang->gambar) }}" alt="Gambar {{ $barang->nama_barang }}" class="w-20 h-20 object-cover rounded mb-2">
                    @else
                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-2">Belum ada gambar.</p>
                    @endif
                    
                    <input type="file" name="gambar" id="gambar" 
                           class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    @error('gambar')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tombol Submit -->
                <div class="flex justify-end space-x-4">
                    <a href="{{ route('admin.barang') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg transition duration-150 shadow-md">
                        Batal
                    </a>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg transition duration-150 shadow-md">
                        Update Barang
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection