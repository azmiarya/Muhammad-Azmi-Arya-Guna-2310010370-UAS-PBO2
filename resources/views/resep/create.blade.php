<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Resep Baru</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <div class="card">
        <h2>Tambah Resep Baru</h2>

        <form action="{{ route('resep.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <label>Nama Resep:</label><br>
            <input type="text" name="nama_resep" required><br><br>

            <label>Kategori:</label><br>
            <input type="text" name="kategori" required><br><br>

            <label>Bahan:</label><br>
            <textarea name="bahan" rows="4" required></textarea><br><br>

            <label>Cara Masak:</label><br>
            <textarea name="cara_masak" rows="5" required></textarea><br><br>

            <label>Gambar:</label><br>
            <input type="file" name="gambar"><br><br>

            <input type="hidden" name="daerah" value="{{ request('daerah') }}">

            <button class="btn btn-primary" type="submit">Simpan</button>
            <a href="{{ route('resep.index') }}" class="btn btn-warning">Kembali</a>
        </form>
    </div>

</body>

</html>