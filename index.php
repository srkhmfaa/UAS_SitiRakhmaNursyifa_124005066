<?php
require_once 'config/koneksi.php';

$total_kamar      = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM kamar"))[0];
$total_penyewa    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM penyewa"))[0];
$total_pembayaran = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM pembayaran"))[0];

$kamar_terbaru = mysqli_query($conn,
    "SELECT * FROM kamar ORDER BY id_kamar DESC LIMIT 5"
);

$bayar_terbaru = mysqli_query($conn,
    "SELECT pb.*, p.nama, k.nomor_kamar
     FROM pembayaran pb
     JOIN penyewa p ON pb.id_penyewa = p.id_penyewa
     JOIN kamar k   ON p.id_kamar    = k.id_kamar
     ORDER BY pb.id_pembayaran DESC LIMIT 5"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — KosManager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body>
<div class="wrapper">
    <aside class="sidebar">
        <a href="index.php" class="sidebar-brand">
            <div class="brand-title">KosManager</div>
            <div class="brand-sub">Sistem Pengelolaan Kos</div>
        </a>
        <div class="sidebar-menu">
            <div class="menu-label">Menu Utama</div>
            <a href="index.php" class="nav-link active">
                <i class="fas fa-chart-pie"></i> Dashboard
            </a>
            <div class="menu-label">Manajemen</div>
            <a href="kamar/index.php" class="nav-link">
                <i class="fas fa-door-open"></i> Kamar
            </a>
            <a href="penyewa/index.php" class="nav-link">
                <i class="fas fa-users"></i> Penyewa
            </a>
            <a href="pembayaran/index.php" class="nav-link">
                <i class="fas fa-file-invoice-dollar"></i> Pembayaran
            </a>
        </div>
        <div class="sidebar-footer">&copy; <?= date('Y') ?> KosManager</div>
    </aside>

    <div class="topbar">
        <div class="topbar-left">
            <h5>Dashboard</h5>
            <p>Selamat datang di Sistem Pengelolaan Kos</p>
        </div>
        <div class="topbar-right">
            <span class="topbar-date">
                <i class="fas fa-calendar-alt me-1"></i><?= date('d M Y') ?>
            </span>
        </div>
    </div>

    <div class="main-content">
        <div class="page-body">
            <div class="row g-3 mb-4">
                <div class="col-sm-4">
                    <a href="kamar/index.php" class="stat-card">
                        <div class="stat-icon icon-blue">
                            <i class="fas fa-door-open"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?= $total_kamar ?></h3>
                            <p>Total Kamar</p>
                        </div>
                    </a>
                </div>
                <div class="col-sm-4">
                    <a href="penyewa/index.php" class="stat-card">
                        <div class="stat-icon icon-indigo">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?= $total_penyewa ?></h3>
                            <p>Total Penyewa</p>
                        </div>
                    </a>
                </div>
                <div class="col-sm-4">
                    <a href="pembayaran/index.php" class="stat-card">
                        <div class="stat-icon icon-cyan">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?= $total_pembayaran ?></h3>
                            <p>Total Pembayaran</p>
                        </div>
                    </a>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-lg-5">
                    <div class="table-card">
                        <div class="table-card-header">
                            <h6>
                                <i class="fas fa-door-open me-2 text-primary"></i>
                                Kamar Terbaru
                            </h6>
                            <a href="kamar/index.php"
                               class="btn btn-outline-secondary btn-sm">Lihat Semua</a>
                        </div>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>No. Kamar</th>
                                    <th>Tipe</th>
                                    <th>Harga</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            $cls = [
                                'tersedia'    => 'badge-tersedia',
                                'terisi'      => 'badge-terisi',
                                'maintenance' => 'badge-maintenance'
                            ];
                            $ada = false;
                            while ($r = mysqli_fetch_assoc($kamar_terbaru)):
                                $ada = true;
                            ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($r['nomor_kamar']) ?></strong></td>
                                    <td><?= htmlspecialchars($r['tipe']) ?></td>
                                    <td>Rp <?= number_format($r['harga_per_bulan'],0,',','.') ?></td>
                                    <td>
                                        <span class="badge-status <?= $cls[$r['status']] ?>">
                                            <?= ucfirst($r['status']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                            <?php if (!$ada): ?>
                                <tr>
                                    <td colspan="4">
                                        <div class="empty-state">
                                            <i class="fas fa-inbox"></i>
                                            <p>Belum ada data kamar</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="table-card">
                        <div class="table-card-header">
                            <h6>
                                <i class="fas fa-file-invoice-dollar me-2 text-primary"></i>
                                Pembayaran Terbaru
                            </h6>
                            <a href="pembayaran/index.php"
                               class="btn btn-outline-secondary btn-sm">Lihat Semua</a>
                        </div>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Penyewa</th>
                                    <th>Kamar</th>
                                    <th>Bulan</th>
                                    <th>Jumlah</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            $ada2 = false;
                            while ($r = mysqli_fetch_assoc($bayar_terbaru)):
                                $ada2 = true;
                            ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($r['nama']) ?></strong></td>
                                    <td><?= htmlspecialchars($r['nomor_kamar']) ?></td>
                                    <td><?= htmlspecialchars($r['bulan_bayar']) ?></td>
                                    <td>Rp <?= number_format($r['jumlah'],0,',','.') ?></td>
                                    <td>
                                        <span class="badge-status <?= $r['status'] == 'lunas' ? 'badge-lunas' : 'badge-belum' ?>">
                                            <?= ucfirst($r['status']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                            <?php if (!$ada2): ?>
                                <tr>
                                    <td colspan="5">
                                        <div class="empty-state">
                                            <i class="fas fa-inbox"></i>
                                            <p>Belum ada data pembayaran</p>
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
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/script.js"></script>
</body>
</html>