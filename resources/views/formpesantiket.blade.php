<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pemesanan Tiket</title>
</head>

<body>
    <h1 align="center">Data Pemesanan Tiket</h1>
    <hr size="4" color="black" width="30%">
    <center>
        <form action="/hasilpesantiket" method="post">
            @csrf
            <table cellpadding="4" cellspacing="0">
                <tr>
                    <td>Masukkan Nama Penumpang</td>
                    <td>:</td>
                    <td><input type="text" name="nama_penumpang" size="30" autofocus></td>
                </tr>
                <tr>
                    <td>Alamat Penumpang</td>
                    <td>:</td>
                    <td><textarea name="alamat_penumpang" cols="30" rows="5"></textarea></td>
                </tr>
                <tr>
                    <td>Kota Tujuan</td>
                    <td>:</td>
                    <td>
                        <select name="kota_tujuan">
                            <option value="Solo" selected>Solo</option>
                            <option value="Yogyakarta">Yogyakarta</option>
                            <option value="Semarang">Semarang</option>
                            <option value="Jakarta">Jakarta</option>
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
                        <button type="submit">Pesan</button>
                        <button type="reset">Batal</button>
                    </td>
                </tr>
            </table>
        </form>
        <hr width="30%">
    </center>
</body>

</html>