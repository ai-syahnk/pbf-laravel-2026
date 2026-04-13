<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pemesanan Hotel</title>
</head>

<body>
    <h1 align="center">Form Input Pemesanan Hotel</h1>
    <hr size="4" color="black" width="40%">

    <center>
        <form action="/hasilhotel" method="post">
            @csrf
            <table cellpadding="4" cellspacing="0">
                <tr>
                    <td>Nama Tamu</td>
                    <td>:</td>
                    <td><input type="text" name="nama_tamu" size="30" required autofocus></td>
                </tr>
                <tr>
                    <td>Jenis Kamar</td>
                    <td>:</td>
                    <td>
                        <select name="jenis_kamar" required>
                            <option value="Standard">Standard</option>
                            <option value="Deluxe">Deluxe</option>
                            <option value="Suite">Suite</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Jumlah Malam</td>
                    <td>:</td>
                    <td><input type="number" name="jumlah_malam" min="1" value="1" required></td>
                </tr>
                <tr>
                    <td>Tanggal Check-in</td>
                    <td>:</td>
                    <td><input type="date" name="tanggal_checkin" required></td>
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
        <hr width="40%">
    </center>
</body>

</html>
