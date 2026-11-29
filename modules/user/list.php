<?php
require_once __DIR__ . '/../../config/koneksi.php';

// Query untuk menampilkan data barang
$sql = "SELECT * FROM data_barang";
$result = mysqli_query($conn, $sql);
?>

<div class="main">

    <a href="index.php?page=user/add">Tambah Barang</a>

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

        <?php if ($result && mysqli_num_rows($result) > 0): ?>

            <?php while ($row = mysqli_fetch_assoc($result)): ?>

                <tr>
                    <td>
                        <img src="<?= htmlspecialchars($row['gambar']); ?>"
                             width="100"
                             height="100"
                             alt="Gambar Barang">
                    </td>

                    <td><?= htmlspecialchars($row['nama']); ?></td>
                    <td><?= htmlspecialchars($row['kategori']); ?></td>
                    <td><?= htmlspecialchars($row['harga_jual']); ?></td>
                    <td><?= htmlspecialchars($row['harga_beli']); ?></td>
                    <td><?= htmlspecialchars($row['stok']); ?></td>

                    <td>
                        <a href="index.php?page=user/edit&id=<?= $row['id_barang']; ?>">
                            Ubah
                        </a>

                        |

                        <a href="index.php?page=user/delete&id=<?= $row['id_barang']; ?>"
                           onclick="return confirm('Yakin ingin menghapus barang ini?')">
                            Hapus
                        </a>
                    </td>
                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="7">Belum ada data barang.</td>
            </tr>

        <?php endif; ?>

    </table>

</div>