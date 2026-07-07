<?php
require_once '../config/koneksi.php';

// Hanya kamar yang tersedia
$kamar = mysqli_query($conn,
    "SELECT * FROM kamar WHERE status = 'tersedia' ORDER BY nomor_kamar ASC"
);

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama       = trim($_POST['nama']);
    $no_hp      = trim($_POST['no_hp']);
    $email      = trim($_POST['email']);
    $alamat     = trim($_POST['alamat_asal']);
    $id_kamar   = $_POST['id_kamar'];
    $tgl_masuk  = $_POST['tanggal_masuk'];
    $tgl_keluar = $_POST['tanggal_keluar'];

    if ($nama == '' || $id_kamar == '' || $tgl_masuk == '') {
        $error = "Harap isi semua field yang wajib diisi!";
    } else {
        $query = "INSERT INTO penyewa
                    (nama, no_hp, email, alamat_asal, id_kamar, tanggal_masuk, tanggal_keluar)
                  VALUES
                    ('$nama','$no_hp','$email','$alamat','$id_kamar','$tgl_masuk','$tgl_keluar')";

        if (mysqli_query($conn, $query)) {
            // Otomatis ubah status kamar jadi terisi
            mysqli_query($conn,
                "UPDATE kamar SET status='terisi' WHERE id_kamar='$id_kamar'"
            );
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
    <title>Tambah Penyewa — KosManager</title>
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
            <h5>Tambah Penyewa</h5>
            <p>Tambah data penyewa baru</p>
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
                    <i class="fas fa-users me-2 text-primary"></i>
                    Form Tambah Penyewa
                </h6>

                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control"
                                   placeholder="Masukkan nama lengkap"
                                   value="<?= isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : '' ?>"
                                   required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No. HP</label>
                            <input type="text" name="no_hp" class="form-control"
                                   placeholder="Contoh: 08123456789"
                                   value="<?= isset($_POST['no_hp']) ? htmlspecialchars($_POST['no_hp']) : '' ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control"
                                   placeholder="Contoh: nama@email.com"
                                   value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kamar <span class="text-danger">*</span></label>
                            <select name="id_kamar" class="form-select" required>
                                <option value="">-- Pilih Kamar Tersedia --</option>
                                <?php while ($k = mysqli_fetch_assoc($kamar)): ?>
                                <option value="<?= $k['id_kamar'] ?>"
                                    <?= (isset($_POST['id_kamar']) && $_POST['id_kamar'] == $k['id_kamar']) ? 'selected' : '' ?>>
                                    Kamar <?= htmlspecialchars($k['nomor_kamar']) ?>
                                    — <?= htmlspecialchars($k['tipe']) ?>
                                    — Rp <?= number_format($k['harga_per_bulan'], 0, ',', '.') ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Alamat Asal</label>
                            <textarea name="alamat_asal" class="form-control" rows="3"
                                      placeholder="Alamat asal penyewa..."><?= isset($_POST['alamat_asal']) ? htmlspecialchars($_POST['alamat_asal']) : '' ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_masuk" class="form-control"
                                   value="<?= isset($_POST['tanggal_masuk']) ? $_POST['tanggal_masuk'] : date('Y-m-d') ?>"
                                   required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Keluar</label>
                            <input type="date" name="tanggal_keluar" class="form-control"
                                   value="<?= isset($_POST['tanggal_keluar']) ? $_POST['tanggal_keluar'] : '' ?>">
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