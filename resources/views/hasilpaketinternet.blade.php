<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Output Paket Internet</title>
</head>

<body>
    <center>
        <h1>Output Paket Internet</h1>
        <hr size="4" color="black" width="35%">

        <table cellpadding="2" cellspacing="0">
            <tr>
                <td>Nama Pelanggan</td>
                <td>:</td>
                <td>{{ $nama_pelanggan }}</td>
            </tr>
            <tr>
                <td>Nomor HP</td>
                <td>:</td>
                <td>{{ $nomor_hp }}</td>
            </tr>
            <tr>
                <td>Paket Dipilih</td>
                <td>:</td>
                <td>{{ $paket_dipilih }}</td>
            </tr>
            <tr>
                <td>Harga Paket</td>
                <td>:</td>
                <td>Rp{{ number_format($harga_paket, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Jumlah Beli</td>
                <td>:</td>
                <td>{{ $jumlah_beli }}</td>
            </tr>
            <tr>
                <td>Subtotal</td>
                <td>:</td>
                <td>Rp{{ number_format($subtotal, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>PPN 11%</td>
                <td>:</td>
                <td>Rp{{ number_format($ppn, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Diskon</td>
                <td>:</td>
                <td>Rp{{ number_format($diskon, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Bonus Kuota</td>
                <td>:</td>
                <td>{{ $bonus_kuota }} GB</td>
            </tr>
            <tr>
                <td>Total Bayar</td>
                <td>:</td>
                <td>Rp{{ number_format($total_bayar, 0, ',', '.') }}</td>
            </tr>
        </table>

        <p><a href="/formpaketinternet">-Kembali-</a></p>
        <hr width="35%">
    </center>
</body>

</html>
