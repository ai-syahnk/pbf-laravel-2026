<?php

namespace App\Http\Controllers;

class MahasiswaController extends Controller
{
    public function index()
    {
        $nama = 'Mas Wiyono';

        return view('mahasiswa', ['nama' => $nama]);
    }

    // fungsi biodata
    public function biodata()
    {
        $nama = 'Mas Wiyono';
        $matakuliah = ['Pemrograman Berbasis Framework', 'Pemrograman Web', 'Basis Data', 'Algoritma dan Pemrograman'];

        return view('mahasiswa', ['nama' => $nama, 'makul' => $matakuliah]);
    }
}
