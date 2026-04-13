<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    public function form()
    {
        return view('formhotel');
    }

    public function hasil(Request $request)
    {
        $nama_tamu = $request->input('nama_tamu');
        $jenis_kamar = $request->input('jenis_kamar');
        $jumlah_malam = (int) $request->input('jumlah_malam');
        $tanggal_checkin = $request->input('tanggal_checkin');

        $harga_kamar = [
            'Standard' => 300000,
            'Deluxe' => 500000,
            'Suite' => 800000,
        ];
        $harga_per_malam = $harga_kamar[$jenis_kamar] ?? 0;

        $subtotal = $harga_per_malam * $jumlah_malam;

        $is_weekend = Carbon::parse($tanggal_checkin)->isWeekend();
        $tambahan_weekend = $is_weekend ? ($subtotal * 0.10) : 0;

        $diskon_lama_inap = $jumlah_malam >= 3 ? ($subtotal * 0.08) : 0;

        $total_bayar = $subtotal + $tambahan_weekend - $diskon_lama_inap;

        return view('hasilhotel', compact(
            'nama_tamu',
            'jenis_kamar',
            'harga_per_malam',
            'jumlah_malam',
            'tanggal_checkin',
            'subtotal',
            'tambahan_weekend',
            'diskon_lama_inap',
            'total_bayar'
        ));
    }
}
