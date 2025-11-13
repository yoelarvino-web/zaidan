<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Tambah Data Alumni</h2>
    <form method="POST">
        <input type="text" name="nama" placeholder="Nama" required>
        <input type="text" name="nik" placeholder="NIK" required>
        <input type="text" name="nisn" placeholder="NISN" required>
        <input type="text" name="tempat_lahir" placeholder="Tempat Lahir" required>
        <input type="date" name="tanggal_lahir" required>
        <textarea name="alamat" placeholder="Alamat" required></textarea>
        <input type="number" name="tahun_lulus" placeholder="Tahun Lulus" required>
        <input type="text" name="jurusan" placeholder="Jurusan" required>
        <button type="submit" name="submit">Simpan</button>
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $nama = mysqli_real_escape_string($conn, $_POST['nama']);
        $nik = mysqli_real_escape_string($conn, $_POST['nik']);
        $nisn = mysqli_real_escape_string($conn, $_POST['nisn']);
        $tempat_lahir = mysqli_real_escape_string($conn, $_POST['tempat_lahir']);
        $tanggal_lahir = mysqli_real_escape_string($conn, $_POST['tanggal_lahir']);
        $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
        $tahun_lulus = mysqli_real_escape_string($conn, $_POST['tahun_lulus']);
        $jurusan = mysqli_real_escape_string($conn, $_POST['jurusan']);

        $sql = "INSERT INTO koo (nama, nik, nisn, tempat_lahir, tanggal_lahir, alamat, tahun_lulus, jurusan)
                VALUES ('$nama', '$nik', '$nisn', '$tempat_lahir', '$tanggal_lahir', '$alamat', '$tahun_lulus', '$jurusan')";
        
        if (mysqli_query($conn, $sql)) {
            echo "<p>Data berhasil disimpan! <a href='index.php'>Kembali</a></p>";
        } else {
            echo "<p>Error: " . mysqli_error($conn) . "</p>";
        }
    }
    ?>
</body>
</html>