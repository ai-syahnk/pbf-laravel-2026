<html>
<head>
    <title>Formulir Pendaftaran</title>
<body>
    <form action="/formulir/hasil" method="get">
        <table align="center">
            <tr>
                <td align="center" colspan=3>
                    <h2>Formulir Pendaftaran</h3>
                </td>
            </tr>

            <tr>
                <td>Nama</td>
                <td>:</td>
                <td><input type="text" name="nama"></td>
            </tr>

            <tr>
                <td>Tempat Lahir</td>
                <td>:</td>
                <td><input type="text" name="tmptlhr"></td>
            </tr>

            <tr>
                <td>Tanggal Lahir</td>
                <td>:</td>
                <td><input type="date" name="tgllhr"></td>
            </tr>

            <tr>
                <td>Gender</td>
                <td>:</td>
                <td><input type="radio" name="jk" value="L">Laki-laki
                <br><input type="radio" name="jk" value="P">Perempuan
                </td>
            </tr>

            <tr>
                <td>No Hp</td>
                <td>:</td>
                <td><input type="text" name="nohp">
                </td>
            </tr>

            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td><textarea name="almt" id="" colspan="30" row="10"></textarea></td>
            </tr>

            <tr>
                <td>Jurusan</td>
                <td>:</td>
                <td><select name="jurusan">
                    <option value="">--Pilih Jurusan--</option>
                    <option value="si">SI</option>
                    <option value="sia">SIA</option>
                    <option value="ilkom">ILKOM</option>
                    </select>
                </td>
            </tr>

             <!-- <tr>
                <td>Semester</td>
                <td>:</td>
                <td><select name="semester">
                    <option value="">--Pilih Semester--</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                    <option value="6">6</option>
                    </select>
                </td>
            </tr> -->

            <tr>
                <td>Jalur Masuk</td>
                <td>:</td>
                <td>
                    <select name="jalur" id="jalur">
                        <option value="">--Pilih Jalur--</option>
                        <option value="snbp">SNBP</option>
                        <option value="snbt">SNBT</option>
                        <option value="mandiri">Mandiri</option>
                    </select>
                </td>
            </tr>

            <tr id= "ipifield">
                <td>Biaya Sumbangan Pendidikan (IPI)</td>
                <td>:</td>
                <td><input type="number" name="ipi" placeholder ="Masukkan nominal">
                </td>
            </tr>

             <tr>
                <td>Biaya Semester (UKT)</td>
                <td>:</td>
                <td><input type="number" name="ukt" placeholder ="Masukkan nominal">
                </td>
            </tr>

            <tr>
                <td>Metode Bayar</td>
                <td>:</td>
                <td><select name="metode">
                    <option value="">--Pilih Bayar--</option>
                    <option value="bca">Bank BCA</option>
                    <option value="bni">Bank BNI</option>
                    <option value="indomaret">Indomaret</option>
                    </select>
                </td>
            </tr>

            <tr>
                <td>Tanggal Bayar</td>
                <td>:</td>
                <td><input type="date" name="tglbyr"></td>
            </tr>

            <tr>
                <td align="center" colspan=3><input type="submit" value="Kirim">
                <input type="reset" value="Batal"></td>
            </tr>
        </table>
    </form>
    <script>
    document.getElementById("jalur").addEventListener("change", function () {

        let jalur=this.value;
        let ipi=document.getElementById("ipifield");
        if (jalur==="mandiri") {
            ipi.style.display="table-row";
        } else {
            ipi.style.display="none";
        }
    });
    window.onload=function() {
        document.getElementById("ipifield").style.display="none";
    }
</script>
</body>
</head>
</html>