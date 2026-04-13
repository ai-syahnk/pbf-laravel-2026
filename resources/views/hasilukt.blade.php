<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Output Pembayaran UKT</title>
</head>

<body>
    <center>
        <h1>Hasil Perhitungan Pembayaran UKT</h1>
        <hr size="4" color="black" width="40%">

        <table cellpadding="2" cellspacing="0">
            <tr>
                <td>NIM</td>
                <td>:</td>
                <td>{{ $nim }}</td>
            </tr>
            <tr>
                <td>Nama Mahasiswa</td>
                <td>:</td>
                <td>{{ $nama_mahasiswa }}</td>
            </tr>
            <tr>
                <td>Program Studi</td>
                <td>:</td>
                <td>{{ $program_studi }}</td>
            </tr>
            <tr>
                <td>Semester</td>
                <td>:</td>
                <td>{{ $semester }}</td>
            </tr>
            <tr>
                <td>Nominal UKT</td>
                <td>:</td>
                <td>{{ number_format($nominal_ukt, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Hari Keterlambatan</td>
                <td>:</td>
                <td>{{ $hari_keterlambatan }}</td>
            </tr>
            <tr>
                <td>Persentase Denda</td>
                <td>:</td>
                <td>{{ $persentase_denda }}%</td>
            </tr>
            <tr>
                <td>Nominal Denda</td>
                <td>:</td>
                <td>{{ number_format($nominal_denda, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Status Pembayaran</td>
                <td>:</td>
                <td>{{ $status_pembayaran }}</td>
            </tr>
            <tr>
                <td>Total Bayar</td>
                <td>:</td>
                <td>{{ number_format($total_bayar, 0, ',', '.') }}</td>
            </tr>
        </table>

        <p><a href="/formukt">-Kembali-</a></p>
        <hr width="40%">
    </center>
</body>

</html>
