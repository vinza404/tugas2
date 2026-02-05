<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nama   = $_POST['nama'];
    $kelas  = $_POST['kelas'];
    $alamat = $_POST['alamat'];
    $nilai  = $_POST['nilai'];

    $query = mysqli_query($conn, "INSERT INTO santri (nama, kelas, alamat, nilai)
                                  VALUES ('$nama', '$kelas', '$alamat', '$nilai')");

    if ($query) {
        header("Location: index.php");
    } else {
        echo "Gagal menambah data";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Santri</title>
    <style>
        body { font-family: Arial; }
        form { width: 300px; margin: auto; }
        input { width: 100%; margin-bottom: 10px; padding: 8px; }
        button { padding: 8px 15px; }
    </style>
</head>
<body>

<h2>Tambah Data Santri</h2>

<form method="post">
    <input type="text" name="nama" placeholder="Nama" required>
    <input type="text" name="kelas" placeholder="Kelas" required>
    <input type="text" name="alamat" placeholder="Alamat" required>
    <input type="number" name="nilai" placeholder="Nilai" required>
    <button type="submit" name="simpan">Simpan</button>
</form>

</body>
</html>
