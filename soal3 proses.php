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
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nama = $_POST['nama'];
        $tempat = $_POST['tempat_lahir'];
        $tgl = $_POST['tgl'];
        $bln = $_POST['bln'];
        $thn = $_POST['thn'];
        $alamat = $_POST['alamat'];
        $jk = $_POST['jk'];
        $asal = $_POST['asal_sekolah'];
        $nilai = $_POST['nilai_uan'];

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