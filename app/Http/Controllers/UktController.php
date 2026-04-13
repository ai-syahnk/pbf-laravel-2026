<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UktController extends Controller
{
    public function form()
    {
        return view('formukt');
    }

    public function hasil(Request $request)
    {
        $nim = $request->input('nim');
        $nama_mahasiswa = $request->input('nama_mahasiswa');
        $program_studi = $request->input('program_studi');
        $semester = $request->input('semester');
        $nominal_ukt = $request->input('nominal_ukt');
        $hari_keterlambatan = $request->input('hari_keterlambatan');

        if ($hari_keterlambatan === 0) {
            $persentase_denda = 0;
        } elseif ($hari_keterlambatan <= 7) {
            $persentase_denda = 2;
        } elseif ($hari_keterlambatan <= 14) {
            $persentase_denda = 5;
        } else {
            $persentase_denda = 10;
        }

        $nominal_denda = ($persentase_denda / 100) * $nominal_ukt;
        $total_bayar = $nominal_ukt + $nominal_denda;
        $status_pembayaran = $hari_keterlambatan === 0
            ? 'Lunas Tepat Waktu'
            : 'Lunas Terlambat';

        return view('hasilukt', compact(
            'nim',
            'nama_mahasiswa',
            'program_studi',
            'semester',
            'nominal_ukt',
            'hari_keterlambatan',
            'persentase_denda',
            'nominal_denda',
            'status_pembayaran',
            'total_bayar'
        ));
    }
}
