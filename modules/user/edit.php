<?php
require_once __DIR__ . '/../../config/koneksi.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Ambil data barang
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM data_barang WHERE id_barang = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data barang tidak ditemukan.");
}

// Proses update
if (isset($_POST['submit'])) {

    $nama       = $_POST['nama'];
    $kategori   = $_POST['kategori'];
    $harga_jual = $_POST['harga_jual'];
    $harga_beli = $_POST['harga_beli'];
    $stok       = $_POST['stok'];

    $sql = "UPDATE data_barang
            SET nama=?, kategori=?, harga_jual=?,
                harga_beli=?, stok=?
            WHERE id_barang=?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssddii",
        $nama,
        $kategori,
        $harga_jual,
        $harga_beli,
        $stok,
        $id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php?page=user/list");
        exit;
    } else {
        echo "Gagal mengubah data.";
    }
}
?>

<h1>Ubah Barang</h1>

<div class="main">

    <form method="post"
          action="index.php?page=user/edit&id=<?= $id; ?>">

        <div class="input">
            <label>Nama Barang</label>

            <input type="text"
                   name="nama"
                   value="<?= htmlspecialchars($data['nama']); ?>"
                   required>
        </div>

        <div class="input">
            <label>Kategori</label>

            <select name="kategori" required>

                <?php
                $kategoriList = [
                    'Komputer',
                    'Elektronik',
                    'Hand Phone'
                ];

                foreach ($kategoriList as $kategori):
                ?>

                    <option value="<?= $kategori; ?>"
                        <?= $data['kategori'] == $kategori
                            ? 'selected'
                            : ''; ?>>

                        <?= $kategori; ?>

                    </option>

                <?php endforeach; ?>

            </select>
        </div>

        <div class="input">
            <label>Harga Jual</label>

            <input type="number"
                   name="harga_jual"
                   value="<?= htmlspecialchars($data['harga_jual']); ?>"
                   required>
        </div>

        <div class="input">
            <label>Harga Beli</label>

            <input type="number"
                   name="harga_beli"
                   value="<?= htmlspecialchars($data['harga_beli']); ?>"
                   required>
        </div>

        <div class="input">
            <label>Stok</label>

            <input type="number"
                   name="stok"
                   value="<?= htmlspecialchars($data['stok']); ?>"
                   required>
        </div>

        <div class="submit">

            <button type="submit" name="submit">
                Simpan Perubahan
            </button>

            <a href="index.php?page=user/list">
                Kembali
            </a>

        </div>

    </form>

</div>