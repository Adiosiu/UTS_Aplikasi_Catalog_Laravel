@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-2xl font-bold mb-4">Tambah Barang</h1>

    <form action="{{ route('admin.barang.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-2">
            <label>Nama</label>
            <input type="text" name="nama" class="border p-2 w-full">
        </div>
        <div class="mb-2">
            <label>Harga</label>
            <input type="number" name="harga" class="border p-2 w-full">
        </div>
        <div class="mb-2">
            <label>Stok</label>
            <input type="number" name="stok" class="border p-2 w-full">
        </div>
        <div class="mb-2">
            <label>Gambar</label>
            <input type="file" name="gambar" class="border p-2 w-full">
        </div>
        <button class="bg-green-500 text-white px-4 py-2 rounded">Simpan</button>
    </form>
</div>
@endsection
