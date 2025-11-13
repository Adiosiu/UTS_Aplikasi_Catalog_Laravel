@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-2xl font-bold mb-4">Edit Barang</h1>

    <form action="{{ route('admin.barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-2">
            <label>Nama</label>
            <input type="text" name="nama" value="{{ $barang->nama }}" class="border p-2 w-full">
        </div>
        <div class="mb-2">
            <label>Harga</label>
            <input type="number" name="harga" value="{{ $barang->harga }}" class="border p-2 w-full">
        </div>
        <div class="mb-2">
            <label>Stok</label>
            <input type="number" name="stok" value="{{ $barang->stok }}" class="border p-2 w-full">
        </div>
        <div class="mb-2">
            <label>Gambar</label>
            @if ($barang->gambar)
                <img src="{{ asset('storage/'.$barang->gambar) }}" alt="" width="80">
            @endif
            <input type="file" name="gambar" class="border p-2 w-full">
        </div>
        <button class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
    </form>
</div>
@endsection
