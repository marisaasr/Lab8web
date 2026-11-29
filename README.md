# PRAKTIKUM 9 – PHP MODULAR
## Modularisasi Program, Function, Template, dan Routing

---

## 1. IDENTITAS PRAKTIKUM

| Keterangan | Informasi |
|---|---|
| Nama | Marisa Puspita Sari |
| Program Studi | Teknik Informatika |
| Perguruan Tinggi | Universitas Pelita Bangsa |
| Mata Kuliah | Pemrograman Web |
| Praktikum | Praktikum 9 |
| Nama Project | Lab9Web_CRUD |
| Bahasa Pemrograman | PHP |
| Database | MySQL |
| Tools | XAMPP, VS Code, phpMyAdmin |

---

## 2. DESKRIPSI PRAKTIKUM

Praktikum 9 membahas konsep PHP Modular, yaitu teknik pengembangan aplikasi dengan membagi program menjadi beberapa file atau modul berdasarkan fungsi dan tanggung jawab masing-masing.

Pada praktikum sebelumnya, aplikasi pengelolaan data barang telah dibuat menggunakan PHP dan MySQL dengan fitur CRUD (Create, Read, Update, Delete). Pada praktikum ini, aplikasi tersebut dikembangkan kembali menggunakan struktur yang lebih terorganisir melalui modularisasi.

Modularisasi dilakukan dengan memisahkan konfigurasi database, tampilan halaman, modul pengelolaan data, dan routing aplikasi. Dengan demikian, kode program tidak lagi terkumpul dalam satu file besar, melainkan dibagi menjadi beberapa bagian yang lebih mudah dipahami, dikelola, dan dikembangkan.

Project ini menggunakan sistem routing melalui file `index.php` dengan parameter URL `page` untuk menentukan halaman yang akan ditampilkan. Selain itu, aplikasi menggunakan template header dan footer yang dapat digunakan secara bersama oleh berbagai halaman.

---

## 3. TUJUAN PRAKTIKUM

Tujuan pelaksanaan Praktikum 9 adalah:

1. Memahami pengertian dan konsep modularisasi program.
2. Mengetahui manfaat modularisasi dalam pengembangan aplikasi.
3. Membedakan penggunaan `include`, `require`, `include_once`, dan `require_once`.
4. Membuat template halaman web yang dapat digunakan secara bersama.
5. Memahami penggunaan function PHP dengan parameter dan nilai kembalian.
6. Menyusun struktur direktori aplikasi PHP secara modular.
7. Menerapkan routing menggunakan parameter URL.
8. Memahami penggunaan whitelist pada router.
9. Mengintegrasikan modularisasi dengan aplikasi CRUD dari praktikum sebelumnya.
10. Mengembangkan aplikasi agar lebih terstruktur, mudah diperbaiki, dan mudah dikembangkan.

---

## 4. PERANGKAT DAN TEKNOLOGI YANG DIGUNAKAN

| Perangkat/Teknologi | Fungsi |
|---|---|
| PHP | Bahasa pemrograman untuk mengembangkan aplikasi backend |
| MySQL | Sistem database untuk menyimpan data barang |
| MySQLi | Menghubungkan PHP dengan database MySQL |
| HTML | Membentuk struktur halaman web |
| CSS | Mengatur desain dan tampilan aplikasi |
| XAMPP | Menyediakan server lokal Apache dan MySQL |
| phpMyAdmin | Mengelola database melalui browser |
| Visual Studio Code | Editor untuk menulis dan mengelola kode |
| Git | Mengelola versi dan perubahan kode |
| GitHub | Menyimpan repository project |

---

## 5. PENGERTIAN MODULARISASI

Modularisasi adalah teknik membagi program menjadi bagian-bagian yang lebih kecil berdasarkan fungsi atau tanggung jawab tertentu.

Setiap modul memiliki tugas yang spesifik sehingga program menjadi lebih terstruktur. Modul dapat digunakan kembali oleh bagian aplikasi lain tanpa harus menulis ulang kode yang sama.

Contoh penerapan modularisasi dalam aplikasi web:

- File koneksi database
- File header
- File footer
- File dashboard
- File daftar data
- File tambah data
- File edit data
- File hapus data
- File helper atau fungsi umum

### Manfaat Modularisasi

1. **Kode lebih terstruktur**

   Setiap file memiliki fungsi dan tanggung jawab yang jelas sehingga lebih mudah dipahami.

2. **Mengurangi pengulangan kode**

   Bagian program yang digunakan berulang dapat disimpan dalam satu file dan dipanggil kembali.

3. **Mempermudah pemeliharaan**

   Jika terjadi kesalahan pada bagian tertentu, pengembang dapat mencari dan memperbaiki file yang berkaitan dengan bagian tersebut.

4. **Mempermudah pengembangan**

   Penambahan fitur dapat dilakukan tanpa harus mengubah seluruh program.

5. **Mempermudah kerja sama**

   Struktur program yang terorganisir memungkinkan beberapa pengembang mengerjakan bagian yang berbeda.

6. **Meningkatkan keterbacaan program**

   Program lebih mudah dibaca karena kode tidak terkumpul dalam satu file yang terlalu panjang.

---

## 6. PERBEDAAN INCLUDE DAN REQUIRE

PHP menyediakan beberapa perintah untuk memanggil atau memasukkan file PHP lain ke dalam program.

### 6.1 Include

`include` digunakan untuk memasukkan file lain ke dalam program.

Jika file yang dipanggil tidak ditemukan, PHP akan memberikan warning, tetapi program masih dapat melanjutkan eksekusi.

Contoh:

```php
include 'header.php';
```

### 6.2 Require

`require` digunakan untuk memasukkan file yang dianggap penting bagi jalannya aplikasi.

Jika file yang dipanggil tidak ditemukan, PHP akan menghasilkan error fatal dan menghentikan eksekusi program.

Contoh:

```php
require 'koneksi.php';
```

### 6.3 Include Once

`include_once` memiliki fungsi seperti `include`, tetapi memastikan file hanya dimuat satu kali selama proses eksekusi.

Contoh:

```php
include_once 'header.php';
```

### 6.4 Require Once

`require_once` memiliki fungsi seperti `require`, tetapi file hanya dimuat satu kali.

Contoh:

```php
require_once 'config/koneksi.php';
```

Perintah ini cocok digunakan pada file konfigurasi atau file yang berisi deklarasi fungsi agar tidak terjadi pemanggilan berulang.

### Perbandingan

| Perintah | Jika file tidak ditemukan | Pemanggilan berulang |
|---|---|---|
| include | Warning, program tetap berjalan | Dapat dimuat berulang |
| require | Fatal error, program berhenti | Dapat dimuat berulang |
| include_once | Warning, program tetap berjalan | Hanya dimuat satu kali |
| require_once | Fatal error, program berhenti | Hanya dimuat satu kali |

---

## 7. STRUKTUR DIREKTORI PROJECT

Struktur project yang digunakan:

```text
Lab9Web_CRUD/
│
├── config/
│   └── koneksi.php
│
├── views/
│   ├── header.php
│   ├── footer.php
│   ├── dashboard.php
│   └── 404.php
│
├── modules/
│   └── user/
│       ├── list.php
│       ├── add.php
│       ├── edit.php
│       └── delete.php
│
├── helpers/
│
├── gambar/
│
├── screenshots/
│
├── index.php
├── style.css
└── README.md
```

### Penjelasan Struktur Folder

#### config/

Folder untuk menyimpan konfigurasi aplikasi.

File:

```text
config/koneksi.php
```

Berfungsi menghubungkan aplikasi PHP dengan database MySQL.

#### views/

Folder untuk menyimpan file tampilan.

File yang digunakan:

- `header.php` – bagian awal halaman dan header.
- `footer.php` – bagian footer dan penutup HTML.
- `dashboard.php` – halaman dashboard.
- `404.php` – halaman ketika route tidak ditemukan.

#### modules/

Folder untuk menyimpan modul berdasarkan fungsi aplikasi.

#### modules/user/

Folder untuk menyimpan modul pengelolaan data barang.

| File | Fungsi |
|---|---|
| list.php | Menampilkan daftar barang |
| add.php | Menambahkan barang |
| edit.php | Mengubah barang |
| delete.php | Menghapus barang |

#### helpers/

Folder yang disiapkan untuk menyimpan function atau fungsi bantuan yang dapat digunakan kembali.

Pada project ini, folder helpers masih disiapkan untuk pengembangan fungsi umum selanjutnya.

#### gambar/

Folder untuk menyimpan file gambar barang.

#### screenshots/

Folder untuk menyimpan dokumentasi berupa screenshot hasil praktikum.

#### index.php

File utama yang berfungsi sebagai router untuk menentukan halaman yang akan ditampilkan.

#### style.css

File yang mengatur tampilan aplikasi menggunakan CSS.

---

## 8. IMPLEMENTASI MODULARISASI

### 8.1 Modularisasi Koneksi Database

Koneksi database dipisahkan ke dalam file:

```text
config/koneksi.php
```

Isi file koneksi:

```php
<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "latihan1";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
```

Dengan memisahkan koneksi database, setiap modul yang membutuhkan database dapat memanggil file koneksi yang sama.

Contoh pemanggilan:

```php
require_once __DIR__ . '/../../config/koneksi.php';
```

Penggunaan `require_once` mencegah file koneksi dimuat berulang kali dalam satu proses eksekusi.

---

### 8.2 Modularisasi Header

Header dipisahkan ke file:

```text
views/header.php
```

Header berisi struktur awal HTML, pengaturan halaman, pemanggilan CSS, dan bagian header aplikasi.

Dengan menggunakan template header, setiap halaman memiliki tampilan awal yang konsisten.

---

### 8.3 Modularisasi Footer

Footer dipisahkan ke file:

```text
views/footer.php
```

Footer berisi bagian akhir halaman dan penutup struktur HTML.

Dengan demikian, footer tidak perlu ditulis ulang pada setiap modul.

---

### 8.4 Modularisasi Halaman

Halaman aplikasi dibagi menjadi beberapa file berdasarkan fungsi.

Contoh:

```text
modules/user/list.php
```

Digunakan untuk menampilkan data barang.

```text
modules/user/add.php
```

Digunakan untuk menambahkan data barang.

```text
modules/user/edit.php
```

Digunakan untuk mengubah data barang.

```text
modules/user/delete.php
```

Digunakan untuk menghapus data barang.

---

## 9. IMPLEMENTASI ROUTING

Routing adalah mekanisme untuk menentukan halaman yang akan ditampilkan berdasarkan alamat URL atau parameter tertentu.

Pada project ini, routing dilakukan melalui file:

```text
index.php
```

Parameter URL yang digunakan adalah:

```text
page
```

Contoh:

```text
http://localhost/Lab9Web_CRUD/index.php?page=user/list
```

Parameter tersebut digunakan untuk menentukan modul yang akan dipanggil.

### Daftar Route

| Route | File |
|---|---|
| dashboard | views/dashboard.php |
| user/list | modules/user/list.php |
| user/add | modules/user/add.php |
| user/edit | modules/user/edit.php |
| user/delete | modules/user/delete.php |

### Konsep Whitelist Routing

Router menggunakan daftar route yang telah ditentukan sebelumnya.

Contoh:

```php
$routes = [
    'dashboard'   => __DIR__ . '/views/dashboard.php',
    'user/list'   => __DIR__ . '/modules/user/list.php',
    'user/add'    => __DIR__ . '/modules/user/add.php',
    'user/edit'   => __DIR__ . '/modules/user/edit.php',
    'user/delete' => __DIR__ . '/modules/user/delete.php'
];
```

Dengan whitelist, hanya halaman yang telah terdaftar yang dapat diakses melalui router.

Hal ini membantu mencegah pengguna mengakses file lain secara sembarangan melalui parameter URL.

### Validasi Route

Router melakukan pemeriksaan terhadap nilai parameter `page`.

Jika route tidak terdaftar, aplikasi akan menampilkan halaman 404.

Contoh URL tidak valid:

```text
http://localhost/Lab9Web_CRUD/index.php?page=halaman-ngaco
```

Hasilnya:

```text
404 - Halaman Tidak Ditemukan
```

---

## 10. IMPLEMENTASI CRUD

Project ini mempertahankan fitur CRUD dari praktikum sebelumnya dengan struktur modular.

### 10.1 CREATE – Menambahkan Data

Fitur Create digunakan untuk menambahkan data barang baru ke database.

File:

```text
modules/user/add.php
```

Data yang dimasukkan:

- Nama barang
- Kategori
- Harga jual
- Harga beli
- Stok
- Gambar barang

Data dikirim menggunakan metode POST dan diproses menggunakan query INSERT.

---

### 10.2 READ – Menampilkan Data

Fitur Read digunakan untuk mengambil dan menampilkan seluruh data barang dari database.

File:

```text
modules/user/list.php
```

Data ditampilkan dalam bentuk tabel yang terdiri dari:

- Gambar
- Nama barang
- Kategori
- Harga jual
- Harga beli
- Stok
- Aksi

---

### 10.3 UPDATE – Mengubah Data

Fitur Update digunakan untuk memperbarui informasi barang yang telah tersimpan.

File:

```text
modules/user/edit.php
```

Sistem mengambil data berdasarkan ID barang, kemudian menampilkan formulir yang berisi data sebelumnya.

Setelah pengguna mengubah data dan menekan tombol simpan, sistem akan menjalankan query UPDATE.

---

### 10.4 DELETE – Menghapus Data

Fitur Delete digunakan untuk menghapus barang dari database.

File:

```text
modules/user/delete.php
```

Penghapusan dilakukan berdasarkan ID barang.

Sebelum penghapusan dilakukan, aplikasi menampilkan konfirmasi kepada pengguna melalui JavaScript `confirm()`.

---

## 11. KEAMANAN APLIKASI

Beberapa penerapan keamanan yang digunakan dalam project:

### 11.1 Prepared Statement

Prepared statement digunakan untuk memisahkan query SQL dengan data yang dimasukkan pengguna.

Teknik ini membantu mengurangi risiko SQL Injection.

### 11.2 htmlspecialchars()

Fungsi `htmlspecialchars()` digunakan untuk mengubah karakter khusus HTML agar tidak langsung ditafsirkan sebagai kode HTML.

Contoh:

```php
<?= htmlspecialchars($row['nama']); ?>
```

### 11.3 Validasi Route

Router memeriksa apakah route yang diminta pengguna telah terdaftar.

Route yang tidak valid akan diarahkan ke halaman 404.

### 11.4 Validasi Input

Form menggunakan atribut seperti:

```html
required
```

dan:

```html
type="number"
```

untuk membantu membatasi input pengguna.

### 11.5 Konfirmasi Penghapusan

Sebelum data dihapus, aplikasi menampilkan pesan konfirmasi agar pengguna tidak menghapus data secara tidak sengaja.

---

## 12. CARA MENJALANKAN PROJECT

### Persyaratan

- XAMPP
- PHP
- MySQL
- Browser
- Visual Studio Code

### Langkah 1 – Menyiapkan Folder Project

Pastikan project berada pada direktori:

```text
C:\xampp\htdocs\Lab9Web_CRUD
```

### Langkah 2 – Menjalankan XAMPP

Buka XAMPP Control Panel.

Jalankan:

- Apache
- MySQL

### Langkah 3 – Memastikan Database

Buka phpMyAdmin melalui:

```text
http://localhost/phpmyadmin/
```

Pastikan database:

```text
latihan1
```

dan tabel:

```text
data_barang
```

telah tersedia.

### Langkah 4 – Menjalankan Aplikasi

Buka browser dan akses:

```text
http://localhost/Lab9Web_CRUD/
```

Aplikasi akan menampilkan halaman pengelolaan data barang.

---

## 13. PENGUJIAN APLIKASI

Pengujian dilakukan untuk memastikan aplikasi berjalan sesuai fungsi.

| No. | Pengujian | Hasil |
|---|---|---|
| 1 | Membuka aplikasi melalui localhost | Berhasil |
| 2 | Menampilkan data barang | Berhasil |
| 3 | Membuka halaman tambah barang | Berhasil |
| 4 | Menambahkan barang baru | Berhasil |
| 5 | Mengunggah gambar barang | Berhasil |
| 6 | Membuka halaman edit barang | Berhasil |
| 7 | Mengubah nama barang | Berhasil |
| 8 | Mengubah harga barang | Berhasil |
| 9 | Mengubah stok barang | Berhasil |
| 10 | Menghapus data barang | Berhasil |
| 11 | Mengakses route tidak valid | Berhasil menampilkan 404 |

---

## 14. KENDALA DAN SOLUSI

### 14.1 File Tidak Ditemukan

**Kendala:**

PHP menampilkan error `Failed opening required`.

**Penyebab:**

Path file yang dipanggil tidak sesuai dengan struktur direktori.

**Solusi:**

Memeriksa lokasi file dan menggunakan `__DIR__` untuk membentuk path yang lebih konsisten.

---

### 14.2 Route Tidak Ditemukan

**Kendala:**

Halaman menampilkan 404.

**Penyebab:**

Parameter `page` tidak sesuai dengan route yang terdaftar.

**Solusi:**

Memastikan nama route sesuai dengan daftar route pada `index.php`.

---

### 14.3 File CRUD Tidak Berada pada Folder yang Tepat

**Kendala:**

File edit atau delete tidak dapat dipanggil oleh router.

**Penyebab:**

File masih berada di folder yang tidak sesuai.

**Solusi:**

Memindahkan file CRUD ke:

```text
modules/user/
```

dan menyesuaikan path pada router.

---

### 14.4 Konten Tidak Tampil

**Kendala:**

Halaman hanya menampilkan header atau footer.

**Penyebab:**

File modul tidak dipanggil dengan benar oleh router.

**Solusi:**

Memeriksa daftar route dan variabel `$contentFile` pada `index.php`.

---

## 15. DOKUMENTASI SCREENSHOT

Dokumentasi hasil praktikum disimpan pada folder:

```text
screenshots/
```

Screenshot digunakan sebagai bukti bahwa aplikasi telah berhasil dikembangkan dan diuji.

Dokumentasi yang disertakan meliputi:

1. Struktur folder project.
2. File router `index.php`.
3. Header dan footer.
4. Halaman daftar barang.
5. Form tambah barang.
6. Form edit barang.
7. Pengujian tambah data.
8. Pengujian edit data.
9. Pengujian delete data.
10. Hasil halaman 404.
11. Tampilan akhir aplikasi.

---

## 16. JAWABAN PERTANYAAN PEMAHAMAN

### 1. Jelaskan pengertian modularisasi program dan minimal tiga manfaatnya.

Modularisasi program adalah teknik membagi program menjadi bagian-bagian yang lebih kecil berdasarkan fungsi atau tanggung jawab tertentu.

Manfaat modularisasi:

1. **Mempermudah pemeliharaan program**, karena setiap bagian memiliki tugas yang jelas.
2. **Mengurangi pengulangan kode**, karena bagian yang sama dapat digunakan kembali.
3. **Mempermudah pengembangan aplikasi**, karena fitur dapat ditambahkan atau diperbaiki tanpa mengubah seluruh program.
4. **Meningkatkan keterbacaan kode**, karena program menjadi lebih terstruktur.
5. **Mempermudah kerja sama pengembangan**, karena pekerjaan dapat dibagi berdasarkan modul.

---

### 2. Apa perbedaan include dan require ketika file yang dipanggil tidak ditemukan?

`include` akan menghasilkan warning apabila file tidak ditemukan, tetapi proses program masih dapat dilanjutkan.

Sedangkan `require` akan menghasilkan fatal error apabila file tidak ditemukan sehingga proses program akan berhenti.

Dengan demikian, `require` lebih cocok digunakan untuk file yang wajib tersedia agar aplikasi dapat berjalan, seperti konfigurasi database.

---

### 3. Mengapa require_once sesuai digunakan untuk memuat konfigurasi database?

`require_once` digunakan agar file konfigurasi database hanya dimuat satu kali dalam proses eksekusi.

Hal ini mencegah pemanggilan file konfigurasi berulang yang dapat menyebabkan deklarasi variabel atau koneksi menjadi berulang.

Selain itu, jika file konfigurasi database tidak ditemukan, `require_once` akan menghentikan proses aplikasi sehingga kesalahan konfigurasi dapat diketahui.

---

### 4. Jelaskan perbedaan parameter, argumen, dan nilai return pada function.

**Parameter** adalah variabel yang ditentukan pada saat function dibuat dan berfungsi menerima nilai masukan.

**Argumen** adalah nilai yang diberikan ketika function dipanggil.

**Return** adalah nilai yang dikembalikan oleh function kepada bagian program yang memanggilnya.

Contoh:

```php
function tambah($a, $b) {
    return $a + $b;
}

$hasil = tambah(5, 3);
```

Penjelasan:

- `$a` dan `$b` merupakan parameter.
- `5` dan `3` merupakan argumen.
- `8` merupakan nilai return.
- `$hasil` menyimpan nilai yang dikembalikan oleh function.

---

### 5. Mengapa header dan footer sebaiknya dipisahkan dari konten halaman?

Header dan footer sebaiknya dipisahkan agar dapat digunakan secara bersama oleh berbagai halaman aplikasi.

Manfaatnya:

1. Mengurangi pengulangan kode HTML.
2. Menjaga konsistensi tampilan setiap halaman.
3. Mempermudah perubahan desain.
4. Mempermudah pemeliharaan aplikasi.
5. Membuat kode halaman lebih sederhana karena hanya berisi konten utama.

Jika desain header berubah, pengembang cukup mengubah satu file tanpa harus memperbaiki seluruh halaman.

---

### 6. Apa fungsi index.php pada pola routing yang dipraktikkan?

`index.php` berfungsi sebagai router utama aplikasi.

Router menerima parameter URL, menentukan route yang diminta pengguna, memeriksa route tersebut, kemudian memanggil file yang sesuai.

Pada project ini, parameter yang digunakan adalah `page`.

Contoh:

```text
index.php?page=user/list
```

Router akan memanggil file:

```text
modules/user/list.php
```

Dengan demikian, `index.php` menjadi pusat navigasi halaman aplikasi.

---

### 7. Mengapa router sebaiknya menggunakan whitelist rute?

Whitelist digunakan untuk menentukan daftar halaman yang boleh diakses melalui router.

Dengan whitelist, router hanya akan memanggil file yang telah terdaftar secara eksplisit.

Manfaatnya:

1. Mencegah akses ke file yang tidak seharusnya.
2. Mengurangi risiko path traversal.
3. Menghindari pemanggilan file sembarangan.
4. Membuat routing lebih aman.
5. Mempermudah pengelolaan daftar halaman aplikasi.

---

### 8. Apa risiko jika input page langsung digabungkan menjadi path file yang di-require?

Jika input `page` langsung digunakan untuk membentuk path file tanpa validasi, pengguna dapat mencoba mengakses file lain di luar direktori aplikasi yang seharusnya.

Hal tersebut dapat menyebabkan risiko path traversal atau pemanggilan file yang tidak diizinkan.

Contoh pendekatan yang berisiko:

```php
require $_GET['page'] . '.php';
```

Input pengguna tidak boleh langsung digunakan sebagai path file.

Solusi yang lebih aman adalah menggunakan whitelist route sehingga setiap route memiliki file tujuan yang telah ditentukan.

---

### 9. Apa fungsi aturan RewriteCond dan RewriteRule pada .htaccess?

`RewriteCond` digunakan untuk memberikan kondisi sebelum aturan rewrite dijalankan.

`RewriteRule` digunakan untuk mengubah atau mengarahkan URL berdasarkan pola tertentu.

Keduanya biasanya digunakan bersama untuk membuat URL yang lebih sederhana, mengarahkan request, atau menerapkan URL rewriting.

Contohnya, URL yang panjang:

```text
index.php?page=user/list
```

dapat diubah menjadi URL yang lebih sederhana seperti:

```text
user/list
```

Namun, penerapan URL rewrite memerlukan konfigurasi Apache, termasuk module `mod_rewrite` dan pengaturan `AllowOverride` apabila diperlukan.

Pada project ini, routing masih menggunakan parameter URL `page`.

---

### 10. Sebutkan bagian aplikasi CRUD yang paling tepat dipindahkan ke config, views, helpers, dan modules.

Pembagian bagian aplikasi CRUD yang tepat adalah:

| Folder | Bagian Aplikasi | Fungsi |
|---|---|---|
| config | Koneksi database | Menyimpan konfigurasi koneksi database |
| views | Header, footer, dashboard, halaman 404 | Menyimpan tampilan umum aplikasi |
| helpers | Function umum, validasi, format data | Menyimpan fungsi yang dapat digunakan kembali |
| modules | List, add, edit, delete | Menyimpan fitur utama CRUD |

Contoh pada project:

**config**

```text
config/koneksi.php
```

**views**

```text
views/header.php
views/footer.php
views/dashboard.php
views/404.php
```

**helpers**

```text
helpers/
```

Digunakan untuk menyimpan fungsi bantuan aplikasi.

**modules**

```text
modules/user/list.php
modules/user/add.php
modules/user/edit.php
modules/user/delete.php
```

Dengan pembagian tersebut, aplikasi menjadi lebih terorganisir dan setiap bagian memiliki tanggung jawab yang jelas.

---

## 17. KESIMPULAN

Berdasarkan pelaksanaan Praktikum 9 tentang PHP Modular, dapat disimpulkan bahwa modularisasi merupakan teknik penting dalam pengembangan aplikasi web.

Dengan memisahkan konfigurasi database, template tampilan, modul CRUD, dan routing, aplikasi menjadi lebih terstruktur, mudah dipahami, serta lebih mudah dikembangkan.

Pada project ini, modularisasi diterapkan pada aplikasi pengelolaan data barang yang sebelumnya telah dibuat menggunakan PHP dan MySQL.

Fitur CRUD tetap dapat berjalan melalui struktur modular. Routing menggunakan parameter URL `page`, daftar route menggunakan whitelist, dan halaman 404 digunakan untuk menangani route yang tidak ditemukan.

Praktikum ini memberikan pemahaman mengenai penggunaan file PHP bersama, struktur direktori modular, routing, keamanan dasar, serta pentingnya pengelolaan kode program secara terorganisir.

---

**Project:** Lab9Web_CRUD  
**Praktikum:** Praktikum 9 – PHP Modular  
**Developer:** Marisa Puspita Sari
**NIM:** 312510011
