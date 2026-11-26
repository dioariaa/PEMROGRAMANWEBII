```php
<!DOCTYPE html>
<html>
<head>
    <title>Contoh Penggunaan UDF</title>
</head>

<body>

<!-- Menentukan Form Input -->
<form method="post">
    Masukkan Bilangan Pertama : <br>
    <input type="text" name="A" size="10">
    <br><br>

    Masukkan Bilangan Kedua : <br>
    <input type="text" name="B" size="10">
    <br><br>

    <input type="submit" value="Hitung">
</form>

<?php

// Mengecek apakah form sudah dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Mengambil nilai dari form
    $A = $_POST["A"];
    $B = $_POST["B"];

    // Function Penjumlahan
    function jumlah($A, $B)
    {
        return $A + $B;
    }

    // Function Pengurangan
    function kurang($A, $B)
    {
        return $A - $B;
    }

    // Function Perkalian
    function kali($A, $B)
    {
        return $A * $B;
    }

    // Function Pembagian
    function bagi($A, $B)
    {
        return $A / $B;
    }

    echo "<br>";
    echo "Bilangan Pertama : " . $A;
    echo "<br>";

    echo "Bilangan Kedua : " . $B;
    echo "<br><br>";

    echo "Hasil Penjumlahan 2 buah bilangan";
    echo "<br>";

    $jumlahbil = jumlah($A, $B);

    printf(
        "Penjumlahan antara : %d + %d = %d",
        $A,
        $B,
        $jumlahbil
    );

    echo "<br><br>";

    echo "Hasil Pengurangan 2 buah bilangan";
    echo "<br>";

    $kurangbil = kurang($A, $B);

    printf(
        "Pengurangan antara : %d - %d = %d",
        $A,
        $B,
        $kurangbil
    );

    echo "<br><br>";

    echo "Hasil Perkalian 2 buah bilangan";
    echo "<br>";

    $kalibil = kali($A, $B);

    printf(
        "Perkalian antara : %d * %d = %d",
        $A,
        $B,
        $kalibil
    );

    echo "<br><br>";

    echo "Hasil Pembagian 2 buah bilangan";
    echo "<br>";

    $bagibil = bagi($A, $B);

    printf(
        "Pembagian antara : %d / %d = %.2f",
        $A,
        $B,
        $bagibil
    );

    echo "<br><br>";
}

?>

</body>
</html>
    