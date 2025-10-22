<?php
$server = "localhost";
$user = "root";
$password = "";
$database = "db_smk";

$koneksi = mysqli_connect($server, $user, $password, $database);

if (!$koneksi) {
    die ("koneksi gagal:" . mysqli_connect_error());  
}
?>