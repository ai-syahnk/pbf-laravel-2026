<!DOCTYPE html>
<html>

<head>
    <title>Form Input Gaji Karyawan</title>
</head>

<body>
    <form action="/hasilgaji" method="post">
        @csrf
        <table border="0" align="center" width="60%">
            <tr>
                <td colspan="3" align="center">
                    <h2>FORM INPUT GAJI KARYAWAN</h2>
                    <hr>
                </td>
            </tr>
            <tr>
                <td width="35%">NIP</td>
                <td width="5%">:</td>
                <td><input type="text" name="nip" placeholder="Masukkan NIP" size="40" required autofocus>
                </td>
            </tr>
            <tr>
                <td>Nama Karyawan</td>
                <td>:</td>
                <td><input type="text" name="nama_karyawan" placeholder="Masukkan Nama Karyawan" size="40"
                        required></td>
            </tr>
            <tr>
                <td>Jabatan</td>
                <td>:</td>
                <td>
                    <select name="jabatan" required>
                        <option value="">-- Pilih Jabatan --</option>
                        <option value="Staff">Staff</option>
                        <option value="Supervisor">Supervisor</option>
                        <option value="Manager">Manager</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Jumlah Jam Lembur</td>
                <td>:</td>
                <td><input type="number" name="jam_lembur" placeholder="0" min="0" size="20"
                        value="0"></td>
            </tr>
            <tr>
                <td>Jumlah Hari Absen</td>
                <td>:</td>
                <td><input type="number" name="hari_absen" placeholder="0" min="0" size="20"
                        value="0"></td>
            </tr>
            <tr>
                <td colspan="3" align="center">
                    <hr>
                    <input type="submit" value="Hitung">
                    <input type="reset" value="Reset">
                </td>
            </tr>
        </table>
    </form>
</body>

</html>
