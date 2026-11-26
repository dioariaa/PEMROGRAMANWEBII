
<?php
// Koneksi ke server MySQL
$con = mysqli_connect("localhost", "root", "", "lat_dbase");

if (!$con) {
    die("Could not connect: " . mysqli_connect_error());
}

// Input data Glenn
$sql1 = "INSERT INTO tbl_mhs (FirstName, LastName, Age)
         VALUES ('Glenn', 'Gandari', 32)";

if (mysqli_query($con, $sql1)) {
    echo "Data Glenn berhasil ditambahkan.<br>";
} else {
    echo "Gagal menambahkan data Glenn: " . mysqli_error($con) . "<br>";
}

// Input data Karina
$sql2 = "INSERT INTO tbl_mhs (FirstName, LastName, Age)
         VALUES ('Karina', 'Suwandi', 29)";

if (mysqli_query($con, $sql2)) {
    echo "Data Karina berhasil ditambahkan.";
} else {
    echo "Gagal menambahkan data Karina: " . mysqli_error($con);
}

// Menutup koneksi
mysqli_close($con);
?>
