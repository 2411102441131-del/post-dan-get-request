<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pendaftaran Mahasiswa Baru</title>
</head>
<body>

<div class="container">
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "GET") {
        $nama = $_GET['nama'];
        $tempat = $_GET['tempat_lahir'];
        $tgl = $_GET['tgl'];
        $bln = $_GET['bln'];
        $thn = $_GET['thn'];
        $alamat = $_GET['alamat'];
        $jk = $_GET['jk'];
        $asal = $_GET['asal_sekolah'];
        $nilai = $_GET['nilai_uan'];

        echo "<h2>Terima Kasih, $nama!</h2>";
        echo "<p>Terimakasih <strong>$nama</strong> sudah mengisi form pendaftaran.</p>";
        echo "<p><strong>Nama Lengkap:</strong> $nama<br>";
        echo "<strong>Tempat Lahir:</strong> $tempat<br>";
        echo "<strong>Tanggal Lahir:</strong> $tgl $bln $thn<br>";
        echo "<strong>Alamat Rumah:</strong> $alamat<br>";
        echo "<strong>Jenis Kelamin:</strong> $jk<br>";
        echo "<strong>Asal Sekolah:</strong> $asal<br>";
        echo "<strong>Nilai UAN:</strong> $nilai</p>";
    } else {
        echo "<p>Silakan isi form pendaftaran terlebih dahulu.</p>";
    }
    ?>
</div>

</body>
</html>