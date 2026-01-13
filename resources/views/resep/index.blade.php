<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Resep</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="fontawesome/css/all.css">
</head>

<body>

<div class="card">
    <a href="{{ route('dashboard') }}" class="btn btn-warning" style="float:right; margin-bottom:10px;">Kembali ke Dashboard</a>
    
    <h2>Daftar Resep Makanan Khas Banjar</h2>

    <a href="{{ route('resep.create') }}" class="btn btn-primary" style="margin-bottom: 15px;">
        + Tambah Resep
    </a>

    <div>
    <form method="GET" action="{{ route('resep.index') }}">

    <input type="text" name="nama" placeholder="Cari nama resep..." value="{{ request('nama') }}">

    <select name="kategori">
        <option value="">-- Semua Kategori --</option>
        <option value="Kue Tradisional" {{ request('kategori')=='Kue Tradisional'?'selected':'' }}>Kue Tradisional</option>
        <option value="Hidangan Utama" {{ request('kategori')=='Hidangan Utama'?'selected':'' }}>Hidangan Utama</option>
        <option value="Lauk" {{ request('kategori')=='Lauk'?'selected':'' }}>Lauk</option>
    </select>

    <button class="btn btn-primary">Filter</button>
    <a href="{{ route('resep.index') }}" class="btn btn-warning">Reset</a>
</form>
</div>

    <table class="table">
        <thead>
            <tr>
                <th>Nama Resep</th>
                <th>Kategori</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($resep as $r)
            <tr>
                <td>{{ $r->nama_resep }}</td>
                <td>{{ $r->kategori }}</td>
                <td class="aksi">
                    @if($r->gambar)
                        <img src="/gambar/{{ $r->gambar }}" width="80" style="border-radius: 8px;">
                    @else
                        <span style="color:#999;">Tidak ada gambar</span>
                    @endif
                </td>

                <td class="aksi">
                    <a href="{{ route('resep.show', $r->id) }}" class="btn btn-primary"><i class="fa-brands fa-periscope"></i>Detail</a>
                    <a href="{{ route('resep.edit', $r->id) }}" class="btn btn-warning"><i class="fa-solid fa-pen"></i>Edit</a>

                    <form action="{{ route('resep.destroy', $r->id) }}" 
                          method="POST" 
                          style="display:inline-block;"
                          onsubmit="return confirm('Hapus resep ini?')">

                        @csrf @method('DELETE')
                        <button class="btn btn-danger"><i class="fa-regular fa-trash-can"></i>Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>

    </table>
</div>

</body>
</html>
