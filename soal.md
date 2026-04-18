# UJIAN CODING - MINIMARKET SEDERHANA (LARAVEL)

**Total nilai:** 100 poin  
**Jumlah soal:** 10 soal  
**Bobot tiap soal:** 10 poin

## Petunjuk

1. Kerjakan sesuai ketentuan pada tiap soal.
2. Gunakan struktur Laravel yang benar (Controller, Route, View).
3. Pastikan penamaan variabel konsisten antara form, controller, dan view.
4. Untuk soal perbaikan, tuliskan letak kesalahan dan versi perbaikannya.

---

## Bagian A - Pembuatan Web (5 soal x 10 poin)

### Soal 1 (10 poin) - Buat Controller dan Route dari View

Diberikan dua file view berikut yang sudah jadi:

- `resources/views/formtoko.blade.php` (form input: `nama_pembeli`, `nama_produk`, `harga`, `qty`, `tipe_member` [Bronze/Silver/Gold])
- `resources/views/hasiltoko.blade.php` (menampilkan hasil perhitungan)

Form mengirim data via **POST** ke `/hasiltoko`.

**Tugas:**

- Buat `TokoController.php`
- Buat method `form()` untuk menampilkan `formtoko`
- Buat method `hasil()` untuk menghitung:
    - subtotal = `harga x qty`
    - diskon member: Bronze = 5%, Silver = 10%, Gold = 15%
    - total bayar = subtotal - diskon
- Tambahkan route:
    - GET `/formtoko`
    - POST `/hasiltoko`

---

### Soal 2 (10 poin) - Buat View Form dari Controller

Diberikan potongan controller dan route berikut:

```php
class KasirController extends Controller
{
    public function form()
    {
        return view('formkasir');
    }

    public function hasil(Request $request)
    {
        $nama = $request->input('nama');
        $barang = $request->input('barang');
        $harga = $request->input('harga');
        $jumlah = $request->input('jumlah');
        $member = $request->input('member', 'Silver');

        $subtotal = $harga * $jumlah;
        $diskon = match($member) {
            'Gold' => $subtotal * 0.10,
            'Platinum' => $subtotal * 0.15,
            default => $subtotal * 0.05,
        };
        $total = $subtotal - $diskon;

        return view('hasilkasir', compact('nama','barang','harga','jumlah','member','subtotal','diskon','total'));
    }
}
```

```php
Route::get('/formkasir', [KasirController::class, 'form']);
Route::post('/hasilkasir', [KasirController::class, 'hasil']);
```

**Tugas:**
Buat file `formkasir.blade.php` yang berisi form HTML lengkap:

- Field sesuai input yang dibutuhkan controller
- Method POST
- Action ke `/hasilkasir`
- Wajib ada `@csrf`

---

### Soal 3 (10 poin) - Buat View Hasil dari Data Controller

Diberikan `MinimarketController` dan route sudah tersedia. Controller mengirim variabel berikut:

```php
return view('hasilminimarket', compact(
    'nama_pelanggan', 'nama_barang', 'harga_satuan', 'jumlah_beli',
    'jenis_member', 'subtotal', 'diskon_member', 'diskon_tambahan',
    'total_diskon', 'total_bayar'
));
```

**Tugas:**
Buat `hasilminimarket.blade.php` yang menampilkan semua data dalam tabel HTML.

- Gunakan `number_format(..., 0, ',', '.')` untuk nilai angka:
    - `harga_satuan`
    - `subtotal`
    - `diskon_member`
    - `diskon_tambahan`
    - `total_diskon`
    - `total_bayar`
- Tambahkan link kembali ke `/formminimarket`

---

### Soal 4 (10 poin) - Buat Route dan Controller dari Deskripsi

Spesifikasi sistem belanja:

- URL form: `/formbelanja` (GET)
- URL hasil: `/hasilbelanja` (POST)
- Controller: `BelanjaController`
- Method: `form()` dan `hasil()`
- Input:
    - `nama_customer`
    - `item`
    - `harga_item` (number)
    - `quantity` (number, min 1)
    - `kategori_member` (Regular/Premium/VIP)
- Perhitungan:
    - subtotal = `harga_item x quantity`
    - diskon member: Regular 0%, Premium 8%, VIP 12%
    - bonus diskon jika `quantity >= 5` sebesar 3% dari subtotal
    - total bayar = subtotal - total diskon

**Tugas:**
Buat file controller lengkap dan route-nya. (View tidak perlu)

---

### Soal 5 (10 poin) - Buat Sistem Lengkap

Buat modul **Warung Makan** dengan ketentuan:

- Input:
    - `nama_pemesan`
    - `menu` (text)
    - `harga_menu` (number)
    - `porsi` (number, min 1)
    - `status_pelanggan` (Biasa/Langganan/VIP)
- Diskon status pelanggan:
    - Biasa = 0%
    - Langganan = 5%
    - VIP = 10%
- Tambahan diskon 5% jika `porsi >= 3`
- Tampilkan:
    - semua input
    - subtotal
    - diskon status
    - diskon tambahan
    - total diskon
    - total bayar

**Tugas:**
Buat:

- `WarungController.php`
- `formwarung.blade.php`
- `hasilwarung.blade.php`
- Route GET `/formwarung` dan POST `/hasilwarung`

---

## Bagian B - Perbaikan Codingan (5 soal x 10 poin)

### Soal 6 (10 poin) - Perbaiki Controller

Kode berikut memiliki 4 kesalahan logika. Temukan dan perbaiki.

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MinimarketController extends Controller
{
    public function form()
    {
        return view('formminimarket');
    }

    public function hasil(Request $request)
    {
        $nama_pelanggan = $request->input('nama_pelanggan');
        $nama_barang = $request->input('nama_barang');
        $harga_satuan = $request->input('harga_satuan');
        $jumlah_beli = $request->input('jumlah_beli', 1);
        $jenis_member = $request->input('jenis_member', 'Silver');

        $diskonMember = [
            'Silver' => 0.05,
            'Gold' => 0.10,
            'Platinum' => 0.15,
        ];

        $subtotal = $harga_satuan + $jumlah_beli;                          // baris 1
        $persen_diskon_member = $diskonMember[$jenis_member] ?? 0;               // baris 2
        $diskon_member = $subtotal * $persen_diskon_member;
        $diskon_tambahan = $jumlah_beli >= 10 ? ($subtotal * 0.5) : 0;     // baris 3
        $total_diskon = $diskon_member + $diskon_tambahan;
        $total_bayar = $subtotal + $total_diskon;                           // baris 4

        return view('hasilminimarket', compact(
            'nama_pelanggan', 'nama_barang', 'harga_satuan', 'jumlah_beli',
            'jenis_member', 'subtotal', 'diskon_member', 'diskon_tambahan',
            'total_diskon', 'total_bayar'
        ));
    }
}
```

**Tugas:**
Jelaskan 4 kesalahan dan tulis baris perbaikan yang benar.

---

### Soal 7 (10 poin) - Perbaiki View Form

Kode form berikut memiliki 5 kesalahan.

```html
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8" />
        <title>Form Minimarket</title>
    </head>
    <body>
        <h1 align="center">Form Input Minimarket</h1>

        <center>
            <form action="/hasilminimarket" method="post">
                @csrf
                <table cellpadding="4" cellspacing="0">
                    <tr>
                        <td>Nama Pelanggan</td>
                        <td>:</td>
                        <td>
                            <input type="text" name="nama_pelanggan" required />
                        </td>
                    </tr>
                    <tr>
                        <td>Nama Barang</td>
                        <td>:</td>
                        <td>
                            <input type="text" name="namabarang" required />
                        </td>
                        <!-- baris 2 -->
                    </tr>
                    <tr>
                        <td>Harga Satuan</td>
                        <td>:</td>
                        <td>
                            <input type="text" name="harga_satuan" required />
                        </td>
                        <!-- baris 3 -->
                    </tr>
                    <tr>
                        <td>Jumlah Beli</td>
                        <td>:</td>
                        <td>
                            <input
                                type="number"
                                name="jumlah_beli"
                                min="1"
                                value="1"
                                required
                            />
                        </td>
                    </tr>
                    <tr>
                        <td>Jenis Member</td>
                        <td>:</td>
                        <td>
                            <select name="jenis_member" required>
                                <option value="silver">Silver</option>
                                <!-- baris 4 -->
                                <option value="Gold">Gold</option>
                                <option value="Platinum">Platinum</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3">
                            <button type="submit">Hitung</button>
                        </td>
                    </tr>
                </table>
            </form>
            <!-- baris 5: @csrf hilang -->
        </center>
    </body>
</html>
```

**Tugas:**
Sebutkan 5 kesalahan dan tulis perbaikannya.

---

### Soal 8 (10 poin) - Perbaiki View Hasil

Kode berikut memiliki 4 kesalahan.

```html
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8" />
        <title>Output Minimarket</title>
    </head>
    <body>
        <center>
            <h1>Hasil Perhitungan Minimarket</h1>

            <table cellpadding="2" cellspacing="0">
                <tr>
                    <td>Nama Pelanggan</td>
                    <td>:</td>
                    <td>{{ nama_pelanggan }}</td>
                    <!-- baris 1 -->
                </tr>
                <tr>
                    <td>Nama Barang</td>
                    <td>:</td>
                    <td>{{ $nama_barang }}</td>
                </tr>
                <tr>
                    <td>Harga Satuan</td>
                    <td>:</td>
                    <td>{{ number_format($harga_satuan, 0, '.', ',') }}</td>
                    <!-- baris 2 -->
                </tr>
                <tr>
                    <td>Jumlah Beli</td>
                    <td>:</td>
                    <td>{{ $jumlah_beli }}</td>
                </tr>
                <tr>
                    <td>Subtotal</td>
                    <td>:</td>
                    <td>{{ $subtotal }}</td>
                    <!-- baris 3 -->
                </tr>
                <tr>
                    <td>Total Bayar</td>
                    <td>:</td>
                    <td>{{ number_format($total_bayar, 0, ',', '.') }}</td>
                </tr>
            </table>

            <p><a href="/hasilminimarket">-Kembali-</a></p>
            <!-- baris 4 -->
        </center>
    </body>
</html>
```

**Tugas:**
Sebutkan 4 kesalahan dan tulis perbaikannya.

---

### Soal 9 (10 poin) - Perbaiki Route

Kode route berikut memiliki 4 kesalahan.

```php
<?php

use Illuminate\Support\Facades\Route;

Route::get('/formminimarket', [MinimarketController::class, 'form']);     // baris 1
Route::get('/hasilminimarket', [MinimarketController::class, 'hasil']);   // baris 2

Route::post('/formtoko', ['TokoController::class', 'form']);              // baris 3
Route::post('/hasiltoko', [TokoController::class, 'proses']);             // baris 4
```

Diketahui:

- Form minimarket kirim data via POST
- `formtoko` harus diakses via GET
- `TokoController` berisi method `form()` dan `hasil()`

**Tugas:**
Sebutkan 4 kesalahan, tulis perbaikan baris route, dan tambahkan `use` statement yang diperlukan.

---

### Soal 10 (10 poin) - Perbaiki Sistem Lengkap Lintas File

Terdapat total 5 kesalahan dari route, controller, dan view berikut.

**Route (`web.php`):**

```php
Route::get('/formkasir', [KasirController::class, 'form']);
Route::post('/hasilkasir', [KasirController::class, 'hasil']);
```

**Controller (`KasirController.php`):**

```php
public function hasil(Request $request)
{
    $nama = $request->input('nama');
    $barang = $request->input('barang');
    $harga = $request->input('harga');
    $qty = $request->input('qty', 1);
    $member = $request->input('member', 'Silver');

    $subtotal = $harga * $qty;
    $diskon = match($member) {
        'Silver' => $subtotal * 0.05,
        'Gold' => $subtotal * 0.10,
        'Platinum' => $subtotal * 0.15,
    };
    $total = $subtotal - $diskon;

    return view('hasilkasir', compact('nama','barang','harga','qty','subtotal','diskon','total'));
    // Variabel $member tidak ikut dikirim ke view
}
```

**View Form (`formkasir.blade.php`):**

```html
<form action="/hasilkasir" method="post">
    @csrf Nama: <input type="text" name="nama" required /><br />
    Barang: <input type="text" name="barang" required /><br />
    Harga: <input type="number" name="harga" required /><br />
    Qty: <input type="number" name="qty" min="1" value="1" required /><br />
    Member:
    <select name="tipe_member">
        <!-- kesalahan 2 -->
        <option value="Silver">Silver</option>
        <option value="Gold">Gold</option>
        <option value="Platinum">Platinum</option></select
    ><br />
    <button type="submit">Proses</button>
</form>
```

**View Hasil (`hasilkasir.blade.php`):**

```html
<h1>Struk Kasir</h1>
<table>
    <tr>
        <td>Nama</td>
        <td>:</td>
        <td>{{ $nama }}</td>
    </tr>
    <tr>
        <td>Barang</td>
        <td>:</td>
        <td>{{ $barang }}</td>
    </tr>
    <tr>
        <td>Harga</td>
        <td>:</td>
        <td>{{ number_format($harga, 0, ',', '.') }}</td>
    </tr>
    <tr>
        <td>Qty</td>
        <td>:</td>
        <td>{{ $qty }}</td>
    </tr>
    <tr>
        <td>Member</td>
        <td>:</td>
        <td>{{ $member }}</td>
    </tr>
    <!-- kesalahan 3 -->
    <tr>
        <td>Subtotal</td>
        <td>:</td>
        <td>{{ number_format($subtotal, 0, ',', '.') }}</td>
    </tr>
    <tr>
        <td>Diskon</td>
        <td>:</td>
        <td>{{ number_format($diskon, 0, ',', '.') }}</td>
    </tr>
    <tr>
        <td>Total</td>
        <td>:</td>
        <td>{{ number_format(total, 0, ',', '.') }}</td>
    </tr>
    <!-- kesalahan 4 -->
</table>
<a href="/formkasir">Kembali</a>
```

Catatan: Kesalahan ke-5 adalah `match()` tidak memiliki `default` sehingga bisa error jika nilai tidak cocok.

**Tugas:**
Sebutkan 5 kesalahan (file dan baris), lalu tulis perbaikannya.

---

## Ringkasan Penilaian

| No  | Jenis Soal | Poin | Fokus                             |
| --- | ---------- | ---: | --------------------------------- |
| 1   | Pembuatan  |   10 | Controller + Route dari view      |
| 2   | Pembuatan  |   10 | View form dari controller         |
| 3   | Pembuatan  |   10 | View hasil dari compact data      |
| 4   | Pembuatan  |   10 | Controller + route dari deskripsi |
| 5   | Pembuatan  |   10 | Sistem lengkap                    |
| 6   | Perbaikan  |   10 | Debug logika controller           |
| 7   | Perbaikan  |   10 | Debug form view                   |
| 8   | Perbaikan  |   10 | Debug hasil view                  |
| 9   | Perbaikan  |   10 | Debug route                       |
| 10  | Perbaikan  |   10 | Debug lintas file                 |

**Total: 100 poin**
