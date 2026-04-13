<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MinimarketController extends Controller
{
    public function form()
    {
        return view('formminimarket');
    }

    public function hasil(Request $request)
    {
        $nama_pelanggan = $request->input('nama_pelanggan');
        $nama_barang = $request->input('nama_barang');
        $harga_satuan = $request->input('harga_satuan');
        $jumlah_beli = $request->input('jumlah_beli', 1);
        $jenis_member = $request->input('jenis_member', 'Silver');

        $diskonMember = [
            'Silver' => 0.05,
            'Gold' => 0.10,
            'Platinum' => 0.15,
        ];

        $subtotal = $harga_satuan * $jumlah_beli;
        $persen_diskon_member = $diskonMember[$jenis_member] ?? 0;
        $diskon_member = $subtotal * $persen_diskon_member;
        $diskon_tambahan = $jumlah_beli >= 10 ? ($subtotal * 0.05) : 0;
        $total_diskon = $diskon_member + $diskon_tambahan;
        $total_bayar = $subtotal - $total_diskon;

        return view('hasilminimarket', compact(
            'nama_pelanggan',
            'nama_barang',
            'harga_satuan',
            'jumlah_beli',
            'jenis_member',
            'subtotal',
            'diskon_member',
            'diskon_tambahan',
            'total_diskon',
            'total_bayar'
        ));
    }
}
