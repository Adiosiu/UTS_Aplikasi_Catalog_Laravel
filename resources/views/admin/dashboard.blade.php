@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
        Dashboard Admin
    </h2>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg p-6">
            <h3 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6">Selamat Datang di Panel Admin</h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                {{-- KOTAK AKSES MANAJEMEN BARANG --}}
                <a href="{{ route('admin.barang') }}" class="block p-6 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg shadow-lg transition duration-200 transform hover:scale-105">
                    <h4 class="text-xl font-bold mb-2">Kelola Barang</h4>
                    <p>Tambah, Edit, dan Hapus data produk katalog Anda.</p>
                </a>
                
                

            </div>
        </div>
    </div>
</div>
@endsection