<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Tampilkan dashboard admin
     */
    public function index()
    {
        // Ambil semua data barang
        $barangs = Barang::all();

        // Tampilkan ke view admin.dashboard
        return view('admin.dashboard', compact('barangs'));
    }
}
