<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PesanTiketController extends Controller
{
    public function form()
    {
        return view('formpesantiket');
    }

    public function hasil(Request $request)
    {
        $nama_penumpang = $request->input('nama_penumpang');
        $alamat_penumpang = $request->input('alamat_penumpang');
        $kota_tujuan = $request->input('kota_tujuan');
        $jumlah_beli = max(1, (int) $request->input('jumlah_beli', 1));

        $daftarHarga = [
            'Solo' => 450000,
            'Semarang' => 350000,
            'Yogyakarta' => 400000,
            'Jakarta' => 550000,
        ];

        $harga = $daftarHarga[$kota_tujuan] ?? 0;
        $total_harga = $harga * $jumlah_beli;
        $diskon = $jumlah_beli >= 3 ? (int) ($total_harga * 0.1) : 0;
        $total_bayar = $total_harga - $diskon;

        return view('hasilpesantiket', compact(
            'nama_penumpang',
            'alamat_penumpang',
            'kota_tujuan',
            'jumlah_beli',
            'harga',
            'diskon',
            'total_harga',
            'total_bayar'
        ));
    }
}
