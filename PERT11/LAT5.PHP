
<?php
// Koneksi ke database lat_dbase
$koneksi = mysqli_connect("localhost", "root", "", "lat_dbase");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Mengambil seluruh data mahasiswa
$hasil = mysqli_query($koneksi, "SELECT * FROM tbl_mhs");

if (!$hasil) {
    die("Query gagal: " . mysqli_error($koneksi));
}

// Menampilkan data mahasiswa
while ($data = mysqli_fetch_row($hasil)) {
    echo "$data[0] $data[1] $data[2] $data[3]<br>";
}

// Menutup koneksi
mysqli_close($koneksi);
?>
