<?php
require_once '../config/koneksi.php';

$penyewa = mysqli_query($conn,
    "SELECT p.*, k.nomor_kamar, k.harga_per_bulan
     FROM penyewa p
     JOIN kamar k ON p.id_kamar = k.id_kamar
     ORDER BY p.nama ASC"
);

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_penyewa  = $_POST['id_penyewa'];
    $bulan_bayar = trim($_POST['bulan_bayar']);
    $jumlah      = trim($_POST['jumlah']);
    $tgl_bayar   = $_POST['tanggal_bayar'];
    $metode      = $_POST['metode'];
    $status      = $_POST['status'];

    if ($id_penyewa == '' || $bulan_bayar == '' || $jumlah == '' || $tgl_bayar == '') {
        $error = "Harap isi semua field yang wajib diisi!";
    } else {
        $query = "INSERT INTO pembayaran
                    (id_penyewa, bulan_bayar, jumlah, tanggal_bayar, metode, status)
                  VALUES
                    ('$id_penyewa','$bulan_bayar','$jumlah','$tgl_bayar','$metode','$status')";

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
    <title>Tambah Pembayaran — KosManager</title>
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
            <a href="../penyewa/index.php" class="nav-link">
                <i class="fas fa-users"></i> Penyewa
            </a>
            <a href="../pembayaran/index.php" class="nav-link active">
                <i class="fas fa-file-invoice-dollar"></i> Pembayaran
            </a>
        </div>
        <div class="sidebar-footer">&copy; <?= date('Y') ?> KosManager</div>
    </aside>

    <div class="topbar">
        <div class="topbar-left">
            <h5>Tambah Pembayaran</h5>
            <p>Tambah data pembayaran baru</p>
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
                    <i class="fas fa-file-invoice-dollar me-2 text-primary"></i>
                    Form Tambah Pembayaran
                </h6>

                <form method="POST">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Penyewa <span class="text-danger">*</span></label>
                            <select name="id_penyewa" id="selectPenyewa"
                                    class="form-select" required
                                    onchange="isiHarga(this)">
                                <option value="">-- Pilih Penyewa --</option>
                                <?php while ($p = mysqli_fetch_assoc($penyewa)): ?>
                                <option value="<?= $p['id_penyewa'] ?>"
                                        data-harga="<?= $p['harga_per_bulan'] ?>"
                                    <?= (isset($_POST['id_penyewa']) && $_POST['id_penyewa'] == $p['id_penyewa']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($p['nama']) ?>
                                    (Kamar <?= htmlspecialchars($p['nomor_kamar']) ?>)
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Bulan Bayar <span class="text-danger">*</span></label>
                            <input type="month" name="bulan_bayar" class="form-control"
                                   value="<?= isset($_POST['bulan_bayar']) ? $_POST['bulan_bayar'] : date('Y-m') ?>"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Jumlah (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="jumlah" id="inputJumlah"
                                   class="form-control"
                                   placeholder="Otomatis dari harga kamar"
                                   value="<?= isset($_POST['jumlah']) ? $_POST['jumlah'] : '' ?>"
                                   min="0" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tanggal Bayar <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_bayar" class="form-control"
                                   value="<?= isset($_POST['tanggal_bayar']) ? $_POST['tanggal_bayar'] : date('Y-m-d') ?>"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Metode <span class="text-danger">*</span></label>
                            <select name="metode" class="form-select" required>
                                <option value="">-- Pilih Metode --</option>
                                <option value="tunai"
                                    <?= (isset($_POST['metode']) && $_POST['metode'] == 'tunai') ? 'selected' : '' ?>>
                                    Tunai
                                </option>
                                <option value="transfer"
                                    <?= (isset($_POST['metode']) && $_POST['metode'] == 'transfer') ? 'selected' : '' ?>>
                                    Transfer
                                </option>
                                <option value="dompet digital"
                                    <?= (isset($_POST['metode']) && $_POST['metode'] == 'dompet digital') ? 'selected' : '' ?>>
                                    Dompet Digital
                                </option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="lunas"
                                    <?= (isset($_POST['status']) && $_POST['status'] == 'lunas') ? 'selected' : '' ?>>
                                    Lunas
                                </option>
                                <option value="belum lunas"
                                    <?= (isset($_POST['status']) && $_POST['status'] == 'belum lunas') ? 'selected' : '' ?>>
                                    Belum Lunas
                                </option>
                            </select>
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
<script>
function isiHarga(select) {
    const harga = select.options[select.selectedIndex].dataset.harga;
    document.getElementById('inputJumlah').value = harga ? harga : '';
}
</script>
</body>
</html>