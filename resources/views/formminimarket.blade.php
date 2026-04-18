<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Minimarket</title>
</head>

<body>
    <h1 align="center">Form Input Minimarket</h1>
    <hr size="4" color="black" width="35%">

    <center>
        <form action="/hasilminimarket" method="post">
            @csrf
            <table cellpadding="4" cellspacing="0">
                <tr>
                    <td>Nama Pelanggan</td>
                    <td>:</td>
                    <td><input type="text" name="nama_pelanggan" size="30" required autofocus></td>
                </tr>
                <tr>
                    <td>Nama Barang</td>
                    <td>:</td>
                    <td><input type="text" name="nama_barang" size="30" required></td>
                </tr>
                <tr>
                    <td>Harga Satuan</td>
                    <td>:</td>
                    <td><input type="number" name="harga_satuan" min="0" value="0" required></td>
                </tr>
                <tr>
                    <td>Jumlah Beli</td>
                    <td>:</td>
                    <td><input type="number" name="jumlah_beli" min="1" value="1" required></td>
                </tr>
                <tr>
                    <td>Jenis Member</td>
                    <td>:</td>
                    <td>
                        <select name="jenis_member" required>
                            <option value="" selected>-Pilih Member-</option>
                            <option value="Silver">Silver</option>
                            <option value="Gold">Gold</option>
                            <option value="Platinum">Platinum</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td>
                        <button type="submit">Hitung</button>
                        <button type="reset">Reset</button>
                    </td>
                </tr>
            </table>
        </form>
        <hr width="35%">
    </center>
</body>

</html>
