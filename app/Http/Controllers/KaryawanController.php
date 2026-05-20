<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KaryawanController extends Controller
{
    public function index()
    {
        // $karyawan = DB::table('karyawan')->get();

        // buat data dummy karyawan
        // karyawan_id, nama, jabatan, umur, alamat
        $karyawan = [
            (object)['karyawan_id' => 1, 'nama' => 'Andi', 'jabatan' => 'Manager', 'umur' => 35, 'alamat' => 'Jakarta'],
            (object)['karyawan_id' => 2, 'nama' => 'Budi', 'jabatan' => 'Staff', 'umur' => 28, 'alamat' => 'Bandung'],
            (object)['karyawan_id' => 3, 'nama' => 'Citra', 'jabatan' => 'Supervisor', 'umur' => 30, 'alamat' => 'Surabaya'],
            (object)['karyawan_id' => 4, 'nama' => 'Dewi', 'jabatan' => 'Staff', 'umur' => 25, 'alamat' => 'Medan'],
            (object)['karyawan_id' => 5, 'nama' => 'Eko', 'jabatan' => 'Manager', 'umur' => 40, 'alamat' => 'Yogyakarta'],
        ];
        return view('karyawan.index', ['karyawan' => $karyawan]);
    }
}
