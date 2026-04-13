<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Output Pemesanan Hotel</title>
</head>

<body>
    <center>
        <h1>Hasil Perhitungan Pemesanan Hotel</h1>
        <hr size="4" color="black" width="45%">

        <table cellpadding="2" cellspacing="0">
            <tr>
                <td>Nama Tamu</td>
                <td>:</td>
                <td>{{ $nama_tamu }}</td>
            </tr>
            <tr>
                <td>Jenis Kamar</td>
                <td>:</td>
                <td>{{ $jenis_kamar }}</td>
            </tr>
            <tr>
                <td>Harga per Malam</td>
                <td>:</td>
                <td>Rp{{ number_format($harga_per_malam, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Jumlah Malam</td>
                <td>:</td>
                <td>{{ $jumlah_malam }}</td>
            </tr>
            <tr>
                <td>Tanggal Check-in</td>
                <td>:</td>
                <td>{{ \Carbon\Carbon::parse($tanggal_checkin)->format('d-m-Y') }}</td>
            </tr>
            <tr>
                <td>Subtotal</td>
                <td>:</td>
                <td>Rp{{ number_format($subtotal, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Tambahan Weekend</td>
                <td>:</td>
                <td>Rp{{ number_format($tambahan_weekend, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Diskon Lama Inap</td>
                <td>:</td>
                <td>Rp{{ number_format($diskon_lama_inap, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Total Bayar</td>
                <td>:</td>
                <td>Rp{{ number_format($total_bayar, 0, ',', '.') }}</td>
            </tr>
        </table>

        <p><a href="/formhotel">-Kembali-</a></p>
        <hr width="45%">
    </center>
</body>

</html>
