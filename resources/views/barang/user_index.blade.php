@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
        Daftar Barang
    </h2>
@endsection

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">
                <h3 class="text-lg font-semibold mb-4">Barang Tersedia</h3>
                @foreach ($barangs as $barang)
                    <div class="mb-2 border-b pb-2">
                        <strong>{{ $barang->nama_barang }}</strong> - Rp{{ number_format($barang->harga, 0, ',', '.') }}
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
