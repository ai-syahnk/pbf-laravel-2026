<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Biodata Mahasiswa</title>
</head>

<body>
    <h1>Biodata Mahasiswa</h1>
    <p>Nama : {{ $nama }}</p>
    <h2>Mata Kuliah</h2>
    <ul>
        @foreach($makul as $matakuliah)
        <li>{{ $matakuliah }}</li>
        @endforeach
    </ul>
</body>

</html>