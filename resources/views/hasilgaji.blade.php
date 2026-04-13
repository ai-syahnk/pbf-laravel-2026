<!DOCTYPE html>
<html>

<head>
    <title>Hasil Perhitungan Gaji Karyawan</title>
</head>

<body>
    <table border="0" align="center" width="60%">
        <tr>
            <td colspan="3" align="center">
                <h2>HASIL PERHITUNGAN GAJI KARYAWAN</h2>
                <hr>
            </td>
        </tr>
        <tr>
            <td width="45%">NIP</td>
            <td width="5%">:</td>
            <td>{{ $nip }}</td>
        </tr>
        <tr>
            <td>Nama Karyawan</td>
            <td>:</td>
            <td>{{ $nama_karyawan }}</td>
        </tr>
        <tr>
            <td>Jabatan</td>
            <td>:</td>
            <td>{{ $jabatan }}</td>
        </tr>
        <tr>
            <td>Gaji Pokok</td>
            <td>:</td>
            <td>Rp {{ number_format($gaji_pokok, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Jam Lembur</td>
            <td>:</td>
            <td>{{ $jam_lembur }} jam</td>
        </tr>
        <tr>
            <td>Upah Lembur per Jam</td>
            <td>:</td>
            <td>Rp {{ number_format($upah_lembur_per_jam, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Total Upah Lembur</td>
            <td>:</td>
            <td>Rp {{ number_format($total_upah_lembur, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Hari Absen</td>
            <td>:</td>
            <td>{{ $hari_absen }} hari</td>
        </tr>
        <tr>
            <td>Total Potongan Absen</td>
            <td>:</td>
            <td>Rp {{ number_format($total_potongan_absen, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td><strong>Total Gaji Bersih</strong></td>
            <td>:</td>
            <td><strong>Rp {{ number_format($total_gaji_bersih, 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
            <td colspan="3" align="center">
                <hr>
                <a href="/formgaji">
                    <button type="button">Kembali</button>
                </a>
            </td>
        </tr>
    </table>
</body>

</html>
