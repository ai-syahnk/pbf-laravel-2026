<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Materi Parsing Data</title>
</head>

<body>
    <h1>Belajar html dan php parsing data</h1>
    <p>Nama : {{ $nama }}</p>
    <h2>Matakuliah yang diambil</h2>
    <ul>
        @foreach($makul as $matakuliah)
        <li>{{ $matakuliah }}</li>
        @endforeach
    </ul>
</body>

</html>