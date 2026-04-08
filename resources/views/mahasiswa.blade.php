@extends('master')

@section('judul', 'Data Mahasiswa')

@section('konten')
<h1>Belajar HTML dan PHP Parsing Data</h1>
<p>Nama : {{ $nama }}</p>

@if(isset($makul))
<h2>Matakuliah yang diambil</h2>
<ul>
    @foreach($makul as $matakuliah)
    <li>{{ $matakuliah }}</li>
    @endforeach
</ul>
@endif
@endsection