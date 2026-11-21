
<?php
include_once 'koneksi.php';

if (isset($_POST['submit'])) {

    $nama       = $_POST['nama'];
    $kategori   = $_POST['kategori'];
    $harga_jual = $_POST['harga_jual'];
    $harga_beli = $_POST['harga_beli'];
    $stok       = $_POST['stok'];

    $gambar = null;

    // Upload gambar jika dipilih
    if (isset($_FILES['file_gambar']) &&
        $_FILES['file_gambar']['error'] == 0) {

        $filename = basename($_FILES['file_gambar']['name']);
        $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename);

        $destination = __DIR__ . '/gambar/' . $filename;

        if (move_uploaded_file(
            $_FILES['file_gambar']['tmp_name'],
            $destination
        )) {
            $gambar = 'gambar/' . $filename;
        }
    }

    // Query INSERT menggunakan prepared statement
    $sql = "INSERT INTO data_barang
            (nama, kategori, harga_jual, harga_beli, stok, gambar)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssddis",
        $nama,
        $kategori,
        $harga_jual,
        $harga_beli,
        $stok,
        $gambar
    );

    if (mysqli_stmt_execute($stmt)) {
        header('Location: index.php');
        exit;
    } else {
        echo "Gagal menambahkan data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>
    <link href="style.css" rel="stylesheet">
</head>
<body>

<div class="container">
    <h1>Tambah Barang</h1>

    <div class="main">
        <form method="post" action="tambah.php"
              enctype="multipart/form-data">

            <div class="input">
                <label>Nama Barang</label>
                <input type="text" name="nama" required>
            </div>

            <div class="input">
                <label>Kategori</label>
                <select name="kategori" required>
                    <option value="Komputer">Komputer</option>
                    <option value="Elektronik">Elektronik</option>
                    <option value="Hand Phone">Hand Phone</option>
                </select>
            </div>

            <div class="input">
                <label>Harga Jual</label>
                <input type="number" name="harga_jual" required>
            </div>

            <div class="input">
                <label>Harga Beli</label>
                <input type="number" name="harga_beli" required>
            </div>

            <div class="input">
                <label>Stok</label>
                <input type="number" name="stok" required>
            </div>

            <div class="input">
                <label>File Gambar</label>
                <input type="file" name="file_gambar"
                       accept="image/*">
            </div>

            <div class="submit">
                <input type="submit" name="submit" value="Simpan">
                <a href="index.php">Kembali</a>
            </div>

        </form>
    </div>
</div>

</body>
</html>
