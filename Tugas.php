<?php
// Fungsi untuk menampilkan deret dengan label dan angka random di posisi '?'
function tampilkanDeret($label, $deret, $jumlah_tanya) {
    echo "<b>Deret $label:</b> ";
    foreach ($deret as $nilai) {
        echo $nilai . " ";
    }
    // tambahkan angka random untuk mengganti '?'
    for ($i = 0; $i < $jumlah_tanya; $i++) {
        $random = rand(1, 50); // angka acak antara 1–50
        echo $random . " ";
    }
    echo "<br>";
}

// Deret sesuai soal
$deret_a = [4, 6, 9, 13, 18];
$deret_b = [2, 2, 3, 3, 4];
$deret_c = [1, 9, 2, 10, 3];

// Jumlah tanda tanya di setiap deret
$tanya = 2;

// Tampilkan hasil
echo "<h3>Program Deret Angka dengan Angka Random PHP</h3>";
tampilkanDeret("a", $deret_a, $tanya);
tampilkanDeret("b", $deret_b, $tanya);
tampilkanDeret("c", $deret_c, $tanya);
?>
