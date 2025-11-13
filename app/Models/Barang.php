<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;
    
    // Karena nama tabel Anda adalah 'barangs', 
    // Laravel secara otomatis akan menggunakannya. 
    // Anda bisa menghapus protected $table jika tidak mau eksplisit.
    // Namun, kita pertahankan saja untuk memastikan.
    protected $table = 'barangs'; 
    
    protected $fillable = [
        'nama_barang',
        'kode_barang',
        'stok',
        'satuan',
        'harga',
        'gambar',
    ];
}