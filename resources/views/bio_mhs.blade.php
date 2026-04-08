@extends('master')

@section('judul', 'Bio Mahasiswa')

@section('konten')
<table border="1">
    <tr>
        <td colspan="3" align="center"><b>Biodata Mahasiswa</b></td>
    </tr>
    <tr>
        <td>NIM</td>
        <td>:</td>
        <td>11105601</td>
    </tr>
    <tr>
        <td>Nama</td>
        <td>:</td>
        <td>Bang Raje</td>
    </tr>
    <tr>
        <td>Jenis Kelamin</td>
        <td>:</td>
        <td>Laki-Laki/<del>Perempuan</del></td>
    </tr>
    <tr>
        <td>Jurusan</td>
        <td>:</td>
        <td>Sistem Informasi Akuntansi, <del>Sistem Informasi, Ilmu Komputer</del> <br>Universitas BSI Pontianak</td>
    </tr>
    <tr>
        <td>Alamat</td>
        <td>:</td>
        <td>Subi, Indonesia</td>
    </tr>
    <tr>
        <td>Hobi</td>
        <td>:</td>
        <td>
            <ul>
                <li>Ngoding</li>
                <li>Ngopi</li>
                <li>Berenang</li>
            </ul>
        </td>
    </tr>
</table>
@endsection