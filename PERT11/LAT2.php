
<?php
// Koneksi ke server MySQL
$koneksi = mysqli_connect("localhost", "root", "");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Nama database
$dbname = "lat_dbase";

// Membuat database jika belum ada
$sql = "CREATE DATABASE IF NOT EXISTS `$dbname`";

$cek = mysqli_query($koneksi, $sql);

if ($cek) {
    echo "Database $dbname berhasil dibuat";
} else {
    die("Couldn't Create Database: " . mysqli_error($koneksi));
}

mysqli_close($koneksi);
?>

<br><br>
<a href="index.php">&larr; Kembali ke daftar latihan</a>
