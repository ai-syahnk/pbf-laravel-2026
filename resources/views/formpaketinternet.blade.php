<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Paket Internet</title>
</head>

<body>
    <h1 align="center">Form Input Paket Internet</h1>
    <hr size="4" color="black" width="35%">

    <center>
        <form action="/hasilpaketinternet" method="post">
            @csrf
            <table cellpadding="4" cellspacing="0">
                <tr>
                    <td>Nama Pelanggan</td>
                    <td>:</td>
                    <td><input type="text" name="nama_pelanggan" size="30" required autofocus></td>
                </tr>
                <tr>
                    <td>Nomor HP</td>
                    <td>:</td>
                    <td><input type="text" name="nomor_hp" size="30" required></td>
                </tr>
                <tr>
                    <td>Pilihan Paket</td>
                    <td>:</td>
                    <td>
                        <select name="paket_dipilih" required>
                            <option value="10GB" selected>10GB</option>
                            <option value="25GB">25GB</option>
                            <option value="50GB">50GB</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Jumlah Beli</td>
                    <td>:</td>
                    <td><input type="number" name="jumlah_beli" min="1" value="1" required></td>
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
