<!DOCTYPE html>
<html>
<head>
    <title>Daftar Barang</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3f4f6; padding: 20px; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        th { background: #111827; color: white; }
        img { width: 80px; height: 80px; object-fit: cover; border-radius: 8px; }
        .btn { padding: 6px 12px; border: none; border-radius: 5px; cursor: pointer; }
        .btn-edit { background: #2563eb; color: white; }
        .btn-delete { background: #dc2626; color: white; }
        .btn-tambah { background: #111827; color: white; padding: 10px 15px; display: inline-block; border-radius: 6px; text-decoration: none; margin-bottom: 15px; }
    </style>
</head>
<body>

<h2>Daftar Barang Distro</h2>

<a href="{{ route('barang.create') }}" class="btn-tambah">+ Tambah Barang</a>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Nama Barang</th>
            <th>Kode</th>
            <th>Stok</th>
            <th>Satuan</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($barangs as $barang)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>
                @if($barang->gambar)
                    <img src="{{ asset('storage/'.$barang->gambar) }}" alt="Gambar Barang">
                @else
                    <span>-</span>
                @endif
            </td>
            <td>{{ $barang->nama_barang }}</td>
            <td>{{ $barang->kode_barang }}</td>
            <td>{{ $barang->stok }}</td>
            <td>{{ $barang->satuan }}</td>
            <td>Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
            <td>
                <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-edit">Edit</a>
                <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-delete" onclick="return confirm('Yakin hapus barang ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="8">Belum ada barang</td></tr>
        @endforelse
    </tbody>
</table>

</body>
</html>
