@extends('master')

@section('judul', 'Biodata Mahasiswa')

@section('konten')
<h1>Biodata Mahasiswa</h1>
<p>Nama : {{ $nama }}</p>
<h2>Mata Kuliah</h2>
<ul>
    @foreach($makul as $matakuliah)
    <li>{{ $matakuliah }}</li>
    @endforeach
</ul>
@endsection