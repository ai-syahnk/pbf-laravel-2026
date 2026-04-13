<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GajiController extends Controller
{
    public function form()
    {
        return view('formgaji');
    }

    public function hasil(Request $request)
    {
        $nip            = $request->input('nip');
        $nama_karyawan  = $request->input('nama_karyawan');
        $jabatan        = $request->input('jabatan');
        $jam_lembur     = $request->input('jam_lembur');
        $hari_absen     = $request->input('hari_absen');

        if ($jabatan === 'Manager') {
            $gaji_pokok           = 7000000;
            $upah_lembur_per_jam  = 60000;
        } elseif ($jabatan === 'Supervisor') {
            $gaji_pokok           = 5000000;
            $upah_lembur_per_jam  = 40000;
        } else {
            $gaji_pokok           = 3000000;
            $upah_lembur_per_jam  = 25000;
        }

        $total_upah_lembur   = $jam_lembur * $upah_lembur_per_jam;
        $total_potongan_absen = $hari_absen * 50000;
        $total_gaji_bersih   = $gaji_pokok + $total_upah_lembur - $total_potongan_absen;

        if ($total_gaji_bersih < 0) {
            $total_gaji_bersih = 0;
        }

        return view('hasilgaji', compact(
            'nip',
            'nama_karyawan',
            'jabatan',
            'gaji_pokok',
            'jam_lembur',
            'upah_lembur_per_jam',
            'total_upah_lembur',
            'hari_absen',
            'total_potongan_absen',
            'total_gaji_bersih'
        ));
    }
}
