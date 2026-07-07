<?php
require_once '../config/koneksi.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nomor      = trim($_POST['nomor_kamar']);
    $tipe       = trim($_POST['tipe']);
    $harga      = trim($_POST['harga_per_bulan']);
    $status     = $_POST['status'];
    $keterangan = trim($_POST['keterangan']);

    if ($nomor == '' || $tipe == '' || $harga == '') {
        $error = "Harap isi semua field yang wajib diisi!";
    } else {
        $query = "INSERT INTO kamar (nomor_kamar, tipe, harga_per_bulan, status, keterangan)
                  VALUES ('$nomor', '$tipe', '$harga', '$status', '$keterangan')";

        if (mysqli_query($conn, $query)) {
            header("Location: index.php?pesan=tambah");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kamar — KosManager</title>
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
            <h5>Tambah Kamar</h5>
            <p>Tambah data kamar baru</p>
        </div>
        <div class="topbar-right">
            <span class="topbar-date">
                <i class="fas fa-calendar-alt me-1"></i><?= date('d M Y') ?>
            </span>
        </div>
    </div>

    <div class="main-content">
        <div class="page-body">

            <div class="mb-3">
                <a href="index.php" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger mb-3">
                    <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
                </div>
            <?php endif; ?>

            <div class="form-card">
                <h6 class="mb-4" style="font-weight:600">
                    <i class="fas fa-door-open me-2 text-primary"></i>
                    Form Tambah Kamar
                </h6>

                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nomor Kamar <span class="text-danger">*</span></label>
                            <input type="text" name="nomor_kamar" class="form-control"
                                   placeholder="Contoh: A1, B2, 101"
                                   value="<?= isset($_POST['nomor_kamar']) ? htmlspecialchars($_POST['nomor_kamar']) : '' ?>"
                                   required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tipe Kamar <span class="text-danger">*</span></label>
                            <input type="text" name="tipe" class="form-control"
                                   placeholder="Contoh: Standard, Deluxe, VIP"
                                   value="<?= isset($_POST['tipe']) ? htmlspecialchars($_POST['tipe']) : '' ?>"
                                   required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Harga per Bulan (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="harga_per_bulan" class="form-control"
                                   placeholder="Contoh: 800000"
                                   value="<?= isset($_POST['harga_per_bulan']) ? htmlspecialchars($_POST['harga_per_bulan']) : '' ?>"
                                   min="0" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="tersedia" <?= (isset($_POST['status']) && $_POST['status'] == 'tersedia') ? 'selected' : '' ?>>Tersedia</option>
                                <option value="terisi"   <?= (isset($_POST['status']) && $_POST['status'] == 'terisi')   ? 'selected' : '' ?>>Terisi</option>
                                <option value="maintenance" <?= (isset($_POST['status']) && $_POST['status'] == 'maintenance') ? 'selected' : '' ?>>Maintenance</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="3"
                                      placeholder="Keterangan tambahan (opsional)..."><?= isset($_POST['keterangan']) ? htmlspecialchars($_POST['keterangan']) : '' ?></textarea>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan
                        </button>
                        <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/script.js"></script>
</body>
</html>