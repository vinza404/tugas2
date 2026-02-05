<?php include 'koneksi.php';?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Santri</title>
    <style>
        * {
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f8;
            padding: 20px;
        }

        .container {
            width: 80%;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .btn-tambah {
            display: inline-block;
            margin-bottom: 15px;
            padding: 10px 15px;
            background: #2ecc71;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn-tambah:hover {
            background: #27ae60;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #3498db;
            color: white;
            padding: 10px;
        }

        td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background: #f1f1f1;
        }

        .aksi a {
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 4px;
            color: white;
            font-size: 14px;
        }

        .edit {
            background: #f39c12;
        }

        .edit:hover {
            background: #d68910;
        }

        .hapus {
            background: #e74c3c;
        }

        .hapus:hover {
            background: #c0392b;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Data Santri</h2>

    <a href="tambah.php" class="btn-tambah">+ Tambah Data</a>

    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Alamat</th>
            <th>nilai</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        $data = mysqli_query($conn, "SELECT * FROM santri");
        while ($d = mysqli_fetch_array($data)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['nama']; ?></td>
            <td><?= $d['kelas']; ?></td>
            <td><?= $d['alamat']; ?></td>
            <td><?= $d['nilai']; ?></td>
           
           
            <td class="aksi">
                <a href="edit.php?id=<?= $d['id']; ?>" class="edit">Edit</a>
                <a href="hapus.php?id=<?= $d['id']; ?>" 
                   class="hapus"
                   onclick="return confirm('Yakin mau hapus data ini?')">
                   Hapus
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
