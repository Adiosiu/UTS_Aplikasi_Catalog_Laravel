<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File; // Untuk menghapus file lama

class BarangController extends Controller
{
    // READ - Halaman Katalog (User)
    public function userIndex(Request $request)
    {
        // Ambil query pencarian dari request
        $query = $request->input('q');

        // Mulai query Eloquent
        $barangs = Barang::query();

        // Jika ada query pencarian (q), terapkan filter
        if ($query) {
            $barangs->where('nama_barang', 'like', '%' . $query . '%')
                    ->orWhere('kode_barang', 'like', '%' . $query . '%');
        }

        // Ambil semua hasil yang difilter
        // Diurutkan berdasarkan ID terbaru
        $barangs = $barangs->orderBy('id', 'desc')->get();

        // Menggunakan dashboard untuk tampilan katalog, sertakan juga query pencarian
        return view('dashboard', compact('barangs', 'query')); 
    }

    // READ - Halaman Index Admin
    public function index()
    {
        // Ambil semua barang, diurutkan berdasarkan ID terbaru
        $barangs = Barang::orderBy('id', 'desc')->get();
        return view('admin.barang.index', compact('barangs'));
    }
    
    // CREATE - Tampilkan Form Tambah
    public function create()
    {
        return view('admin.barang.create');
    }

    // CREATE - Proses Simpan Data Baru
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kode_barang' => 'required|string|unique:barangs,kode_barang|max:20', // Harus unik di tabel barangs
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'harga' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // 2. Siapkan Data
        $data = $request->only(['nama_barang', 'kode_barang', 'stok', 'satuan', 'harga']);

        // 3. Handle Upload Gambar
        if ($request->hasFile('gambar')) {
            $image = $request->file('gambar');
            $filename = time() . '-' . $data['kode_barang'] . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/barang'), $filename);
            $data['gambar'] = 'uploads/barang/' . $filename;
        }

        // 4. Simpan ke Database
        Barang::create($data);

        return redirect()->route('admin.barang')->with('success', 'Barang berhasil ditambahkan!');
    }

    // UPDATE - Tampilkan Form Edit
    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('admin.barang.edit', compact('barang'));
    }

    // UPDATE - Proses Perbarui Data
    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        // 1. Validasi Input
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            // Pastikan kode_barang unik, kecuali untuk barang ini sendiri
            'kode_barang' => 'required|string|max:20|unique:barangs,kode_barang,' . $id, 
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'harga' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // 2. Siapkan Data
        $data = $request->only(['nama_barang', 'kode_barang', 'stok', 'satuan', 'harga']);

        // 3. Handle Update Gambar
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

        // 4. Perbarui Data
        $barang->update($data);

        return redirect()->route('admin.barang')->with('success', 'Barang berhasil diupdate!');
    }

    // DELETE - Hapus Data
    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);

        // 1. Hapus Gambar Fisik
        if ($barang->gambar && File::exists(public_path($barang->gambar))) {
            File::delete(public_path($barang->gambar));
        }

        // 2. Hapus Record Database
        $barang->delete();

        return redirect()->route('admin.barang')->with('success', 'Barang berhasil dihapus!');
    }
}