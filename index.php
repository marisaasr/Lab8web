
<?php
include("koneksi.php");

// Query untuk menampilkan data
$sql = 'SELECT * FROM data_barang';
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang</title>
    <link href="style.css" rel="stylesheet">
</head>
<body>

<div class="container">
    <h1>Data Barang</h1>

    <div class="main">
        <a href="tambah.php">Tambah Barang</a>

        <table border="1" cellpadding="10">
            <tr>
                <th>Gambar</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Harga Jual</th>
                <th>Harga Beli</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>

            <?php if ($result): ?>
                <?php while ($row = mysqli_fetch_array($result)): ?>
                <tr>
                   <td>
    <img src="<?= htmlspecialchars($row['gambar']); ?>"
         width="100"
         height="100"
         alt="Gambar Barang">
</td>
                    <td><?= htmlspecialchars($row['nama']); ?></td>
                    <td><?= htmlspecialchars($row['kategori']); ?></td>
                    <td><?= $row['harga_jual']; ?></td>
                    <td><?= $row['harga_beli']; ?></td>
                    <td><?= $row['stok']; ?></td>
                    <td>
                        <a href="ubah.php?id=<?= $row['id_barang']; ?>">Ubah</a>
                        |
                       <a href="hapus.php?id=<?= $row['id_barang']; ?>"
   onclick="return confirm('Yakin ingin menghapus barang ini?')">
   Hapus
</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7">Belum ada data</td>
                </tr>
            <?php endif; ?>

        </table>
    </div>
</div>

</body>
</html>
