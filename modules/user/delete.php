<?php
require_once __DIR__ . '/../../config/koneksi.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    die("ID barang tidak valid.");
}

$sql = "DELETE FROM data_barang WHERE id_barang = ?";
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: index.php?page=user/list");
    exit;
} else {
    echo "Gagal menghapus data.";
}
?>