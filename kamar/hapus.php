<?php
require_once '../config/koneksi.php';

$id = $_GET['id'] ?? 0;
$cek = mysqli_fetch_row(mysqli_query($conn,
    "SELECT COUNT(*) FROM penyewa WHERE id_kamar = '$id'"
))[0];

if ($cek > 0) {
    header("Location: index.php?pesan=gagal");
    exit;
}

mysqli_query($conn, "DELETE FROM kamar WHERE id_kamar = '$id'");
header("Location: index.php?pesan=hapus");
exit;
?>