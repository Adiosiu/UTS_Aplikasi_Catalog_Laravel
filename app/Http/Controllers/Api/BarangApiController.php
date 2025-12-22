<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BarangApiController extends Controller
{
    // Lihat semua barang (User & Admin)
    public function index(Request $request)
    {
        $query = $request->input('q');
        $barangs = Barang::when($query, function ($q) use ($query) {
            $q->where('nama_barang', 'like', "%$query%")
              ->orWhere('kode_barang', 'like', "%$query%");
        })->orderBy('id', 'desc')->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar Barang',
            'data'    => $barangs
        ], 200);
    }

    // Tambah Barang (Admin Only)
    

    // Detail Barang
    public function show($id)
    {
        $barang = Barang::find($id);
        if (!$barang) return response()->json(['message' => 'Data tidak ditemukan'], 404);
        
        return response()->json(['success' => true, 'data' => $barang], 200);
    }
    

    // Update & Delete silakan tambahkan logic dari BarangController Anda dengan return response()->json()

    public function store(Request $request)
    {
        // 1. Tambahkan 'satuan' ke validasi agar tidak kosong
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kode_barang' => 'required|string|unique:barangs,kode_barang',
            'stok'        => 'required|integer|min:0',
            'satuan'      => 'required|string|max:50', // Tambahkan ini
            'harga'       => 'required|numeric|min:0',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // 2. Pastikan 'satuan' ikut diambil dari request
        $data = $request->only(['nama_barang', 'kode_barang', 'stok', 'satuan', 'harga']);

        // 3. Handle Upload Gambar
        if ($request->hasFile('gambar')) {
            $image = $request->file('gambar');
            $filename = time() . '-' . $request->kode_barang . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/barang'), $filename);
            $data['gambar'] = 'uploads/barang/' . $filename;
        }

        // 4. Simpan ke Database
        $barang = Barang::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Barang berhasil ditambah ke Inventory barang',
            'data'    => $barang
        ], 201);
    }
    public function update(Request $request, $id)
{
    $barang = Barang::find($id);

    if (!$barang) {
        return response()->json(['message' => 'Barang tidak ditemukan'], 404);
    }

    // 1. Validasi
    $request->validate([
        'nama_barang' => 'required|string|max:255',
        'kode_barang' => 'required|string|max:20|unique:barangs,kode_barang,' . $id, 
        'stok'        => 'required|integer|min:0',
        'satuan'      => 'required|string|max:50',
        'harga'       => 'required|numeric|min:0',
        'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $data = $request->only(['nama_barang', 'kode_barang', 'stok', 'satuan', 'harga']);

    // 2. Handle Update Gambar
    if ($request->hasFile('gambar')) {
        // Hapus gambar lama jika ada
        if ($barang->gambar && File::exists(public_path($barang->gambar))) {
            File::delete(public_path($barang->gambar));
        }

        $image = $request->file('gambar');
        $filename = time() . '-' . $data['kode_barang'] . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('uploads/barang'), $filename);
        $data['gambar'] = 'uploads/barang/' . $filename;
    }

    // 3. Update ke Database
    $barang->update($data);

    return response()->json([
        'success' => true,
        'message' => 'Data Barang berhasil diupdate!',
        'data'    => $barang
    ], 200);
}


    // DELETE - Hapus Barang (Admin Only)
    public function destroy($id)
    {
        $barang = Barang::find($id);

        // 1. Cek apakah barang ada
        if (!$barang) {
            return response()->json([
                'success' => false,
                'message' => 'Data barang tidak ditemukan'
            ], 404);
        }

        // 2. Hapus Gambar Fisik dari folder uploads jika ada
        if ($barang->gambar && File::exists(public_path($barang->gambar))) {
            File::delete(public_path($barang->gambar));
        }

        // 3. Hapus Record dari Database
        $barang->delete();

        return response()->json([
            'success' => true,
            'message' => 'Barang ' . $barang->nama_barang . ' berhasil dihapus dari inventory.'
        ], 200);
    }
}