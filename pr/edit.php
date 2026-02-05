<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM santri WHERE id='$id'");
$d = mysqli_fetch_array($data);

if (isset($_POST['update'])) {
    $nama   = $_POST['nama'];
    $kelas  = $_POST['kelas'];
    $alamat = $_POST['alamat'];
    $nilai  = $_POST['nilai'];

    mysqli_query($conn, "UPDATE santri SET 
        nama='$nama',
        kelas='$kelas',
        alamat='$alamat',
        nilai='$nilai'
        WHERE id='$id'
    ");

    header("location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Santri</title>
    <style>
        body { font-family: Arial; background:#f5f5f5; }
        .box { width:400px; margin:100px auto; background:#fff; padding:20px; border-radius:8px; }
        input, textarea { width:100%; padding:8px; margin:8px 0; }
        button { width:100%; padding:10px; background:orange; border:none; color:#fff; }
    </style>
</head>
<body>

<div class="box">
    <h3>Edit Data Santri</h3>
    <form method="post">
        <input type="text" name="nama" value="<?= $d['nama']; ?>" required>
        <input type="text" name="kelas" value="<?= $d['kelas']; ?>" required>
        <textarea name="alamat" required><?= $d['alamat']; ?></textarea>
        <input type="number" name="nilai" value="<?= $d['nilai']; ?>" required>
        <button type="submit" name="update">Update</button>
    </form>
</div>

</body>
</html>
