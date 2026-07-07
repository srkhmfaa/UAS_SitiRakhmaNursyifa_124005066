<?php
require_once '../config/koneksi.php';

$id   = $_GET['id'] ?? 0;
$data = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM penyewa WHERE id_penyewa = '$id'"
));

if (!$data) {
    header("Location: index.php");
    exit;
}

// Kamar tersedia + kamar yang sedang dipakai penyewa ini
$kamar = mysqli_query($conn,
    "SELECT * FROM kamar
     WHERE status = 'tersedia' OR id_kamar = '{$data['id_kamar']}'
     ORDER BY nomor_kamar ASC"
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
        // Jika kamar diganti
        if ($id_kamar != $data['id_kamar']) {
            // Kamar lama jadi tersedia
            mysqli_query($conn,
                "UPDATE kamar SET status='tersedia' WHERE id_kamar='{$data['id_kamar']}'"
            );
            // Kamar baru jadi terisi
            mysqli_query($conn,
                "UPDATE kamar SET status='terisi' WHERE id_kamar='$id_kamar'"
            );
        }

        $query = "UPDATE penyewa
                  SET nama='$nama', no_hp='$no_hp', email='$email',
                      alamat_asal='$alamat', id_kamar='$id_kamar',
                      tanggal_masuk='$tgl_masuk', tanggal_keluar='$tgl_keluar'
                  WHERE id_penyewa='$id'";

        if (mysqli_query($conn, $query)) {
            header("Location: index.php?pesan=edit");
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
    <title>Edit Penyewa — KosManager</title>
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
            <h5>Edit Penyewa</h5>
            <p>Perbarui data penyewa</p>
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
                    <i class="fas fa-edit me-2 text-primary"></i>
                    Form Edit Penyewa
                </h6>

                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control"
                                   value="<?= htmlspecialchars($data['nama']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No. HP</label>
                            <input type="text" name="no_hp" class="form-control"
                                   value="<?= htmlspecialchars($data['no_hp'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control"
                                   value="<?= htmlspecialchars($data['email'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kamar <span class="text-danger">*</span></label>
                            <select name="id_kamar" class="form-select" required>
                                <option value="">-- Pilih Kamar --</option>
                                <?php while ($k = mysqli_fetch_assoc($kamar)): ?>
                                <option value="<?= $k['id_kamar'] ?>"
                                    <?= $data['id_kamar'] == $k['id_kamar'] ? 'selected' : '' ?>>
                                    Kamar <?= htmlspecialchars($k['nomor_kamar']) ?>
                                    — <?= htmlspecialchars($k['tipe']) ?>
                                    — Rp <?= number_format($k['harga_per_bulan'], 0, ',', '.') ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Alamat Asal</label>
                            <textarea name="alamat_asal" class="form-control"
                                      rows="3"><?= htmlspecialchars($data['alamat_asal'] ?? '') ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_masuk" class="form-control"
                                   value="<?= $data['tanggal_masuk'] ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Keluar</label>
                            <input type="date" name="tanggal_keluar" class="form-control"
                                   value="<?= $data['tanggal_keluar'] ?? '' ?>">
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update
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