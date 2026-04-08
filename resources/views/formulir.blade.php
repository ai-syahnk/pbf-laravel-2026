<html>
<head>
    <title>Formulir Laravel</title>
<body>
    <form action="/formulir/hasil" method="get">
        <table align="center">
            <tr>
                <td align="right" colspan=3>
                    <h3>Formulir Pendaftaran Kelas Laravel</h3>
                </td>
            </tr>

            <tr>
                <td>NIM</td>
                <td>:</td>
                <td><input type="text" name="nim"></td>
            </tr>

            <tr>
                <td>Nama</td>
                <td>:</td>
                <td><input type="text" name="nm"></td>
            </tr>

            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td><textarea name="almt" id="" colspan="30" row="10"></textarea></td>
            </tr>

            <tr>
                <td>Tanggal Lahir</td>
                <td>:</td>
                <td><input type="date" name="tglhr"></td>
            </tr>

            <tr>
                <td>Gender</td>
                <td>:</td>
                <td><input type="radio" name="jk" value="laki-laki">Laki-laki
                <br><input type="radio" name="jk" value="perempuan">Perempuan
                </td>
            </tr>

            <tr>
                <td>Pekerjaan</td>
                <td>:</td>
                <td><select name="kerja">
                    <option value="">--Pilih Pekerjaan--</option>
                    <option value="karyawan">Karyawan</option>
                    <option value="mahasiswa">Mahasiswa</option>
                    <option value="wirausaha">Wirausaha</option>
                    <option value="belum bekerja">Belum Bekerja</option>
                    </select>
                </td>
            </tr>

            <tr>
                <td>Email</td>
                <td>:</td>
                <td><input type="email" name="email" placehorder="Email Anda"></td>
            </tr>

            <tr>
                <td>Hobi</td>
                <td>:</td>
                <td><input type="checkbox" name="hobi1" value="Olahraga">Olahraga
                <input type="checkbox" name="hobi2" value="Coding">Coding
                <input type="checkbox" name="hobi3" value="Renang">Renang
            </td>
            </tr>

            <tr>
                <td align="center" colspan=3><input type="submit" value="SIMPAN">
                <input type="reset" value="BATAL"></td>
            </tr>
        </table>
    </form>
</body>
</head>
</html>