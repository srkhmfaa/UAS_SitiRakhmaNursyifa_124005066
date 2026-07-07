<?php
require_once '../config/koneksi.php';

$pesan = "";
if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] == 'tambah') $pesan = "success|Data penyewa berhasil ditambahkan!";
    if ($_GET['pesan'] == 'edit')   $pesan = "success|Data penyewa berhasil diperbarui!";
    if ($_GET['pesan'] == 'hapus')  $pesan = "danger|Data penyewa berhasil dihapus!";
    if ($_GET['pesan'] == 'gagal')  $pesan = "danger|Penyewa tidak bisa dihapus karena masih memiliki data pembayaran!";
}

$data = mysqli_query($conn,
    "SELECT p.*, k.nomor_kamar, k.tipe, k.harga_per_bulan
     FROM penyewa p
     LEFT JOIN kamar k ON p.id_kamar = k.id_kamar
     ORDER BY p.id_penyewa DESC"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penyewa — KosManager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/style.css" rel="stylesheet">
</head>
<body>
<div class="wrapper">
    <aside class="sidebar">
        <a href="../index.php" class="sidebar-brand">
            <div class="brand-icon"><i class="fas fa-home"></i></div>
            <div class="brand-title">KosManager</div>
            <div class="brand-sub">Sistem Pengelolaan Kos</div>
        </a>
        <div class="sidebar-menu">
            <div class="menu-label">Menu Utama</div>
            <a href="../index.php" class="nav-link">
                <i class="fas fa-chart-pie"></i> Dashboard
            </a>
            <div class="menu-label">Manajemen</div>
            <a href="../kamar/index.php" class="nav-link">
                <i class="fas fa-door-open"></i> Kamar
            </a>
            <a href="../penyewa/index.php" class="nav-link active">
                <i class="fas fa-users"></i> Penyewa
            </a>
            <a href="../pembayaran/index.php" class="nav-link">
                <i class="fas fa-file-invoice-dollar"></i> Pembayaran
            </a>
        </div>
        <div class="sidebar-footer">&copy; <?= date('Y') ?> KosManager</div>
    </aside>

    <div class="topbar">
        <div class="topbar-left">
            <h5>Penyewa</h5>
            <p>Kelola data penyewa kos</p>
        </div>
        <div class="topbar-right">
            <span class="topbar-date">
                <i class="fas fa-calendar-alt me-1"></i><?= date('d M Y') ?>
            </span>
        </div>
    </div>

    <div class="main-content">
        <div class="page-body">

            <?php if ($pesan): ?>
                <?php [$type, $msg] = explode('|', $pesan); ?>
                <div class="alert alert-<?= $type ?> mb-3">
                    <i class="fas fa-<?= $type == 'success' ? 'check-circle' : 'exclamation-circle' ?> me-2"></i>
                    <?= $msg ?>
                </div>
            <?php endif; ?>

            <div class="table-card">
                <div class="table-card-header">
                    <h6><i class="fas fa-users me-2 text-primary"></i>Data Penyewa</h6>
                    <a href="tambah.php" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-1"></i> Tambah Penyewa
                    </a>
                </div>
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width:50px">No</th>
                            <th>Nama</th>
                            <th>No. HP</th>
                            <th>Email</th>
                            <th>Kamar</th>
                            <th>Tgl Masuk</th>
                            <th>Tgl Keluar</th>
                            <th style="width:160px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no  = 1;
                    $ada = false;
                    while ($r = mysqli_fetch_assoc($data)):
                        $ada = true;
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><strong><?= htmlspecialchars($r['nama']) ?></strong></td>
                            <td><?= htmlspecialchars($r['no_hp'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($r['email'] ?? '-') ?></td>
                            <td>
                                <?php if ($r['nomor_kamar']): ?>
                                    <span class="badge-status badge-terisi">
                                        <?= htmlspecialchars($r['nomor_kamar']) ?>
                                        (<?= htmlspecialchars($r['tipe']) ?>)
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?= $r['tanggal_masuk']
                                    ? date('d/m/Y', strtotime($r['tanggal_masuk']))
                                    : '-' ?>
                            </td>
                            <td>
                                <?= $r['tanggal_keluar']
                                    ? date('d/m/Y', strtotime($r['tanggal_keluar']))
                                    : '-' ?>
                            </td>
                            <td>
                                <a href="edit.php?id=<?= $r['id_penyewa'] ?>"
                                   class="btn btn-warning btn-sm me-1">
                                    <i class="fas fa-edit"></i> 
                                </a>
                                <button onclick="konfirmasiHapus('../penyewa/hapus.php?id=<?= $r['id_penyewa'] ?>')"
                                        class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i> 
                                </button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    <?php if (!$ada): ?>
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <p>Belum ada data penyewa. <a href="tambah.php">Tambah sekarang</a></p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/script.js"></script>
</body>
</html>