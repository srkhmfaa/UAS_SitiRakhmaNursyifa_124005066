<?php
require_once '../config/koneksi.php';

$id = $_GET['id'] ?? 0;
$cek = mysqli_fetch_row(mysqli_query($conn,
    "SELECT COUNT(*) FROM pembayaran WHERE id_penyewa = '$id'"
))[0];

if ($cek > 0) {
    header("Location: index.php?pesan=gagal");
    exit;
}

$penyewa = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT id_kamar FROM penyewa WHERE id_penyewa = '$id'"
));

if ($penyewa && $penyewa['id_kamar']) {
    mysqli_query($conn,
        "UPDATE kamar SET status='tersedia' WHERE id_kamar='{$penyewa['id_kamar']}'"
    );
}

mysqli_query($conn, "DELETE FROM penyewa WHERE id_penyewa = '$id'");
header("Location: index.php?pesan=hapus");
exit;
?>