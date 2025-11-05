<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hitung Saldo Akhir Tabungan</title>
</head>
<body>

<div class="container">
    <h2>Hitung Saldo Akhir Tabungan</h2>
    <form method="post" action="">
        <label for="saldo_awal">Saldo Awal (Rp):</label>
        <input type="number" name="saldo_awal" id="saldo_awal" placeholder="Contoh: 1000000" required>

        <label for="bunga">Bunga per Bulan (%):</label>
        <input type="number" step="0.01" name="bunga" id="bunga" placeholder="Contoh: 0.25" required>

        <label for="bulan">Lama Menabung (bulan):</label>
        <input type="number" name="bulan" id="bulan" placeholder="Contoh: 11" required>

        <input type="submit" name="hitung" value="Hitung" class="btn submit">
        <input type="reset" value="Reset" class="btn reset">
    </form>

    <?php
    if (isset($_POST['hitung'])) {
        $saldo_awal = $_POST['saldo_awal'];
        $bunga = $_POST['bunga'];
        $bulan = $_POST['bulan'];

        // Rumus bunga majemuk: saldo akhir = saldo_awal * (1 + bunga/100)^bulan
        $saldo_akhir = $saldo_awal * pow((1 + ($bunga / 100)), $bulan);

        echo "<div class='result'>";
        echo "Saldo awal: Rp " . number_format($saldo_awal, 0, ',', '.') . "<br>";
        echo "Bunga per bulan: " . $bunga . "%<br>";
        echo "Lama menabung: " . $bulan . " bulan<br>";
        echo "<hr>";
        echo "Saldo akhir setelah $bulan bulan adalah: <br><strong>Rp " . number_format($saldo_akhir, 0, ',', '.') . "</strong>";
        echo "</div>";
    }
    ?>
</div>

</body>
</html>