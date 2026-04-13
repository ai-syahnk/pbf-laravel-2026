<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pembayaran UKT</title>
</head>

<body>
    <h1 align="center">Form Input Pembayaran UKT</h1>
    <hr size="4" color="black" width="40%">

    <center>
        <form action="/hasilukt" method="post">
            @csrf
            <table cellpadding="4" cellspacing="0">
                <tr>
                    <td>NIM</td>
                    <td>:</td>
                    <td><input type="text" name="nim" size="30" required autofocus></td>
                </tr>
                <tr>
                    <td>Nama Mahasiswa</td>
                    <td>:</td>
                    <td><input type="text" name="nama_mahasiswa" size="30" required></td>
                </tr>
                <tr>
                    <td>Program Studi</td>
                    <td>:</td>
                    <td><input type="text" name="program_studi" size="30" required></td>
                </tr>
                <tr>
                    <td>Semester</td>
                    <td>:</td>
                    <td><input type="number" name="semester" min="1" value="1" required></td>
                </tr>
                <tr>
                    <td>Nominal UKT</td>
                    <td>:</td>
                    <td><input type="number" name="nominal_ukt" min="0" value="0" required></td>
                </tr>
                <tr>
                    <td>Jumlah Hari Keterlambatan</td>
                    <td>:</td>
                    <td><input type="number" name="hari_keterlambatan" min="0" value="0" required></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td>
                        <button type="submit">Proses</button>
                        <button type="reset">Reset</button>
                    </td>
                </tr>
            </table>
        </form>
        <hr width="40%">
    </center>
</body>

</html>
