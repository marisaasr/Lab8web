# PRAKTIKUM 8 – INTEGRASI PHP DENGAN DATABASE MYSQL

**Aplikasi Pengelolaan Data Barang Berbasis Web**

---

## 1. IDENTITAS PRAKTIKUM

| Keterangan | Informasi |
|---|---|
| Nama | Marisa Puspita Sari |
| Program Studi | Teknik Informatika |
| Perguruan Tinggi | Universitas Pelita Bangsa |
| Mata Kuliah | Pemrograman Web |
| Praktikum | Praktikum 8 |
| Repository | Lab8Web |
| Bahasa Pemrograman | PHP |
| Database | MySQL |

---

## 2. DESKRIPSI PROJECT

Project ini merupakan implementasi praktikum pengembangan aplikasi web menggunakan bahasa pemrograman PHP yang terintegrasi dengan sistem manajemen basis data MySQL.

Aplikasi yang dikembangkan adalah **Sistem Pengelolaan Data Barang**, yaitu aplikasi sederhana berbasis web yang digunakan untuk menyimpan, menampilkan, menambahkan, memperbarui, dan menghapus informasi barang.

Aplikasi ini menerapkan konsep CRUD (Create, Read, Update, Delete) sebagai dasar pengelolaan data pada sebuah sistem informasi.

Melalui aplikasi ini, pengguna dapat melakukan pengelolaan data barang secara terstruktur melalui antarmuka web yang terhubung langsung dengan database MySQL.

Project ini juga menerapkan penggunaan koneksi database menggunakan MySQLi, query SQL, prepared statement, serta pengelolaan file gambar produk.

---

## 3. TUJUAN PRAKTIKUM

Tujuan dari pelaksanaan praktikum ini adalah:

1. Memahami konsep integrasi antara aplikasi web dengan basis data.
2. Memahami fungsi PHP dalam menghubungkan aplikasi dengan database MySQL.
3. Mempelajari penggunaan perintah SQL untuk mengelola data.
4. Memahami penerapan operasi CRUD dalam pengembangan aplikasi web.
5. Mempelajari penggunaan primary key sebagai identitas unik setiap data.
6. Memahami penggunaan prepared statement untuk membantu mencegah SQL Injection.
7. Mempelajari proses pengunggahan dan penampilan gambar pada aplikasi web.
8. Mengembangkan aplikasi pengelolaan data sederhana yang dapat dijalankan melalui server lokal.

---

## 4. TEKNOLOGI DAN TOOLS

Berikut teknologi dan perangkat lunak yang digunakan:

| Teknologi | Fungsi |
|---|---|
| PHP | Bahasa pemrograman untuk mengembangkan backend aplikasi. |
| MySQL | Sistem basis data untuk menyimpan informasi barang. |
| MySQLi | Ekstensi PHP untuk berkomunikasi dengan MySQL. |
| HTML | Membentuk struktur halaman web. |
| CSS | Mengatur tampilan dan tata letak aplikasi. |
| XAMPP | Menyediakan server lokal Apache dan MySQL. |
| phpMyAdmin | Mengelola database melalui antarmuka web. |
| Visual Studio Code | Editor untuk menulis dan mengelola kode program. |
| Git | Mengelola perubahan kode program. |
| GitHub | Menyimpan dan mendokumentasikan repository project. |

---

## 5. GAMBARAN UMUM SISTEM

Aplikasi memiliki fungsi utama untuk mengelola informasi barang yang tersimpan di dalam database.

Setiap data barang memiliki informasi sebagai berikut:

- ID Barang: Identitas unik setiap barang.
- Nama Barang: Nama produk yang disimpan.
- Kategori: Jenis atau kelompok barang.
- Gambar: File gambar yang merepresentasikan produk.
- Harga Beli: Harga pembelian barang.
- Harga Jual: Harga penjualan barang.
- Stok: Jumlah persediaan barang.

Alur kerja sistem:

1. Pengguna membuka aplikasi melalui browser.
2. PHP menjalankan file koneksi untuk menghubungkan aplikasi dengan database MySQL.
3. Aplikasi menjalankan query SQL sesuai dengan aktivitas pengguna.
4. Database memproses permintaan tersebut.
5. Hasil pemrosesan ditampilkan kembali melalui halaman web.

---

## 6. PERANCANGAN DATABASE

Database yang digunakan dalam project ini memiliki konfigurasi berikut:

| Komponen | Nilai |
|---|---|
| Nama Database | latihan1 |
| Nama Tabel | data_barang |
| Primary Key | id_barang |
| Storage | MySQL |

### 6.1 Struktur Tabel data_barang

| No. | Nama Kolom | Tipe Data | Keterangan |
|---|---|---|---|
| 1 | id_barang | INT(10) | Primary Key, Auto Increment |
| 2 | kategori | VARCHAR(30) | Kategori barang |
| 3 | nama | VARCHAR(30) | Nama barang |
| 4 | gambar | VARCHAR(100) | Nama atau lokasi file gambar |
| 5 | harga_beli | DECIMAL(10,0) | Harga pembelian |
| 6 | harga_jual | DECIMAL(10,0) | Harga penjualan |
| 7 | stok | INT(4) | Jumlah persediaan |

### 6.2 Pembuatan Database

Database dibuat melalui phpMyAdmin dengan perintah SQL berikut:

```sql
CREATE DATABASE latihan1;

USE latihan1;

CREATE TABLE data_barang (
    id_barang INT(10) AUTO_INCREMENT PRIMARY KEY,
    kategori VARCHAR(30),
    nama VARCHAR(30),
    gambar VARCHAR(100),
    harga_beli DECIMAL(10,0),
    harga_jual DECIMAL(10,0),
    stok INT(4)
);
```

### 6.3 Fungsi Primary Key

Kolom `id_barang` digunakan sebagai primary key untuk memberikan identitas unik pada setiap record.

Dengan menggunakan AUTO_INCREMENT, nilai ID akan bertambah secara otomatis ketika data barang baru ditambahkan.

---

## 7. IMPLEMENTASI FITUR CRUD

Aplikasi menerapkan empat operasi utama dalam pengelolaan database.

### 7.1 CREATE – Menambahkan Data Barang

Create merupakan operasi yang digunakan untuk memasukkan data baru ke dalam tabel database.

Pada aplikasi ini, fitur Create tersedia melalui tombol **Tambah Barang**.

Informasi yang dapat dimasukkan meliputi:
- Nama barang.
- Kategori.
- Harga jual.
- Harga beli.
- Stok.
- Gambar produk.

Proses penambahan data dilakukan menggunakan perintah SQL:

```sql
INSERT INTO data_barang
(nama, kategori, harga_jual, harga_beli, stok, gambar)
VALUES (?, ?, ?, ?, ?, ?);
```

Aplikasi menggunakan prepared statement untuk mengikat nilai parameter sebelum query dijalankan.

### 7.2 READ – Menampilkan Data Barang

Read merupakan operasi untuk mengambil dan menampilkan data yang tersimpan di database.

Pada aplikasi ini, seluruh data barang ditampilkan dalam bentuk tabel yang berisi:
- Gambar produk.
- Nama barang.
- Kategori.
- Harga jual.
- Harga beli.
- Stok.
- Aksi pengelolaan data.

Proses pengambilan data menggunakan query:

```sql
SELECT * FROM data_barang;
```

Hasil query kemudian diproses menggunakan PHP dan ditampilkan dalam tabel HTML.

### 7.3 UPDATE – Mengubah Data Barang

Update merupakan operasi yang digunakan untuk memperbarui informasi pada data yang sudah tersimpan.

Pengguna dapat memilih tombol **Ubah** pada barang yang ingin diperbarui.

Sistem akan mengambil data berdasarkan ID barang, kemudian menampilkan formulir edit yang telah terisi dengan informasi sebelumnya.

Perintah SQL yang digunakan:

```sql
UPDATE data_barang
SET nama = ?,
    kategori = ?,
    harga_jual = ?,
    harga_beli = ?,
    stok = ?
WHERE id_barang = ?;
```

Klausa WHERE digunakan untuk memastikan bahwa hanya record dengan ID yang dipilih yang akan diperbarui.

### 7.4 DELETE – Menghapus Data Barang

Delete merupakan operasi untuk menghapus data tertentu dari database.

Pengguna dapat memilih tombol **Hapus** pada data barang yang ingin dihapus.

Sebelum proses penghapusan dilakukan, aplikasi menampilkan konfirmasi menggunakan JavaScript `confirm()`.

Jika pengguna menyetujui penghapusan, PHP akan menjalankan query:

```sql
DELETE FROM data_barang
WHERE id_barang = ?;
```

Klausa WHERE memastikan bahwa penghapusan hanya dilakukan pada barang dengan ID yang dipilih.

---

## 8. KEAMANAN DAN PENGELOLAAN DATA

Dalam pengembangan aplikasi ini terdapat beberapa mekanisme yang diterapkan untuk membantu menjaga keamanan dan konsistensi data.

### 8.1 Prepared Statement

Prepared statement digunakan pada proses penambahan, perubahan, dan penghapusan data untuk memisahkan struktur query SQL dari nilai parameter yang diberikan pengguna.

Teknik ini membantu mengurangi risiko SQL Injection.

### 8.2 Validasi Input

Formulir menggunakan atribut HTML seperti `required` dan `type="number"` untuk membantu membatasi input yang dimasukkan pengguna.

### 8.3 HTML Special Characters

Fungsi `htmlspecialchars()` digunakan ketika menampilkan beberapa data teks dari database agar karakter khusus HTML tidak langsung ditafsirkan sebagai markup atau script.

### 8.4 Pengelolaan Gambar

File gambar disimpan dalam folder `gambar/`, sedangkan lokasi file disimpan pada kolom `gambar` di database.

---

## 9. STRUKTUR FOLDER PROJECT

Berikut susunan direktori aplikasi:

```text
lab8_php_database/
│
├── gambar/
│   ├── hp_oppo.png
│   ├── hp_xiaomi.png
│   ├── iphone13.png
│   └── samsung_s25.png
│
├── screenshots/
│   ├── (1).png
│   ├── (2).png
│   ├── (3).png
│   ├── (4).png
│   ├── (5).png
│   ├── (6).png
│   ├── (7).png
│   └── (8).png
│
├── koneksi.php
├── index.php
├── tambah.php
├── ubah.php
├── hapus.php
├── style.css
└── README.md
```

### Penjelasan File

| File | Fungsi |
|---|---|
| koneksi.php | Mengatur koneksi PHP dengan database MySQL. |
| index.php | Menampilkan daftar data barang. |
| tambah.php | Menambahkan data barang baru. |
| ubah.php | Memperbarui data barang. |
| hapus.php | Menghapus data barang. |
| style.css | Mengatur desain dan tampilan aplikasi. |
| gambar/ | Menyimpan file gambar produk. |
| screenshots/ | Menyimpan dokumentasi hasil praktikum. |
| README.md | Dokumentasi project. |

---

## 10. CARA INSTALASI DAN MENJALANKAN APLIKASI

Untuk menjalankan aplikasi pada komputer lokal, ikuti langkah berikut.

### Persyaratan

- XAMPP telah terinstal.
- PHP dan MySQL tersedia.
- Browser web.
- Visual Studio Code (opsional untuk mengedit kode).

### Langkah 1 – Menyiapkan Project

Salin folder `lab8_php_database` ke direktori:

```text
C:\xampp\htdocs\
```

### Langkah 2 – Menjalankan XAMPP

Buka XAMPP Control Panel, kemudian aktifkan:

- Apache
- MySQL

### Langkah 3 – Membuat Database

1. Buka browser.
2. Akses `http://localhost/phpmyadmin/`.
3. Buat database bernama `latihan1`.
4. Buat tabel `data_barang` sesuai struktur database.
5. Masukkan data awal jika diperlukan.

### Langkah 4 – Mengatur Koneksi

Pastikan konfigurasi pada `koneksi.php` sesuai dengan database lokal:

```php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "latihan1";
```

Sesuaikan username dan password apabila konfigurasi MySQL lokal berbeda.

### Langkah 5 – Menjalankan Aplikasi

Buka browser dan akses:

```text
http://localhost/lab8_php_database/
```

Aplikasi siap digunakan.

---

## 11. PENGUJIAN SISTEM

Pengujian dilakukan untuk memastikan setiap fitur dapat berjalan sesuai fungsinya.

| No. | Fitur | Skenario Pengujian | Hasil yang Diharapkan |
|---|---|---|---|
| 1 | Koneksi | Membuka koneksi.php | Koneksi database berhasil |
| 2 | Create | Menambahkan barang baru | Data tersimpan di database |
| 3 | Read | Membuka halaman utama | Data barang tampil |
| 4 | Update | Mengubah informasi barang | Data berhasil diperbarui |
| 5 | Delete | Menghapus barang | Data berhasil dihapus |
| 6 | Konfirmasi Delete | Memilih Cancel | Data tidak jadi dihapus |
| 7 | Konfirmasi Delete | Memilih OK | Data dihapus dari database |
| 8 | Gambar | Menampilkan gambar produk | Gambar tampil sesuai data |

---

## 12. DOKUMENTASI HASIL PRAKTIKUM

Seluruh dokumentasi pelaksanaan praktikum disimpan dalam folder `screenshots/`.

Dokumentasi mencakup:
- Pembuatan database dan tabel.
- Pengujian koneksi database.
- Tampilan daftar data barang.
- Formulir penambahan barang.
- Formulir perubahan barang.
- Konfirmasi penghapusan data.
- Hasil setelah penghapusan data.
- Tampilan akhir aplikasi.

---

## 13. KESIMPULAN

Berdasarkan pelaksanaan Praktikum 8, dapat disimpulkan bahwa integrasi PHP dengan database MySQL memungkinkan sebuah aplikasi web melakukan pengelolaan data secara terstruktur dan dinamis.

Melalui pengembangan aplikasi pengelolaan data barang ini, konsep CRUD dapat diterapkan secara langsung untuk menambahkan, menampilkan, memperbarui, dan menghapus informasi yang tersimpan di dalam database.

Selain itu, praktikum ini memberikan pemahaman mengenai penggunaan query SQL, koneksi database menggunakan MySQLi, prepared statement, pengelolaan gambar, serta pembuatan antarmuka aplikasi menggunakan HTML dan CSS.

Dengan demikian, praktikum ini menjadi dasar pemahaman dalam membangun aplikasi web yang terhubung dengan basis data.

---

**Repository:** Lab8Web  
**Project:** PHP dan Database MySQL  
**Developer:** Marisa Puspita Sari