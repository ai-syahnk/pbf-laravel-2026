<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pemesanan Tiket</title>
</head>

<body>
    <center>
        <h1>Data Pemesanan Tiket</h1>
        <hr size="4" color="black" width="30%">
        <table cellpadding="2" cellspacing="0">
            <tr>
                <td>Nama Penumpang</td>
                <td>:</td>
                <td>{{ $nama_penumpang }}</td>
            </tr>
            <tr>
                <td>Alamat Penumpang</td>
                <td>:</td>
                <td>{{ $alamat_penumpang }}</td>
            </tr>
            <tr>
                <td>Kota Tujuan</td>
                <td>:</td>
                <td>{{ $kota_tujuan }}</td>
            </tr>
            <tr>
                <td>Jumlah Beli</td>
                <td>:</td>
                <td>{{ $jumlah_beli }}</td>
            </tr>
            <tr>
                <td>Harga</td>
                <td>:</td>
                <td>{{ number_format($harga, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Diskon</td>
                <td>:</td>
                <td>{{ number_format($diskon, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Total Harga</td>
                <td>:</td>
                <td>{{ number_format($total_harga, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Total Bayar</td>
                <td>:</td>
                <td>{{ number_format($total_bayar, 0, ',', '.') }}</td>
            </tr>
        </table>

        <p><a href="/formpesantiket">-Kembali-</a></p>
        <hr width="30%">
    </center>
</body>

</html>