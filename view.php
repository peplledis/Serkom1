<?php
include "koneksi.php";

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = $_GET['id'];
$query = "SELECT * FROM siswa WHERE id = '$id'";
$result = $koneksi->query($query);

if (!$result || $result->num_rows == 0) {
    echo "<p>Data tidak ditemukan.</p>";
    exit();
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Siswa</title>
    <link rel="stylesheet" href="src/css/style5.css">
</head>
<body>

<header>
        <div class="container">
            <div class="logo-container">
                <img src="src/img/smkn-2-bandung-logo-vocational-school-indonesian-art-and-culture-institute-of-bandung-others-4a4f4934b6257a5b9b98b3113b920237 - Copy.png" alt="Logo SMKN 2 Bandung" class="logo-img">
                <p class="logo-text">SMKN 2 BANDUNG</p>
            </div>
            <nav class="nav-menu">
                <a href="HomePage.php">Beranda</a>
                <a href="DataSiswa.php">Data Siswa</a>
                <a href="#">Guru</a>
                <a href="#">Jurusan</a>
                <a href="login.php" class="login-btn">Logout</a>
            </nav>
        </div>
    </header>

<div class="detail-container">
    <h2>Detail Siswa</h2>
    <div class="detail-info">
        <div class="info-item"><span class="label">NIS</span><span class="value"><?= $row['nis']; ?></span></div>
        <div class="info-item"><span class="label">Nama</span><span class="value"><?= $row['nama']; ?></span></div>
        <div class="info-item"><span class="label">Jurusan</span><span class="value"><?= $row['jurusan']; ?></span></div>
        <div class="info-item"><span class="label">Alamat</span><span class="value"><?= $row['alamat']; ?></span></div>
    </div>

    <div class="action-buttons">
        <a href="dashboard.php" class="btn btn-back">← Kembali</a>
        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-edit">Edit</a>
    </div>
</div>

<footer>
        <div class="footer-container">
            <p>© 2025 SMKN 2 Bandung | Sistem Informasi Manajemen Siswa</p>
        </div>
</footer>

</body>
</html>
