<?php
require_once '../config/koneksi.php';

$pesan = "";
if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] == 'tambah') $pesan = "success|Data kamar berhasil ditambahkan!";
    if ($_GET['pesan'] == 'edit')   $pesan = "success|Data kamar berhasil diperbarui!";
    if ($_GET['pesan'] == 'hapus')  $pesan = "danger|Data kamar berhasil dihapus!";
    if ($_GET['pesan'] == 'gagal')  $pesan = "danger|Kamar tidak bisa dihapus karena masih memiliki penyewa!";
}

$data = mysqli_query($conn,
    "SELECT * FROM kamar ORDER BY id_kamar DESC"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kamar — KosManager</title>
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
            <a href="../kamar/index.php" class="nav-link active">
                <i class="fas fa-door-open"></i> Kamar
            </a>
            <a href="../penyewa/index.php" class="nav-link">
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
            <h5>Kamar</h5>
            <p>Kelola data kamar kos</p>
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
                    <h6><i class="fas fa-door-open me-2 text-primary"></i>Data Kamar</h6>
                    <a href="tambah.php" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-1"></i> Tambah Kamar
                    </a>
                </div>
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width:50px">No</th>
                            <th>No. Kamar</th>
                            <th>Tipe</th>
                            <th>Harga/Bulan</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                            <th style="width:160px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no  = 1;
                    $ada = false;
                    $cls = [
                        'tersedia'    => 'badge-tersedia',
                        'terisi'      => 'badge-terisi',
                        'maintenance' => 'badge-maintenance'
                    ];
                    while ($r = mysqli_fetch_assoc($data)):
                        $ada = true;
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><strong><?= htmlspecialchars($r['nomor_kamar']) ?></strong></td>
                            <td><?= htmlspecialchars($r['tipe']) ?></td>
                            <td>Rp <?= number_format($r['harga_per_bulan'], 0, ',', '.') ?></td>
                            <td>
                                <span class="badge-status <?= $cls[$r['status']] ?>">
                                    <?= ucfirst($r['status']) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($r['keterangan'] ?? '-') ?></td>
                            <td>
                                <a href="edit.php?id=<?= $r['id_kamar'] ?>"
                                   class="btn btn-warning btn-sm me-1">
                                    <i class="fas fa-edit"></i> 
                                </a>
                                <button onclick="konfirmasiHapus('../kamar/hapus.php?id=<?= $r['id_kamar'] ?>')"
                                        class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i> 
                                </button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    <?php if (!$ada): ?>
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <p>Belum ada data kamar. <a href="tambah.php">Tambah sekarang</a></p>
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