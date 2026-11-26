
<?php
// Koneksi ke server MySQL
$koneksi = mysqli_connect("localhost", "root", "");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Mengaktifkan database
if (!mysqli_select_db($koneksi, "lat_dbase")) {
    die("Database lat_dbase tidak ditemukan.");
}

// Membuat tabel
$sql = "CREATE TABLE IF NOT EXISTS tbl_mhs (
    mhsID INT NOT NULL AUTO_INCREMENT,
    PRIMARY KEY (mhsID),
    FirstName VARCHAR(15),
    LastName VARCHAR(15),
    Age INT
)";

if (mysqli_query($koneksi, $sql)) {
    echo "Tabel tbl_mhs berhasil dibuat.<br>";
} else {
    die("Gagal membuat tabel: " . mysqli_error($koneksi));
}

// Input data
$sql_input = "INSERT INTO tbl_mhs (FirstName, LastName, Age)
              VALUES ('Anjar', 'Prabowo', 25)";

if (mysqli_query($koneksi, $sql_input)) {
    echo "Data mahasiswa berhasil ditambahkan.";
} else {
    die("Gagal memasukkan data: " . mysqli_error($koneksi));
}

// Menutup koneksi
mysqli_close($koneksi);
?>
