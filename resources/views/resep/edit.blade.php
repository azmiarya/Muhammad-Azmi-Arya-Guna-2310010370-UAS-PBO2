<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Resep</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="card">
    <h2>Edit Resep</h2>

    <form action="{{ route('resep.update', $resep->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Nama Resep:</label><br>
        <input type="text" name="nama_resep" value="{{ $resep->nama_resep }}" required><br><br>

        <label>Kategori:</label><br>
        <input type="text" name="kategori" value="{{ $resep->kategori }}" required><br><br>

        <label>Bahan:</label><br>
        <textarea name="bahan" rows="4" required>{{ $resep->bahan }}</textarea><br><br>

        <label>Cara Masak:</label><br>
        <textarea name="cara_masak" rows="5" required>{{ $resep->cara_masak }}</textarea><br><br>

        <label>Gambar Lama:</label><br>
        @if($resep->gambar)
            <img src="/gambar/{{ $resep->gambar }}" width="120" style="border-radius:6px;margin-bottom:10px;">
        @endif
        <br><br>

        <label>Gambar Baru:</label><br>
        <input type="file" name="gambar"><br><br>

        <button class="btn btn-primary" type="submit">Update</button>
        <a href="{{ route('resep.index') }}" class="btn btn-warning">Kembali</a>
    </form>
</div>

</body>
</html>
