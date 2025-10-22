<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "db_smk";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$query = "SELECT * FROM siswa";
$result = $conn->query($query);

if (!$result) {
    die("Query error: " . $conn->error);
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa | SMKN 2 Bandung</title>
    <link rel="stylesheet" href="src/css/style3.css">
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
                <a href="#">Guru</a>
                <a href="#">Jurusan</a>
                <a href="login.php" class="login-btn">Login</a>
            </nav>
        </div>
    </header>

    <main class="main-section">
        <div class="table-container">
            <h2>📋 Data Siswa SMKN 2 Bandung</h2>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Jurusan</th>
                        <th>Alamat</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) { ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $row['nis'] ?></td>
                                <td><?= $row['nama'] ?></td>
                                <td><?= $row['jurusan'] ?></td>
                                <td><?= $row['alamat'] ?></td>
                            </tr>
                        <?php }
                    } else { ?>
                        <tr>
                            <td colspan="5" class="no-data">Belum ada data siswa.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </main>


    <footer>
        <div class="footer-container">
            <p>© 2025 SMKN 2 Bandung | Sistem Informasi Manajemen Siswa</p>
        </div>
    </footer>

</body>
</html>

<?php
$conn->close();
?>
