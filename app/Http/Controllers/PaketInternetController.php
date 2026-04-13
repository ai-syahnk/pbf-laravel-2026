<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaketInternetController extends Controller
{
    public function form()
    {
        return view('formpaketinternet');
    }

    public function hasil(Request $request)
    {
        $nama_pelanggan = $request->input('nama_pelanggan');
        $nomor_hp = $request->input('nomor_hp');
        $paket_dipilih = $request->input('paket_dipilih');
        $jumlah_beli = $request->input('jumlah_beli');

        $daftarHarga = [
            '10GB' => 50000,
            '25GB' => 100000,
            '50GB' => 180000,
        ];

        $harga_paket = $daftarHarga[$paket_dipilih] ?? 0;
        $subtotal = $harga_paket * $jumlah_beli;
        $ppn = $subtotal * 0.11;
        $diskon = $jumlah_beli >= 3 ? ($subtotal * 0.07) : 0;

        $bonus_kuota = 0;
        if ($jumlah_beli >= 3) {
            $bonus_kuota = 5;
        } elseif ($jumlah_beli == 2) {
            $bonus_kuota = 2;
        }

        $total_bayar = $subtotal + $ppn - $diskon;

        return view('hasilpaketinternet', compact(
            'nama_pelanggan',
            'nomor_hp',
            'paket_dipilih',
            'harga_paket',
            'jumlah_beli',
            'subtotal',
            'ppn',
            'diskon',
            'bonus_kuota',
            'total_bayar'
        ));
    }
}
