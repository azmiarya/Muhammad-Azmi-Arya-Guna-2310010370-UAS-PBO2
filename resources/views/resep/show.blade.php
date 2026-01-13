<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Resep</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="card resep-container">

    <h2>{{ $resep->nama_resep }}</h2>

    <p><strong>Kategori:</strong> {{ $resep->kategori }}</p>

    @if($resep->gambar)
        <img src="/gambar/{{ $resep->gambar }}" width="250" style="border-radius:10px; margin-bottom:15px;">
    @endif

    <h3>Bahan:</h3>
    <div class="card" style="background:#f8fafc;">
        {!! nl2br(e($resep->bahan)) !!}
    </div>

    <h3>Cara Memasak:</h3>
    <ol class="cara-masak-list">
        @foreach(explode("\n", $resep->cara_masak) as $langkah)
            @if(trim($langkah) !== "")
                <li>{{ $langkah }}</li>
            @endif
        @endforeach
    </ol>

    <br>

</div>

<div style="display:flex; justify-content:space-between; margin-bottom:15px;">
    <a href="{{ route('resep.index') }}" class="btn btn-warning">⬅ Kembali</a>
    <button onclick="window.print()" class="btn btn-primary">🖨 Cetak Resep</button>
</div>


</body>
</html>
