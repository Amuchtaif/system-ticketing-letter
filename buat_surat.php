<?php
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['unit_name'])) {
    header("Location: login.php");
    exit;
}

require_once 'config/db.php';

// Ambil daftar divisi untuk dropdown
$stmt = $pdo->query("SELECT * FROM divisions");
$divisions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Ambil template kop surat dari settings
$stmt = $pdo->query("SELECT * FROM settings WHERE `key` = 'kop_surat'");
$kop_surat = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Surat - Ticket Surat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <h2>Buat Surat Baru</h2>
        <form method="POST" action="auth/process_create_letter.php" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="unit_asal" class="form-label">Unit Asal</label>
                <input type="text" id="unit_asal" class="form-control" value="<?= isset($_SESSION['unit_name']) ? $_SESSION['unit_name'] : 'Unit tidak ditemukan' ?>" readonly>

            </div>

            <div class="mb-3">
                <label for="jenis_surat" class="form-label">Jenis Surat</label>
                <select id="jenis_surat" class="form-select" name="jenis_surat" required>
                    <option value="masuk">Surat Masuk</option>
                    <option value="keluar">Surat Keluar</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="divisi_tujuan" class="form-label">Divisi Tujuan</label>
                <select id="divisi_tujuan" class="form-select" name="divisi_tujuan" required>
                        <option>--PILIH--</option>
                    <?php foreach ($divisions as $division): ?>
                        <option value="<?= $division['code'] ?>"><?= $division['name'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="perihal" class="form-label">Perihal</label>
                <input type="text" id="perihal" class="form-control" name="perihal" required>
            </div>

            <div class="mb-3">
                <label for="lampiran" class="form-label">Lampiran</label>
                <input type="file" id="lampiran" class="form-control" name="lampiran">
            </div>

            <div class="mb-3">
                <label for="kop_surat" class="form-label">Kop Surat</label>
                <select id="kop_surat" class="form-select" name="kop_surat">
                    <option value="default"><?= $kop_surat ? $kop_surat['value'] : 'Kop Surat Default' ?></option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">Simpan Surat</button>
            <a href="dashboard.php" class="btn btn-primary">Kembali</a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
