<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Biodata Mahasiswa</title>
    <style>
        body {
            font-family: 'Times New Roman', serif;
            padding: 30px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: white;
            padding: 20px;
            border: 2px solid black;
        }
        .title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 20px;
            border-bottom: 2px solid black;
            padding-bottom: 10px;
        }
        .biodata-row {
            display: flex;
            border-bottom: 1px solid black;
            min-height: 40px;
        }
        .biodata-row:last-child {
            border-bottom: 2px solid black;
        }
        .label {
            width: 150px;
            border-right: 1px solid black;
            padding: 10px;
            font-weight: normal;
            background-color: #f9f9f9;
            word-wrap: break-word;
        }
        .value {
            flex: 1;
            padding: 10px;
            word-wrap: break-word;
        }
        .value-hobi {
            padding: 10px;
        }
        .value-hobi ul {
            margin: 5px 0;
            padding-left: 20px;
        }
        .value-hobi li {
            margin: 3px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="title">Biodata Mahasiswa</div>
        
        <div class="biodata-row">
            <div class="label">NIM</div>
            <div class="value">11105601</div>
        </div>
        
        <div class="biodata-row">
            <div class="label">Nama</div>
            <div class="value">Bang Raje</div>
        </div>
        
        <div class="biodata-row">
            <div class="label">Jenis Kelamin</div>
            <div class="value">Laki-Laki</div>
        </div>
        
        <div class="biodata-row">
            <div class="label">Jurusan</div>
            <div class="value">Sistem Informasi Akuntansi, Sistem Informasi, Ilmu Komputer Universitas BSI Pontianak</div>
        </div>
        
        <div class="biodata-row">
            <div class="label">Alamat</div>
            <div class="value">Subi, Indonesia</div>
        </div>
        
        <div class="biodata-row">
            <div class="label">Hobi</div>
            <div class="value-hobi">
                <ul>
                    <li>Ngoding</li>
                    <li>Ngopi</li>
                    <li>Berenang</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>