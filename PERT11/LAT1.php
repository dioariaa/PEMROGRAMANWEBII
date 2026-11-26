
<?php
// hostname atau IP server
$servername = "localhost";

// username dan password
$dbusername = "root";
$dbpassword = "";

// koneksi ke server MySQL
$link = mysqli_connect($servername, $dbusername, $dbpassword);

if (!$link) {
    die("Tidak dapat terhubung ke server: " . mysqli_connect_error());
}

echo "OK....koneksi berhasil";
?>
