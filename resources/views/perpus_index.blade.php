<!DOCTYPE html>
<html>
<head>
    <title>Daftar Koleksi Buku</title>
</head>
<body>
    <h1>Daftar Koleksi Buku</h1>
    <ul>
        {{-- 3. Tampilkan judul buku menggunakan @foreach --}}
        @foreach($data_buku as $buku)
            <li>{{ $buku }}</li>
        @endforeach
    </ul>
</body>
</html>