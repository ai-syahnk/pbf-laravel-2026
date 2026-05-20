<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Data Karyawan</title>

    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body align="center">
    <table align="center" width="50%">
        <tr>
            <td><h2>Data Karyawan Toko PNC Mart</h2></td>
        </tr>
        <tr>
            <td>Jl. Dr. Soetomo No. 1, Cilacap Selatan</td>
        </tr>
        <tr>
            <td>
                <a href="/karyawan/tambah"><b align="center">Tambah Data</b></a>
            </td>
        </tr>
    </table>
    <br>
    <table border="1" align="center">
        <tr>
            <th>Nama</th>
            <th>Jabatan</th>
            <th>Umur</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
        @foreach ($karyawan as $k)
        <tr>
            <td>{{ $k->nama }}</td>
            <td>{{ $k->jabatan }}</td>
            <td>{{ $k->umur }}</td>
            <td>{{ $k->alamat }}</td>
            <td>
                <a href="/karyawan/edit/{{ $k->karyawan_id }}">Edit</a>
                <a href="/karyawan/hapus/{{ $k->karyawan_id }}" onclick="return confirm('Apakah Anda yakin ingin menghapus karyawan ini?')">Hapus</a>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>