<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class BelajarController2 extends Controller{

    public function index() {
        return view('formulirpendaftaran');
    }

    public function hasil(Request $request) {
        $nama = $request->input('nama');
        $tempatlahir = $request->input('tmptlhr');
        $tgllahir = $request->input('tgllhr');
        $jeniskelamin = $request->input('jk');
        $nohp = $request->input('nohp');
        $alamat = $request->input('almt');
        $jurusan = $request->input('jurusan');
        $jalur = $request->input('jalur');
        $ukt = $request->input('ukt');
        $ipi = $request->input('ipi');
        $metode = $request->input('metode');
        $tglbyr = $request->input('tglbyr');

        if ($jalur=='mandiri') {
            $biaya="UKT:$ukt<br>IPI:$ipi";
        } else {
            $biaya="UKT:$ukt";
        }

        return "<h2> Data Pendaftaran Perkuliahan </h2><br>
        Nama: $nama <br>Tempat Lahir: $tempatlahir <br>Tanggal Lahir: $tgllahir <br>Jenis Kelamin: $jeniskelamin <br>
        No HP: $nohp <br> Alamat: $alamat <br>Jurusan: $jurusan<br>Jalur: $jalur <br>$biaya <br>Metode Bayar: $metode <br>Tanggal Bayar: $tglbyr <br>
        <a href='/formulir'>Kembali</a>";
    }
}