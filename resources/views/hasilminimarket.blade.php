<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Output Minimarket</title>
</head>

<body>
    <center>
        <h1>Hasil Perhitungan Minimarket</h1>
        <hr size="4" color="black" width="35%">

        <table cellpadding="2" cellspacing="0">
            <tr>
                <td>Nama Pelanggan</td>
                <td>:</td>
                <td>{{ $nama_pelanggan }}</td>
            </tr>
            <tr>
                <td>Nama Barang</td>
                <td>:</td>
                <td>{{ $nama_barang }}</td>
            </tr>
            <tr>
                <td>Harga Satuan</td>
                <td>:</td>
                <td>{{ number_format($harga_satuan, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Jumlah Beli</td>
                <td>:</td>
                <td>{{ $jumlah_beli }}</td>
            </tr>
            <tr>
                <td>Jenis Member</td>
                <td>:</td>
                <td>{{ $jenis_member }}</td>
            </tr>
            <tr>
                <td>Subtotal</td>
                <td>:</td>
                <td>{{ number_format($subtotal, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Diskon Member</td>
                <td>:</td>
                <td>{{ number_format($diskon_member, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Diskon Tambahan</td>
                <td>:</td>
                <td>{{ number_format($diskon_tambahan, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Total Diskon</td>
                <td>:</td>
                <td>{{ number_format($total_diskon, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Total Bayar</td>
                <td>:</td>
                <td>{{ number_format($total_bayar, 0, ',', '.') }}</td>
            </tr>
        </table>

        <p><a href="/formminimarket">-Kembali-</a></p>
        <hr width="35%">
    </center>
</body>

</html>
