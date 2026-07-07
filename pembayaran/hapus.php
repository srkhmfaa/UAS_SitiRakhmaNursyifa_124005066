<?php
require_once '../config/koneksi.php';

$id = $_GET['id'] ?? 0;

mysqli_query($conn, "DELETE FROM pembayaran WHERE id_pembayaran = '$id'");
header("Location: index.php?pesan=hapus");
exit;
?>