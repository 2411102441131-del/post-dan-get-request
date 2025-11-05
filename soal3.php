<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran Mahasiswa Baru - Universitas Muhammadiyah Kalimantan Timur</title>
</head>
<body>

<div class="container">
    <h2>Form Pendaftaran Mahasiswa Baru<br>Universitas Muhammadiyah Kalimantan Timur
</h2>

    <form method="post" action="soal3 proses.php">
        <!-- Nama Lengkap -->
        <label for="nama">Nama Lengkap:</label>
        <input type="text" name="nama" id="nama" required>

        <!-- Tempat Lahir -->
        <label for="tempat_lahir">Tempat Lahir:</label>
        <input type="text" name="tempat_lahir" id="tempat_lahir" required>

        <!-- Tanggal Lahir -->
        <label>Tanggal Lahir:</label>
        <div style="display: flex; gap: 10px;">
            <select name="tgl" required>
                <option value="">Tanggal</option>
                <?php for($i=1; $i<=31; $i++) echo "<option value='$i'>$i</option>"; ?>
            </select>

            <select name="bln" required>
                <option value="">Bulan</option>
                <?php
                $bulan = [
                    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                ];
                foreach ($bulan as $angka => $nama_bulan) {
                    echo "<option value='$nama_bulan'>$nama_bulan</option>";
                }
                ?>
            </select>

            <select name="thn" required>
                <option value="">Tahun</option>
                <?php for($i=1980; $i<=2005; $i++) echo "<option value='$i'>$i</option>"; ?>
            </select>
        </div>

        <!-- Alamat Rumah -->
        <label for="alamat">Alamat Rumah:</label>
        <textarea name="alamat" id="alamat" required></textarea>

        <!-- Jenis Kelamin -->
        <label>Jenis Kelamin:</label>
        <div class="radio-group">
            <input type="radio" name="jk" value="Pria" required> Pria
            <input type="radio" name="jk" value="Wanita" required> Wanita
        </div>

        <!-- Asal Sekolah -->
        <label for="asal_sekolah">Asal Sekolah:</label>
        <input type="text" name="asal_sekolah" id="asal_sekolah" required>

        <!-- Nilai UAN -->
        <label for="nilai_uan">Nilai UAN:</label>
        <input type="text" name="nilai_uan" id="nilai_uan" required>

        <!-- Tombol -->
        <input type="submit" name="submit" value="Kirim" class="btn submit">
        <input type="reset" value="Reset" class="btn reset">
    </form>
</div>

</body>
</html>