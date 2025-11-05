<html>
<head>
    <title>Menghitung Komisi Salesman</title>
</head>
<body>

<h1>Menghitung Komisi Salesman</h1>

<?php
// Membaca nilai input dari form
$nilaiJual = $_POST['penjualan'];     // Nilai total penjualan
$prosenKomisi = $_POST['komisi'];    // Persentase komisi

// Menghitung komisi
$komisi = $nilaiJual * $prosenKomisi / 100;

// Menampilkan hasil
echo "<p>Nilai penjualan salesman : Rp. $nilaiJual</p>";
echo "<p>Prosentase Komisi : $prosenKomisi %</p>";
echo "<p>Komisi yang didapat salesman adalah : Rp. $komisi</p>";
?>

</body>
</html>